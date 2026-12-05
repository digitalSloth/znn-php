<?php

/*
 * Publishes real blocks to a local devnet to prove the fuse, cancel and receive paths, on both the
 * proof-of-work path and the plasma path.
 *
 * Env: ZNN_NODE_URL (default http://localhost:35997), ZNN_DEVNET_MNEMONIC (the devnet mnemonic).
 *
 * The script reads its inputs from the live chain, so it also runs against a devnet that has been up
 * for a while. Each run gives one funded account (indices 3, 8, 9) a self-fusion, so a devnet supports
 * only a few runs before every funded account has plasma.
 */

require __DIR__ . '/../vendor/autoload.php';

use DigitalSloth\ZnnPhp\Model\Embedded\FusionEntry;
use DigitalSloth\ZnnPhp\Model\Embedded\GetRequiredPowParam;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Nom\BlockType;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Wallet\KeyPair;
use DigitalSloth\ZnnPhp\Wallet\KeyStore;
use DigitalSloth\ZnnPhp\Zenon;
use phpseclib3\Math\BigInteger;

const DEVNET_CHAIN_ID = 69;
const QSR_UNIT = 100000000;
const POLL_TIMEOUT = 120;

const EXPECTED_ADDRESSES = [
    1 => 'z1qq6eg8n43g032hanpsfp02qcdmv7zfj3y2lt5d',
    3 => 'z1qp3yph55qgresyytz83anynr2f4z39x2z3ej3e',
];

function fail(string $message): never
{
    fwrite(STDERR, "FAILED: $message\n");
    exit(1);
}

function step(string $title): void
{
    echo "\n== $title\n";
}

function poll(string $what, callable $check): mixed
{
    $deadline = time() + POLL_TIMEOUT;

    do {
        $result = $check();

        if ($result) {
            return $result;
        }

        sleep(2);
    } while (time() < $deadline);

    fail("timed out after " . POLL_TIMEOUT . " s waiting for $what");
}

function qsr(int|string|BigInteger $amount): string
{
    return number_format((int) (string) $amount / QSR_UNIT, 2, '.', '') . ' QSR';
}

function qsrBalance(Zenon $znn, Address $address): BigInteger
{
    $info = $znn->ledger->getAccountInfoByAddress($address);

    return $info?->balanceInfoMap[TokenStandard::QSR]->balance ?? new BigInteger(0);
}

function needsPow(Zenon $znn, KeyPair $keyPair, Address $to): bool
{
    $required = $znn->plasma->getRequiredPoWForAccountBlock(
        new GetRequiredPowParam($keyPair->getAddress(), BlockType::UserSend, $to, '')
    );

    return $required->requiredDifficulty > 0;
}

/**
 * Sends a block, prints its details and returns it.
 */
function publish(Zenon $znn, KeyPair $keyPair, AccountBlockTemplate $block, string $label, array &$hashes): AccountBlockTemplate
{
    $start = hrtime(true);
    $znn->send($block, $keyPair);
    $seconds = (hrtime(true) - $start) / 1e9;
    $hash = $block->hash->toString();
    $hashes[$label] = $hash;

    printf(
        "%s\n  hash: %s\n  height: %d\n  fusedPlasma: %d\n  difficulty: %d\n  nonce: %s\n  seconds: %.2f\n",
        $label,
        $hash,
        $block->height,
        $block->fusedPlasma,
        $block->difficulty,
        $block->nonce,
        $seconds,
    );

    return $block;
}

$nodeUrl = getenv('ZNN_NODE_URL') ?: 'http://localhost:35997';
$mnemonic = getenv('ZNN_DEVNET_MNEMONIC');

if ($mnemonic === false || $mnemonic === '') {
    fwrite(STDERR, "set ZNN_DEVNET_MNEMONIC to the devnet mnemonic\n");
    exit(1);
}

$hashes = [];

