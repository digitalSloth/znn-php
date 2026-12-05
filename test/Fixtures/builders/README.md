# Builder fixtures

## On-chain call blocks

Each `*.json` file except `ts-encoded.json` is the raw `result` object of `ledger.getAccountBlockByHash` from a mainnet node. Amounts arrive as JSON strings. `OnChainBuilderTest` rebuilds each block with the matching builder and compares the call data, target contract, token standard, and amount.

- Node: `https://node.zenonhub.io:35997`
- Captured: 2026-10-08 (frontier momentum 14372869)

| File | Block hash | Momentum height | Method |
| --- | --- | --- | --- |
| `stake-collect-reward.json` | `e8ecc50c74482e36678b3a84cb7c0ae5f8656df3a6d80816b4c4879dba3551b0` | 14372460 | `CollectReward` |
| `plasma-fuse.json` | `0a6fe753aaa3f379dc1775232db2d547256514d7add28314f83d139f96195cc9` | 14304305 | `Fuse` |
| `pillar-delegate.json` | `bae23664808f55a1df24d360e9f2ed9277c26d2f2d5e491ce0c6ddefbb82a286` | 14317916 | `Delegate` |
| `stake-stake.json` | `53f4b60c761b14f1690cdfe6de8cc2cc10130b884c25064fb3992b91f04d076c` | 14224512 | `Stake` |
| `stake-cancel.json` | `520519bdba6028854bd76005196792e0cdb69e27ec6499d89181b433f182b1b6` | 14218958 | `Cancel` |
| `accelerator-create-project.json` | `be968cd5ffc72ef40bb40431ceac8257467cba86b28c8e022aec152ca222f5f2` | 12073290 | `CreateProject` |
| `accelerator-vote-by-name.json` | `295fd43c5243ad527f43594dad6f46afeb98517cfe02d14b3760eef468474a88` | 14335149 | `VoteByName` |

A block qualifies when `blockType` is 2, `toAddress` is the contract, the first 4 bytes of the base64-decoded `data` equal the method fingerprint, `tokenStandard` is the builder's token standard (QSR for `Fuse`, ZNN for the rest), the amount matches the builder's fixed amount where it has one, and `confirmationDetail` is non-null.

`accelerator-create-project.json` is a project id from `embedded.accelerator.getAll`: the node sets a project id to the hash of its `CreateProject` send block. Every project block carries `100000000` base units (1 ZNN), which is the creation fee.

### Capture

```sh
NODE=https://node.zenonhub.io:35997
rpc() { curl -s -X POST "$NODE" -H 'Content-Type: application/json' \
  -d "{\"jsonrpc\":\"2.0\",\"id\":1,\"method\":\"$1\",\"params\":$2}"; }
rpc embedded.accelerator.getAll '[0, 10]' | jq -r '.result.list[].id'
rpc ledger.getAccountBlocksByPage '["<contract address>", <page>, 100]' \
  | jq -r '.result.list[] | .pairedAccountBlock | select(. != null and .blockType == 2) | .hash'
```

The second call lists the contract's own blocks. Each contract receive block carries the user send in `pairedAccountBlock`. The filter above is extended with the qualification rule and a `startswith` check on the base64 `data` prefix. Each block is saved with `rpc ledger.getAccountBlockByHash "[\"$HASH\"]" | jq '.result'`.

## TS SDK vectors

`ts-encoded.json` maps a case name to the lowercase hex, without `0x`, that the TS SDK's `<Contract>.abi.encodeFunctionData(method, args)` returns. `TsVectorBuilderTest` compares the PHP builder call data with it byte for byte.

- TS SDK: `znn-typescript-sdk` 1.0.5, commit `a8a4da9cd110ede43ecd5bfad7451bc7871022fd`
- Node: v26.10.0
- Captured: 2026-10-08

| Case | TS contract | Method |
| --- | --- | --- |
| `htlc-create` | `HtlcContract` | `Create` |
| `htlc-unlock` | `HtlcContract` | `Unlock` |
| `liquidity-set-token-tuple` | `LiquidityContract` | `SetTokenTuple` |
| `liquidity-nominate-guardians` | `LiquidityContract` | `NominateGuardians` |
| `bridge-set-token-pair` | `BridgeContract` | `SetTokenPair` |
| `token-issue-token` | `TokenContract` | `IssueToken` |

### Capture

```sh
TS_SDK=/path/to/znn-typescript-sdk
(cd "$TS_SDK" && node --input-type=module -e "$(cat <<'JS'
import {HtlcContract, LiquidityContract, BridgeContract, TokenContract} from './dist/index.js';
const ZNN = 'zts1znnxxxxxxxxxxxxx9z4ulx', QSR = 'zts1qsrxxxxxxxxxxxxxmrhjll';
const PILLAR = 'z1qxemdeddedxpyllarxxxxxxxxxxxxxxxsy3fmg', PLASMA = 'z1qxemdeddedxplasmaxxxxxxxxxxxxxxxxsctrp';
const B = Buffer.from('00ff80' + 'ab'.repeat(29), 'hex');
const H = '00f0' + 'ab'.repeat(30);
const strip = (x) => x.replace(/^0x/, '').toLowerCase();
const out = {
  'htlc-create': HtlcContract.abi.encodeFunctionData('Create', [PILLAR, 1700000000, 0, 32, B]),
  'htlc-unlock': HtlcContract.abi.encodeFunctionData('Unlock', [Buffer.from(H, 'hex'), B]),
  'liquidity-set-token-tuple': LiquidityContract.abi.encodeFunctionData('SetTokenTuple', [[ZNN, QSR], [6000, 4000], [4000, 6000], ['100000000', '90000000000000000000']]),
  'liquidity-nominate-guardians': LiquidityContract.abi.encodeFunctionData('NominateGuardians', [[PILLAR, PLASMA]]),
  'bridge-set-token-pair': BridgeContract.abi.encodeFunctionData('SetTokenPair', [2, 1, ZNN, '0xb2e96a63479c2edd2fd62b382c89d5ca79f572d3', true, false, true, '4026531840', 100, 90, '{}']),
  'token-issue-token': TokenContract.abi.encodeFunctionData('IssueToken', ['Test Token', 'TST', 'zenon.network', '90000000000000000000', '90000000000000000000', 8, true, true, false]),
};
for (const k of Object.keys(out)) out[k] = strip(out[k]);
console.log(JSON.stringify(out, null, 4));
JS
)") > test/Fixtures/builders/ts-encoded.json
```
