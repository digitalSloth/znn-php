# Examples

Each snippet is ready to drop into a script and expand. The runnable scripts are listed at the end.

---

## Setup

```php
require __DIR__ . '/vendor/autoload.php';

$znn = new \DigitalSloth\ZnnPhp\Zenon('https://node.zenonhub.io:35997');
```

See [Client setup](./api-overview.md#client-setup) for the chain identifier and an injected HTTP client.

---

## Basic RPC reads

```php
use DigitalSloth\ZnnPhp\Model\Primitives\Address;

$pillars = $znn->pillar->getAll(0, 10);

echo $pillars->count;

foreach ($pillars->list as $pillar) {
    echo $pillar->name, ' ', $pillar->rank, PHP_EOL;
}

$address = Address::parse('z1qxemdeddedxpyllarxxxxxxxxxxxxxxxsy3fmg');
$info = $znn->ledger->getAccountInfoByAddress($address);
```

---

## Wallets

```php
use DigitalSloth\ZnnPhp\Wallet\KeyStore;

$store = KeyStore::random();
$keyPair = $store->getKeyPair(0);
```

See [Wallet Management](./wallet.md) for importing, signing, and keyfiles.

---

## Send a transaction

`send` prepares, signs, and publishes the block:

```php
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

$block = AccountBlockTemplate::send(
    Address::parse('z1qxemdeddedxpyllarxxxxxxxxxxxxxxxsy3fmg'),
    TokenStandard::parse(TokenStandard::ZNN),
    new BigInteger('100000000'), // 1 ZNN
);

$znn->send($block, $keyPair);
```

`$znn->prepareBlock($block, $keyPair)` fills in the chain position, plasma, proof of work, hash, and signature without publishing.

---

## Receive transactions

List the unreceived blocks and send a receive block for each:

```php
$unreceived = $znn->ledger->getUnreceivedBlocksByAddress($keyPair->getAddress());

foreach ($unreceived->list as $sendBlock) {
    $znn->send(AccountBlockTemplate::receive($sendBlock->hash), $keyPair);
}
```

---

## Embedded contracts

Builders return an unsent `AccountBlockTemplate`. Pass it to `send`:

```php
$znn->send($znn->pillar->delegate('Name'), $keyPair);
```

### Fuse plasma

```php
$znn->send($znn->plasma->fuse($keyPair->getAddress(), new BigInteger('1000000000')), $keyPair);
```

See [Contract builders](./api-overview.md#contract-builders) for fixed amounts and differences from the TS SDK.

---

## Polling instead of subscriptions

```php
$address = $keyPair->getAddress();
$height = 0;

while (true) {
    $momentum = $znn->ledger->getFrontierMomentum();

    if ($momentum->height > $height) {
        $height = $momentum->height;
        $unreceived = $znn->ledger->getUnreceivedBlocksByAddress($address);
        // handle $unreceived->list
    }

    sleep(10);
}
```

---

## Runnable scripts

The `examples/` directory holds complete scripts:

- `examples/rpc.php`: pillar reads against a node. The node URL is the first argument.
- `examples/send.php`: publishes a real mainnet send. It refuses to run unless `ZNN_CONFIRM_MAINNET_SEND=send-real-funds` is set and stdin is a terminal.
- `examples/abi.php`: ABI inspection, encoding, and decoding.
- `examples/devnet-plasma.php`: the devnet proof below.

### Devnet proof

`examples/devnet-plasma.php` publishes real blocks to a local devnet (chain identifier 69) to prove fuse, cancel, and receive on both the proof-of-work path and the plasma path. It reads `ZNN_NODE_URL` (default `http://localhost:35997`) and `ZNN_DEVNET_MNEMONIC` (the devnet mnemonic), refuses to run against any other chain identifier, and exits non-zero on the first failed step. It finds its inputs on the live chain, cancels one of index 1's two genesis self-fusions, and gives one of the funded accounts at indices 3, 8 and 9 plasma, so it runs once per fresh devnet and exits in step 1, before publishing, when index 1 no longer has two revocable self-fusions.

---

## Next steps

- [API Overview](./api-overview.md)
- [Wallet Management](./wallet.md)
- [Proof of Work](./proof-of-work.md)
