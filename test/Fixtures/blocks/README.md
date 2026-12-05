# Block fixtures

Each file is the raw `result` object of `ledger.getAccountBlockByHash` from a mainnet node. Amounts arrive as JSON strings.

- Node: `https://node.zenonhub.io:35997`
- Captured: 2026-10-08 (frontier momentum 14371607)
- PHP: PHP 8.5.10 (cli) (built: Aug 25 2026 21:09:32) (NTS)
- CPU: Apple M1 Pro
- SHA3-256 hash rate: 2865784 H/s (about 27 s on average for difficulty 78750000)

| File | Block hash | Momentum height |
| --- | --- | --- |
| `user-send-pow.json` | `f55d247ee36bf3976a72463ac90067eff64b2003cb54dd6c3a31f11af574f563` | 14367425 |
| `user-send-contract.json` | `19098ca88c5380963ece6c4ba8cc63055f8b60eb4f8d22403dab9c1916593fc6` | 14370620 |
| `user-receive.json` | `5d1ba264f9d5a92a24dac54200b97aebd2461b1cce847673e84f0f6487cb21f8` | 14369774 |
| `user-send-transfer.json` | `8348835f9be2bdcfea5dfc00684374a1784b891d6710aca56abfa7bbb0136ce7` | 13868009 |

`user-send-pow.json` carries a 4-byte contract call `data` (a send to the pillar contract) because no PoW user send with empty data appeared in the scanned range.

`user-send-transfer.json` is a token transfer with a non-zero amount (`100000000000`), which covers the amount preimage in `computeHash`.

## Capture

```sh
NODE=https://node.zenonhub.io:35997
OUT=$(mktemp)
rpc() { curl -s -X POST "$NODE" -H 'Content-Type: application/json' \
  -d "{\"jsonrpc\":\"2.0\",\"id\":1,\"method\":\"$1\",\"params\":$2}"; }
TOP=$(rpc ledger.getFrontierMomentum '[]' | jq '.result.height')
rpc ledger.getDetailedMomentumsByHeight "[$((TOP - 1000)), 100]" > "$OUT"
```

Blocks sit under `.result.list[].blocks[]`. Selection filters, applied to leaf blocks (`.descendantBlocks | length == 0`) and repeated over earlier 100-momentum windows:

- PoW send: `.blockType == 2 and .difficulty > 0`
- Contract send: `.blockType == 2 and .data != null and .data != "" and (.toAddress | startswith("z1qxemdeddedx"))`
- Receive: `.blockType == 3`

Each block is then saved with `rpc ledger.getAccountBlockByHash "[\"$HASH\"]" | jq '.result'`.
