<?php

require __DIR__ . '/../vendor/autoload.php';

use DigitalSloth\ZnnPhp\Model\Embedded\GetRequiredPowParam;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Nom\BlockType;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Wallet\KeyStore;
use DigitalSloth\ZnnPhp\Zenon;
use phpseclib3\Math\BigInteger;

if (getenv('ZNN_CONFIRM_MAINNET_SEND') !== 'send-real-funds') {
    fwrite(STDERR, "refusing to run: set ZNN_CONFIRM_MAINNET_SEND=send-real-funds to publish a real mainnet block\n");
    exit(1);
}

if (! stream_isatty(STDIN)) {
    fwrite(STDERR, "refusing to run: stdin is not a terminal; run from an interactive shell and type the mnemonic at the prompt\n");
    exit(1);
}

fwrite(STDERR, 'mnemonic (input hidden): ');
shell_exec('stty -echo');

try {
    $mnemonic = trim((string) fgets(STDIN));
} finally {
    shell_exec('stty echo');
}

fwrite(STDERR, "\n");

if ($mnemonic === '') {
    fwrite(STDERR, "no mnemonic entered\n");
    exit(1);
}

$nodeUrl = getenv('ZNN_NODE_URL') ?: 'https://node.zenonhub.io:35997';

try {
    $keyPair = KeyStore::fromMnemonic($mnemonic)->getKeyPair(0);
} catch (\Throwable) {
    fwrite(STDERR, "invalid mnemonic\n");
    exit(1);
}

$address = $keyPair->getAddress();

try {
    $znn = new Zenon($nodeUrl);

    $required = $znn->plasma->getRequiredPoWForAccountBlock(
        new GetRequiredPowParam($address, BlockType::UserSend, $address, '')
    );

    if ($required->requiredDifficulty === 0) {
        fwrite(STDERR, "address has plasma (requiredDifficulty 0); golden vector 7 needs an address with zero fused plasma\n");
        exit(1);
    }

    $block = AccountBlockTemplate::send($address, TokenStandard::parse(TokenStandard::ZNN), new BigInteger(1));

    $start = hrtime(true);
    $znn->send($block, $keyPair);
    $seconds = (hrtime(true) - $start) / 1e9;
} catch (\Throwable $e) {
    fwrite(STDERR, get_class($e) . ': ' . $e->getMessage() . "\n");
    exit(1);
}

$hash = $block->hash->toString();

echo "node: $nodeUrl\n";
echo "address: $address\n";
echo "block hash: $hash\n";
echo "difficulty: {$block->difficulty}\n";
echo "nonce: {$block->nonce}\n";
echo 'send duration: ' . number_format($seconds, 2, '.', '') . " s\n";
echo "verify after about 30 seconds:\n";
echo "curl -s -X POST $nodeUrl -H 'Content-Type: application/json' -d '{\"jsonrpc\":\"2.0\",\"id\":1,\"method\":\"ledger.getAccountBlockByHash\",\"params\":[\"$hash\"]}'\n";
