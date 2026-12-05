<?php

namespace DigitalSloth\ZnnPhp\Test\Unit;

use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\TransactionException;
use DigitalSloth\ZnnPhp\Model\Embedded\GetRequiredPowParam;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Pow;
use DigitalSloth\ZnnPhp\Providers\Spork;
use DigitalSloth\ZnnPhp\Test\Unit\Providers\ProviderTestCase;
use DigitalSloth\ZnnPhp\Wallet\KeyPair;
use DigitalSloth\ZnnPhp\Zenon;
use phpseclib3\Math\BigInteger;
use PHPUnit\Framework\Attributes\DataProvider;

class ZenonTest extends ProviderTestCase
{
    private const SEND_HASH = '494e0840be62b9d7767e65d7bbc9f5ae5b9ece4d88c65905395eabec06691f0f';

    private function keyPair(): KeyPair
    {
        return KeyPair::fromPrivateKey(str_repeat("\x01", 32));
    }

    private function sendBlock(): AccountBlockTemplate
    {
        return AccountBlockTemplate::send(
            Address::parse(Address::PILLAR),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(1)
        );
    }

    private function plasma(int $availablePlasma, int $basePlasma, int $requiredDifficulty, ?int $requiredFusedPlasma = null): \GuzzleHttp\Psr7\Response
    {
        return $this->rpcResult([
            'availablePlasma' => $availablePlasma,
            'basePlasma' => $basePlasma,
            'requiredDifficulty' => $requiredDifficulty,
        ] + ($requiredFusedPlasma === null ? [] : ['requiredFusedPlasma' => $requiredFusedPlasma]));
    }

    private function receiveBlock(): AccountBlockTemplate
    {
        return AccountBlockTemplate::receive(Hash::parse(self::SEND_HASH));
    }

    private function sendBlockResult(?string $toAddress): array
    {
        $result = $this->fixture('rpc/ledger.getAccountBlockByHash.json')['result'];

        if ($toAddress !== null) {
            $result['toAddress'] = $toAddress;
        }

        return $result;
    }

    private function assertSignedBy(AccountBlockTemplate $block, KeyPair $keyPair): void
    {
        $this->assertEquals($block->computeHash(), $block->hash);
        $this->assertTrue(sodium_crypto_sign_verify_detached($block->signature, $block->hash->core, $keyPair->getPublicKey()));
    }

    public function testNodeUrlValidation(): void
    {
        $this->assertInstanceOf(Spork::class, (new Zenon())->spork);
        $this->assertInstanceOf(Zenon::class, new Zenon('HTTPS://example.com'));

        foreach (['127.0.0.1:35997', 'ws://127.0.0.1:35998'] as $url) {
            try {
                new Zenon($url);
                $this->fail("expected InvalidArgumentException for $url");
            } catch (\InvalidArgumentException) {
            }
        }
    }

    public function testSendWithoutPow(): void
    {
        $keyPair = $this->keyPair();
        $frontier = $this->fixture('rpc/ledger.getFrontierAccountBlock.json')['result'];
        $momentum = $this->fixture('rpc/ledger.getFrontierMomentum.json')['result'];
        $znn = $this->zenon([
            $this->rpcFixture('ledger.getFrontierAccountBlock'),
            $this->rpcFixture('ledger.getFrontierMomentum'),
            $this->plasma(105000, 21000, 0),
            $this->rpcResult(null),
        ], 3);
        $block = $this->sendBlock();

        $sent = $znn->send($block, $keyPair);

        $this->assertSame($block, $sent);
        $this->assertRpcCall('ledger.getFrontierAccountBlock', [$keyPair->getAddress()->toString()], 0);
        $this->assertRpcCall('ledger.getFrontierMomentum', [], 1);
        $this->assertRpcCall(
            'embedded.plasma.getRequiredPoWForAccountBlock',
            [(new GetRequiredPowParam($block->address, $block->blockType, $block->toAddress, $block->data))->toJson()],
            2
        );
        $this->assertRpcCall('ledger.publishRawTransaction', [$block->toJson()], 3);
        $this->assertSame($frontier['height'] + 1, $block->height);
        $this->assertSame($frontier['hash'], $block->previousHash->toString());
        $this->assertSame($momentum['hash'], $block->momentumAcknowledged->hash->toString());
        $this->assertSame($momentum['height'], $block->momentumAcknowledged->height);
        $this->assertSame(3, $block->chainIdentifier);
        $this->assertSame('0000000000000000', $block->nonce);
        $this->assertSame(21000, $block->fusedPlasma);
        $this->assertSame(0, $block->difficulty);
        $this->assertSignedBy($block, $keyPair);
    }

