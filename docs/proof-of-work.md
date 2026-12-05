# Proof of Work

- A send needs proof of work when the address lacks plasma. Fused QSR gives plasma, and then no proof of work runs.
- The built-in generator is pure PHP. It measured 2,865,784 H/s (PHP 8.5.10 CLI, Apple M1 Pro). Expected seconds are about the difficulty divided by the hash rate, for example about 27 s at difficulty 78,750,000.
- Under PHP-FPM or mod_php, the loop can exceed `max_execution_time` and holds a worker for its whole run. For web requests, fuse QSR to the sending address, set a PoW provider, or send from a CLI or queue worker. The SDK does not detect the SAPI.

---

## PoW providers

A PoW provider receives the PoW hash hex and the difficulty, and returns a 16-hex-char nonce:

```php
$znn->setPowProvider(fn (string $powHashHex, int $difficulty): string => myExternalSolver($powHashHex, $difficulty));
```

The SDK checks the nonce with `Pow::isValid` and throws `TransactionException` when it fails. `setPowProvider(null)` restores the built-in generator.

---

## Next steps

- [Fuse plasma](./examples.md#fuse-plasma)
- [API Overview](./api-overview.md)