try {
    $znn = new Zenon($nodeUrl, DEVNET_CHAIN_ID);
    $keyStore = KeyStore::fromMnemonic($mnemonic);

    step('1. devnet and accounts');

    $chainId = $znn->ledger->getFrontierMomentum()->chainIdentifier;

    if ($chainId !== DEVNET_CHAIN_ID) {
        fail("node $nodeUrl reports chain identifier $chainId, expected " . DEVNET_CHAIN_ID);
    }

    foreach (EXPECTED_ADDRESSES as $index => $expected) {
        $actual = $keyStore->getKeyPair($index)->getAddress()->toString();

        if ($actual !== $expected) {
            fail("index $index derives $actual, expected $expected");
        }
    }

    echo "chain identifier $chainId, node $nodeUrl\n";

    $bot = $keyStore->getKeyPair(1);
    $frontierHeight = $znn->ledger->getFrontierMomentum()->height;
    $selfEntries = array_values(array_filter(
        $znn->plasma->getEntriesByAddress($bot->getAddress())->list,
        fn (FusionEntry $entry) => $entry->beneficiary->equals($bot->getAddress())
            && $entry->expirationHeight <= $frontierHeight
    ));

    if (count($selfEntries) < 2) {
        fail('index 1 needs two revocable self-fusions; run this on a fresh devnet');
    }

    step('2. proof-of-work fuses back to back');

    $powIndexes = array_values(array_filter(
        [3, 8, 9],
        fn (int $index) => needsPow($znn, $keyStore->getKeyPair($index), $bot->getAddress())
    ));

    if (count($powIndexes) < 2) {
        fail('need two of the accounts at indices 3, 8 and 9 with no plasma; this devnet has used them up');
    }

    $fuser = $keyStore->getKeyPair($powIndexes[0]);
    $receiverIndex = $powIndexes[1];
    $beneficiary = $keyStore->getKeyPair(5)->getAddress();
    echo "fuser: index {$powIndexes[0]}, beneficiary: index 5, receiver for step 5: index $receiverIndex\n";

    $fuseOther = publish(
        $znn,
        $fuser,
        $znn->plasma->fuse($beneficiary, new BigInteger(10 * QSR_UNIT)),
        'fuse 10 QSR to index 5 (pow)',
        $hashes
    );

    if ($fuseOther->difficulty === 0) {
        fail('the first fuse did not use proof of work');
    }

    $fuseSelf = publish(
        $znn,
        $fuser,
        $znn->plasma->fuse($fuser->getAddress(), new BigInteger(100 * QSR_UNIT)),
        'fuse 100 QSR to itself (pow)',
        $hashes
    );

    if ($fuseSelf->height !== $fuseOther->height + 1) {
        fail("fuse heights {$fuseOther->height} and {$fuseSelf->height} are not consecutive");
    }

    poll('both fuses in the entry list', function () use ($znn, $fuser, $fuseOther, $fuseSelf) {
        $ids = array_map(
            fn (FusionEntry $entry) => $entry->id->toString(),
            $znn->plasma->getEntriesByAddress($fuser->getAddress())->list
        );

        return in_array($fuseOther->hash->toString(), $ids, true) && in_array($fuseSelf->hash->toString(), $ids, true);
    });

    echo "both fuse hashes are listed as entry ids at consecutive heights {$fuseOther->height} and {$fuseSelf->height}\n";

    step('3. plasma-path cancel');

    if (needsPow($znn, $bot, $beneficiary)) {
        fail('index 1 has no plasma, so a send would use proof of work');
    }

    $entry = $selfEntries[0];

    echo "cancelling entry {$entry->id} (" . qsr($entry->qsrAmount) . " to {$entry->beneficiary})\n";
    $before = qsrBalance($znn, $bot->getAddress());

    $cancel = publish($znn, $bot, $znn->plasma->cancel($entry->id), 'cancel fusion (plasma)', $hashes);

    if ($cancel->difficulty !== 0) {
        fail('the cancel used proof of work');
    }

    poll('the entry to disappear', function () use ($znn, $bot, $entry) {
        foreach ($znn->plasma->getEntriesByAddress($bot->getAddress())->list as $listed) {
            if ($listed->id->toString() === $entry->id->toString()) {
                return false;
            }
        }

        return true;
    });

    echo "entry removed\n";

    step('4. plasma-path receive');

    $unreceived = poll('the returned QSR in the unreceived list', function () use ($znn, $bot, $entry) {
        $list = $znn->ledger->getUnreceivedBlocksByAddress($bot->getAddress())->list;

        foreach ($list as $block) {
            if ($block->address->toString() === Address::PLASMA && $block->amount->equals($entry->qsrAmount)) {
                return $list;
            }
        }

        return false;
    });

    $expectedRise = new BigInteger(0);

    foreach ($unreceived as $sendBlock) {
        if ($sendBlock->tokenStandard->toString() === TokenStandard::QSR) {
            $expectedRise = $expectedRise->add($sendBlock->amount);
        }
    }

    foreach ($unreceived as $sendBlock) {
        $receive = publish(
            $znn,
            $bot,
            AccountBlockTemplate::receive($sendBlock->hash),
            "receive {$sendBlock->hash} (plasma)",
            $hashes
        );

        if ($receive->difficulty !== 0) {
            fail('a receive used proof of work');
        }
    }

    $expectedBalance = $before->add($expectedRise);
    poll('the QSR balance to rise', fn () => qsrBalance($znn, $bot->getAddress())->equals($expectedBalance));
    echo 'index 1 QSR balance ' . qsr($before) . ' -> ' . qsr($expectedBalance) . ' (cancel returned ' . qsr($entry->qsrAmount) . ")\n";

    step('5. proof-of-work receive');

    $receiver = $keyStore->getKeyPair($receiverIndex);

    if (! needsPow($znn, $receiver, $bot->getAddress())) {
        fail("index $receiverIndex has plasma, so its receive would not use proof of work");
    }

    $receiverBefore = qsrBalance($znn, $receiver->getAddress());
    $send = publish(
        $znn,
        $bot,
        AccountBlockTemplate::send($receiver->getAddress(), TokenStandard::parse(TokenStandard::QSR), new BigInteger(QSR_UNIT)),
        "send 1 QSR to index $receiverIndex (plasma)",
        $hashes
    );

    if ($send->difficulty !== 0) {
        fail('the send from index 1 used proof of work');
    }

    $incoming = poll('the send in the unreceived list', function () use ($znn, $receiver, $send) {
        foreach ($znn->ledger->getUnreceivedBlocksByAddress($receiver->getAddress())->list as $block) {
            if ($block->hash->toString() === $send->hash->toString()) {
                return $block;
            }
        }

        return false;
    });

    $receive = publish(
        $znn,
        $receiver,
        AccountBlockTemplate::receive($incoming->hash),
        "receive 1 QSR at index $receiverIndex (pow)",
        $hashes
    );

    if ($receive->difficulty === 0) {
        fail('the receive did not use proof of work');
    }

    poll('the receiver balance to rise', fn () => qsrBalance($znn, $receiver->getAddress())->equals($receiverBefore->add(new BigInteger(QSR_UNIT))));
    echo "index $receiverIndex QSR balance rose by 1.00 QSR\n";

    step('confirmations');

    foreach ($hashes as $label => $hash) {
        $confirmed = poll("confirmation of $label", function () use ($znn, $hash) {
            $block = $znn->ledger->getAccountBlockByHash(Hash::parse($hash));

            return $block?->confirmationDetail;
        });

        echo "$hash confirmed in momentum {$confirmed->momentumHeight}: $label\n";
    }
} catch (\Throwable $e) {
    fwrite(STDERR, 'FAILED: ' . get_class($e) . ': ' . $e->getMessage() . "\n");
    exit(1);
}

echo "\nall steps passed\n";