    public function testSendWithoutPowUsesRequiredFusedPlasma(): void
    {
        $znn = $this->zenon([
            $this->rpcFixture('ledger.getFrontierAccountBlock'),
            $this->rpcFixture('ledger.getFrontierMomentum'),
            $this->plasma(105000, 21000, 0, 42000),
            $this->rpcResult(null),
        ], 3);
        $block = $this->sendBlock();

        $znn->send($block, $this->keyPair());

        $this->assertSame(42000, $block->fusedPlasma);
        $this->assertSame(0, $block->difficulty);
    }

    public function testPowProviderSuppliesNonce(): void
    {
        $keyPair = $this->keyPair();
        $calls = [];
        $znn = $this->zenon([
            $this->rpcFixture('ledger.getFrontierAccountBlock'),
            $this->rpcFixture('ledger.getFrontierMomentum'),
            $this->plasma(0, 21000, 1000),
        ]);
        $znn->setPowProvider(function (string $hex, int $difficulty) use (&$calls) {
            $calls[] = [$hex, $difficulty];

            return Pow::generate(Hash::parse($hex), $difficulty);
        });
        $block = $this->sendBlock();

        $znn->prepareBlock($block, $keyPair);

        $this->assertSame([[$block->powHash()->toString(), 1000]], $calls);
        $this->assertTrue(Pow::isValid($block->powHash(), $block->nonce, 1000));
        $this->assertSame(0, $block->fusedPlasma);
        $this->assertSame(1000, $block->difficulty);
        $this->assertSignedBy($block, $keyPair);
    }

    public function testBuiltInPowWithoutProvider(): void
    {
        $znn = $this->zenon([
            $this->rpcFixture('ledger.getFrontierAccountBlock'),
            $this->rpcFixture('ledger.getFrontierMomentum'),
            $this->plasma(0, 21000, 1000),
        ]);
        $block = $this->sendBlock();

        $znn->prepareBlock($block, $this->keyPair());

        $this->assertTrue(Pow::isValid($block->powHash(), $block->nonce, 1000));
    }

    public function testClearingTheProviderRestoresBuiltInPow(): void
    {
        $znn = $this->zenon([
            $this->rpcFixture('ledger.getFrontierAccountBlock'),
            $this->rpcFixture('ledger.getFrontierMomentum'),
            $this->plasma(0, 21000, 1000),
        ]);
        $znn->setPowProvider(fn () => $this->fail('provider must not run'));
        $znn->setPowProvider(null);
        $block = $this->sendBlock();

        $znn->prepareBlock($block, $this->keyPair());

        $this->assertTrue(Pow::isValid($block->powHash(), $block->nonce, 1000));
    }

    public static function invalidProviderNonces(): array
    {
        return [
            'does not meet difficulty' => ['0000000000000000', PHP_INT_MAX],
            'not hex' => ['xyz', 1000],
            'not a string' => [123, 1000],
        ];
    }

