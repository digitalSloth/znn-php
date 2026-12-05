# Keyfile fixtures

`ts-p1-*.json` files are written by the TypeScript SDK with `parallelism: 1`, the only parallelism PHP can read.

- TS SDK: `znn-typescript-sdk` 1.0.5, commit `a8a4da9cd110ede43ecd5bfad7451bc7871022fd`
- Node: v26.10.0
- PHP: PHP 8.5.10 (cli) (built: Aug 25 2026 21:09:32) (NTS)
- Captured: 2026-10-08

| File | Entropy | Base address | Password |
| --- | --- | --- | --- |
| `ts-p1-24word.json` | `00e089c2d43064b3462ce24fc09099fe9fd2cf3657b6335462972baa911d31fc` | `z1qq9n7fpaqd8lpcljandzmx4xtku9w4ftwyg0mq` | `password` |
| `ts-p1-12word.json` | `bbefd88e1ff3f673d24da98b51f04ee7` | `z1qrf825tea0hha086vjnn4dhpl5wsdcesktxh5x` | `password` |
| `ts-legacy-24word.json` | `00e089c2d43064b3462ce24fc09099fe9fd2cf3657b6335462972baa911d31fc` | `z1qq9n7fpaqd8lpcljandzmx4xtku9w4ftwyg0mq` | `password` |

`ts-legacy-24word.json` is the object at `test/wallet/keyFile.spec.ts:16-29` in the TS SDK. It holds only `salt`, so the TS defaults apply (parallelism 4) and PHP rejects it.

## Capture

```sh
TS_SDK=/path/to/znn-typescript-sdk
mkdir -p test/Fixtures/keyfile
gen() { (cd "$TS_SDK" && node --input-type=module -e "import {KeyFile,KeyStore} from './dist/index.js'; console.log(JSON.stringify(await KeyFile.setPassword('password').encrypt(KeyStore.fromEntropy(process.argv[1]), {parallelism: 1}), null, 4))" "$1"); }
gen 00e089c2d43064b3462ce24fc09099fe9fd2cf3657b6335462972baa911d31fc > test/Fixtures/keyfile/ts-p1-24word.json
gen bbefd88e1ff3f673d24da98b51f04ee7 > test/Fixtures/keyfile/ts-p1-12word.json
```

## PHP to TS check

The TS SDK decrypts a keyfile written by `KeyFile::encrypt`:

```sh
OUT=$(mktemp)
php -r 'require "vendor/autoload.php"; echo json_encode(DigitalSloth\ZnnPhp\Wallet\KeyFile::encrypt(DigitalSloth\ZnnPhp\Wallet\KeyStore::fromEntropy("bbefd88e1ff3f673d24da98b51f04ee7"), "password"));' > "$OUT"
(cd "$TS_SDK" && node --input-type=module -e "import {KeyFile} from './dist/index.js'; import {readFileSync} from 'node:fs'; const s = await KeyFile.setPassword('password').decrypt(JSON.parse(readFileSync(process.argv[1], 'utf8'))); console.log(s.entropy, s.getBaseAddress().toString())" "$OUT")
```

Output (2026-10-08):

```
bbefd88e1ff3f673d24da98b51f04ee7 z1qrf825tea0hha086vjnn4dhpl5wsdcesktxh5x
```
