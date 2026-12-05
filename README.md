# znn-php

A PHP SDK for the [Zenon Network](https://zenon.community/) that mirrors the [TypeScript SDK](https://github.com/digitalSloth/znn-typescript-sdk): typed JSON-RPC access, wallets, keyfiles, offline block building and signing, and embedded-contract call builders.

## Features

- Typed JSON-RPC client for every ledger, stats, and embedded-contract method.
- Exceptions on every failure. No method returns a status envelope.
- Wallets: BIP39 mnemonic, key derivation, and libsodium Ed25519 keys.
- TS-compatible keyfiles.
- Offline block building, hashing, signing, and proof of work.
- 68 embedded-contract builders.
- ABI encoding and decoding.
- An offline unit-test suite.

WebSocket subscriptions are not supported. See [Polling instead of subscriptions](./docs/examples.md#polling-instead-of-subscriptions).

## Installation

```
composer require digitalsloth/znn-php
```

## Quick start

```php
$znn = new \DigitalSloth\ZnnPhp\Zenon('https://node.zenonhub.io:35997');

$pillars = $znn->pillar->getAll(0, 10);

foreach ($pillars->list as $pillar) {
    echo $pillar->name, ' ', $pillar->rank, PHP_EOL;
}
```

## Documentation

- **[Examples](./docs/examples.md)**: reading data, sending, receiving, fusing plasma, and polling, plus the runnable scripts in `examples/`.
- **[API Overview](./docs/api-overview.md)**: client setup, every provider method, raw JSON-RPC calls, errors, and contract builders.
- **[Wallet Management](./docs/wallet.md)**: key stores, key pairs, and keyfiles.
- **[Proof of Work](./docs/proof-of-work.md)**: when proof of work runs, its cost, and external PoW providers.
- **[ABI](./docs/abi.md)**: encoding and decoding embedded-contract calls.
- **[Upgrading from 1.x](./docs/upgrading.md)**: breaking changes in 2.0.

## Requirements

PHP 8.2 or later with `ext-sodium`, `ext-openssl`, `ext-json`, and `ext-mbstring`.

## Running tests

```
composer install
vendor/bin/phpunit
```

The suite runs offline.