    #[DataProvider('invalidProviderNonces')]
    public function testInvalidProviderNonceThrowsBeforePublish(mixed $nonce, int $difficulty): void
    {
        $znn = $this->zenon([
            $this->rpcFixture('ledger.getFrontierAccountBlock'),
            $this->rpcFixture('ledger.getFrontierMomentum'),
            $this->plasma(0, 21000, $difficulty),
        ]);
        $znn->setPowProvider(fn () => $nonce);

        try {
            $znn->send($this->sendBlock(), $this->keyPair());
            $this->fail('expected TransactionException');
        } catch (TransactionException) {
            $this->assertCount(3, $this->history);
        }
    }

    public function testUppercaseProviderNonceIsStoredAsReturned(): void
    {
        $znn = $this->zenon([
            $this->rpcFixture('ledger.getFrontierAccountBlock'),
            $this->rpcFixture('ledger.getFrontierMomentum'),
            $this->plasma(0, 21000, 1000),
        ]);
        $znn->setPowProvider(fn (string $hex, int $difficulty) => strtoupper(Pow::generate(Hash::parse($hex), $difficulty)));
        $block = $this->sendBlock();

        $znn->prepareBlock($block, $this->keyPair());

        $this->assertSame(strtoupper($block->nonce), $block->nonce);
        $this->assertTrue(Pow::isValid($block->powHash(), $block->nonce, 1000));
    }

    public function testReceiveBlockOnEmptyChain(): void
    {
        $keyPair = $this->keyPair();
        $znn = $this->zenon([
            $this->rpcResult(null),
            $this->rpcFixture('ledger.getFrontierMomentum'),
            $this->rpcResult($this->sendBlockResult($keyPair->getAddress()->toString())),
            $this->plasma(0, 21000, 0),
        ]);
        $block = $this->receiveBlock();

        $znn->prepareBlock($block, $keyPair);

        $this->assertSame(1, $block->height);
        $this->assertEquals(Hash::empty(), $block->previousHash);
        $this->assertRpcCall('ledger.getAccountBlockByHash', [self::SEND_HASH], 2);
        $this->assertSignedBy($block, $keyPair);
    }

    public static function receiveFailures(): array
    {
        return [
            'empty fromBlockHash' => ['empty', 2],
            'send block not found' => ['missing', 3],
            'send block for another address' => ['other', 3],
            'receive with data' => ['data', 3],
        ];
    }

    #[DataProvider('receiveFailures')]
    public function testReceiveFailuresThrowBeforePlasmaRequest(string $case, int $requests): void
    {
        $keyPair = $this->keyPair();
        $block = $this->receiveBlock();
        $lookup = match ($case) {
            'empty' => null,
            'missing' => $this->rpcResult(null),
            'other' => $this->rpcResult($this->sendBlockResult(null)),
            'data' => $this->rpcResult($this->sendBlockResult($keyPair->getAddress()->toString())),
        };

        if ($case === 'empty') {
            $block->fromBlockHash = Hash::empty();
        }

        if ($case === 'data') {
            $block->data = 'x';
        }

        $znn = $this->zenon(array_filter([
            $this->rpcResult(null),
            $this->rpcFixture('ledger.getFrontierMomentum'),
            $lookup,
        ]));

        try {
            $znn->prepareBlock($block, $keyPair);
            $this->fail('expected TransactionException');
        } catch (TransactionException) {
            $this->assertCount($requests, $this->history);

            foreach (array_keys($this->history) as $index) {
                $this->assertNotSame('embedded.plasma.getRequiredPoWForAccountBlock', $this->sentBody($index)['method']);
            }
        }
    }

    public function testRejectedPublishThrows(): void
    {
        $znn = $this->zenon([
            $this->rpcFixture('ledger.getFrontierAccountBlock'),
            $this->rpcFixture('ledger.getFrontierMomentum'),
            $this->plasma(0, 21000, 0),
            $this->rpcResult('rejected'),
        ]);

        try {
            $znn->send($this->sendBlock(), $this->keyPair());
            $this->fail('expected ApiException');
        } catch (ApiException $e) {
            $this->assertSame('ledger.publishRawTransaction', $e->rpcMethod);
            $this->assertSame('rejected', $e->data);
        }
    }
}
