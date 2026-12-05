# Wallet Management

The SDK provides wallet functionality through three classes:

- **`KeyStore`**: holds the mnemonic and derives keys.
- **`KeyPair`**: one address with its private key.
- **`KeyFile`**: encrypts and decrypts wallet JSON files.

---

## Key stores and key pairs

```php
use DigitalSloth\ZnnPhp\Wallet\KeyStore;

$store = KeyStore::random();                  // or fromMnemonic($words) / fromEntropy($hex)
$keyPair = $store->getKeyPair(0);

$address = $keyPair->getAddress();
$signature = $keyPair->sign('message');
$valid = $keyPair->verify($signature, 'message');
```

Keys and signatures are raw bytes. Use `bin2hex` to print them as hex.

---

## Keyfiles

```php
use DigitalSloth\ZnnPhp\Wallet\KeyFile;

$json = json_encode(KeyFile::encrypt($store, 'password'));
$restored = KeyFile::decrypt($json, 'password');
```

### Compatibility with the TS SDK and Syrius

- Compatibility is one-way. PHP writes `parallelism: 1`, and the TS SDK opens those files.
- PHP reads only `parallelism: 1`. Files from Syrius and from the TS SDK default (`parallelism: 4`) throw `KeyFileDecryptException` naming the parallelism found.
- A TS or Syrius app that upgrades keyfiles on unlock re-encrypts at `parallelism: 4`, after which PHP cannot read the file. Keep the mnemonic, or a separate PHP-written copy.
- `decrypt` also rejects `timeCost` outside 1-16, `memoryCost` outside 8-262144 KiB, a salt other than 16 bytes, and `hashLength` other than 32, before running Argon2.

---

## Next steps

- [Examples](./examples.md)
- [API Overview](./api-overview.md)
