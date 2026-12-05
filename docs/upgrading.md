# Upgrading from 1.x

Before:

```php
$znn = new \DigitalSloth\ZnnPhp\Zenon('https://node.zenonhub.io:35997', true);
$result = $znn->pillar->getAll();

if (! $result['status']) {
    die('Error loading data');
}

foreach ($result['data']->list as $pillar) {
    var_dump($pillar);
}
```

After:

```php
$znn = new \DigitalSloth\ZnnPhp\Zenon('https://node.zenonhub.io:35997');

try {
    $pillars = $znn->pillar->getAll();
} catch (\DigitalSloth\ZnnPhp\Exceptions\Exception $e) {
    die('Error loading data');
}

foreach ($pillars->list as $pillar) {
    var_dump($pillar);
}
```

---

## Breaking changes

- The constructor takes `$nodeUrl`, `$chainIdentifier`, and `$httpClient`. The error-flag argument is gone, and the URL needs a scheme.
- The `status`/`data` envelope is gone. Methods return models or scalars and throw on failure.
- Arguments are typed primitives, and amounts are `phpseclib3\Math\BigInteger`. Paged calls name their arguments `$pageIndex` and `$pageSize`.
- `Stats::runtimeInfo`, `Bridge::getRedeemableIn`, and `Bridge::getConfirmationsToFinality` are removed (the node does not serve them).
- `Bridge::getAllWrapTokenRequestsByToAddressNetworkClassAndChainId` requires `$chainId`. `Plasma::getRequiredPoWForAccountBlock` takes a `GetRequiredPowParam`.
- `Address`, `TokenStandard`, and `Hash` hold raw bytes in `core`. `KeyPair` uses libsodium with a 32-byte raw private key, exposes `getPublicKey()` and `getAddress()` instead of public properties, and `simplito/elliptic-php` is no longer a dependency.
- `KeyFile` has only static methods. Its constructor and `publicKey`/`address` properties are removed.
- `Abi::encode` returns the 4-byte selector for zero-input methods instead of `null`.
- Keyfiles use the TS SDK format.
