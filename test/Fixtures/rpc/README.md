# RPC fixtures

Each file is the full JSON-RPC response body of one method, as a mainnet node returns it (except the scrubbed `stats.*` host and peer values noted below), pretty-printed with `jq .`. Tests read `['result']`. Amounts arrive as JSON strings.

- Node: `https://node.zenonhub.io:35997`
- Captured: 2026-10-08 (frontier momentum 14372130 at the first capture)

Paged methods use `pageSize` 2 (`count` 2 for by-height methods). A list or map above 3 entries is trimmed to its first 3 entries with `jq`, and `count` keeps the captured value.

## Capture

```sh
NODE=https://node.zenonhub.io:35997
rpc() { curl -s -X POST "$NODE" -H 'Content-Type: application/json' \
  -d "{\"jsonrpc\":\"2.0\",\"id\":1,\"method\":\"$1\",\"params\":$2}"; }
rpc ledger.getFrontierMomentum '[]' | jq . > ledger.getFrontierMomentum.json
```

Addresses used as parameters:

- `A` = `z1qp930kvkrpreke27mqf9nvedpn0cfd5f6qmr8y`, an address with 9178 blocks and unreceived blocks.
- `B` = `z1qzlaadsmar8pm0rdfwkctvxc8n2g5gaadxvmqj`, an address with a non-empty `balanceInfoMap`.

## Files

| File | Params | Notes |
| --- | --- | --- |
| `ledger.getUnconfirmedBlocksByAddress.json` | `[A, 0, 2]` | assembled from the first block of `ledger.getUnreceivedBlocksByAddress.json`: the mainnet memory pool was empty at capture |
| `ledger.getUnreceivedBlocksByAddress.json` | `[A, 0, 2]` | |
| `ledger.getFrontierAccountBlock.json` | `[A]` | |
| `ledger.getAccountBlockByHash.json` | `["494e0840be62b9d7767e65d7bbc9f5ae5b9ece4d88c65905395eabec06691f0f"]` | plasma contract receive with one descendant block |
| `ledger.getAccountBlocksByHeight.json` | `[A, 9000, 2]` | |
| `ledger.getAccountBlocksByPage.json` | `[A, 0, 2]` | |
| `ledger.getAccountInfoByAddress.json` | `[B]` | |
| `ledger.getFrontierMomentum.json` | `[]` | |
| `ledger.getMomentumBeforeTime.json` | `[1791459000]` | |
| `ledger.getMomentumByHash.json` | `["0033c7fbc5f5c85971f3bdfb22a77abc64efc4c9c7cd83dd7414c6c0db375c84"]` | trimmed (`content` has 4 entries) |
| `ledger.getMomentumsByHeight.json` | `[14368827, 2]` | trimmed (`content` has 4 entries per momentum) |
| `ledger.getMomentumsByHeight.genesis.json` | `[1, 1]` | genesis momentum, trimmed (`content` has 3 of 14094 entries); `data` holds base64 text |
| `ledger.getMomentumsByPage.json` | `[0, 2]` | |
| `ledger.getDetailedMomentumsByHeight.json` | `[14368827, 2]` | trimmed (`blocks` and `content` have 4 entries) |
| `embedded.token.getAll.json` | `[0, 2]` | |
| `embedded.token.getByOwner.json` | `["z1qqd7hqaeq3c9ule8hkf4gmza862ek7dkcuglan", 0, 2]` | |
| `embedded.token.getByZts.json` | `["zts1p3k9353n3zt6kz4250ffmd"]` | `maxSupply` exceeds `9223372036854775807` |
| `embedded.plasma.get.json` | `["z1qp972aed9levp34gwn32xw24j2evsmcmu6knx0"]` | |
| `embedded.plasma.getEntriesByAddress.json` | `["z1qp972aed9levp34gwn32xw24j2evsmcmu6knx0", 0, 2]` | the node omits `isRevocable` |
| `embedded.plasma.getRequiredPoWForAccountBlock.json` | `[{"address": A, "blockType": 2, "toAddress": B, "data": ""}]` | |
| `embedded.stake.getEntriesByAddress.json` | `["z1qqf8urvszzlckksz4m4e2skklkrdxcdkzy807k", 0, 2]` | |
| `embedded.stake.getUncollectedReward.json` | `["z1qqf8urvszzlckksz4m4e2skklkrdxcdkzy807k"]` | |
| `embedded.stake.getFrontierRewardByPage.json` | `["z1qqf8urvszzlckksz4m4e2skklkrdxcdkzy807k", 0, 2]` | |
| `embedded.swap.getAssets.json` | `[]` | trimmed (5002 entries); every mainnet entry holds zero `znn` and `qsr` |
| `embedded.swap.getAssetsByKeyIdHash.json` | `["00218c7ccd0935c0a5eee11c8e1f8d276b7d1d72b8cb67974fb206155a75a8c8"]` | the result carries `keyIdHash` |
| `embedded.swap.getLegacyPillars.json` | `[]` | trimmed (46 entries) |
| `embedded.htlc.getById.json` | `["84367b2fffd92d6ef0d319c3d6c167de780bdeb9fe3526f5801ca065089fd092"]` | create block hash found on the HTLC contract |
| `embedded.htlc.getProxyUnlockStatus.json` | `["z1qqf8urvszzlckksz4m4e2skklkrdxcdkzy807k"]` | boolean result |
| `embedded.accelerator.getAll.json` | `[15, 2]` | page holds a project with 3 phases |
| `embedded.accelerator.getProjectById.json` | `["f86c185058d7ed83bc959b57db335f7b3b5f4ed752293a5e7714654a74a82260"]` | |
| `embedded.accelerator.getPhaseById.json` | `["a331c580fdcfc2b985ce7900250ad72a0d787e1e078ad0d8b79ec9a21a2d5571"]` | |
| `embedded.accelerator.getPillarVotes.json` | `["DeeZNNutz.com", [project id above, phase id above, "d53b639ead38c38336232c40199b1f77927bcd338d853a6b5c67b962d27d2319"]]` | no `null` entry occurred on mainnet |
| `embedded.accelerator.getVoteBreakdown.json` | `["f86c185058d7ed83bc959b57db335f7b3b5f4ed752293a5e7714654a74a82260"]` | |
| `embedded.pillar.getQsrRegistrationCost.json` | `[]` | string result |
| `embedded.pillar.getAll.json` | `[0, 2]` | |
| `embedded.pillar.getByOwner.json` | `["z1qrztagl9rukq3ltdflnvg4zrvpfp84mydfejk9"]` | |
| `embedded.pillar.getByName.json` | `["DeeZNNutz.com"]` | |
| `embedded.pillar.checkNameAvailability.json` | `["DeeZNNutz.com"]` | boolean result |
| `embedded.pillar.getDelegatedPillar.json` | `["z1qqf8urvszzlckksz4m4e2skklkrdxcdkzy807k"]` | |
| `embedded.pillar.getPillarEpochHistory.json` | `["DeeZNNutz.com", 0, 2]` | |
| `embedded.pillar.getPillarsHistoryByEpoch.json` | `[1776, 0, 2]` | |
| `embedded.pillar.getDepositedQsr.json` | `["z1qrztagl9rukq3ltdflnvg4zrvpfp84mydfejk9"]` | string result |
| `embedded.pillar.getUncollectedReward.json` | `["z1qrztagl9rukq3ltdflnvg4zrvpfp84mydfejk9"]` | |
| `embedded.pillar.getFrontierRewardByPage.json` | `["z1qrztagl9rukq3ltdflnvg4zrvpfp84mydfejk9", 0, 2]` | |
| `embedded.sentinel.getAllActive.json` | `[0, 2]` | |
| `embedded.sentinel.getByOwner.json` | `["z1qp78nml2gtc9zxmgfv7pjegm4s6fjnhm2thnuv"]` | |
| `embedded.sentinel.getDepositedQsr.json` | `["z1qp78nml2gtc9zxmgfv7pjegm4s6fjnhm2thnuv"]` | string result |
| `embedded.sentinel.getUncollectedReward.json` | `["z1qp78nml2gtc9zxmgfv7pjegm4s6fjnhm2thnuv"]` | |
| `embedded.sentinel.getFrontierRewardByPage.json` | `["z1qp78nml2gtc9zxmgfv7pjegm4s6fjnhm2thnuv", 0, 2]` | |
| `embedded.spork.getAll.json` | `[0, 2]` | |
| `embedded.bridge.getBridgeInfo.json` | `[]` | |
| `embedded.bridge.getOrchestratorInfo.json` | `[]` | |
| `embedded.bridge.getNetworkInfo.json` | `[2, 1]` | trimmed (`tokenPairs` has 4 entries) |
| `embedded.bridge.getAllNetworks.json` | `[0, 2]` | trimmed (`tokenPairs` has 4 entries on the first network) |
| `embedded.bridge.getWrapTokenRequestById.json` | `["e3ed187a8f0594dbf73114b9ee5ce660f46ab4b99fac5edfdeef03d831b61ff2"]` | the node adds a `token` object |
| `embedded.bridge.getAllWrapTokenRequests.json` | `[0, 2]` | the node adds a `token` object |
| `embedded.bridge.getAllWrapTokenRequestsByToAddress.json` | `["0xbe090c3788bc0383165cf92283df919308901c87", 0, 2]` | |
| `embedded.bridge.getAllWrapTokenRequestsByToAddressNetworkClassAndChainId.json` | `["0xbe090c3788bc0383165cf92283df919308901c87", 2, 1, 0, 2]` | |
| `embedded.bridge.getAllUnsignedWrapTokenRequests.json` | `[0, 2]` | only 3 unsigned requests existed |
| `embedded.bridge.getUnwrapTokenRequestByHashAndLog.json` | `["00149ed5a387f0d8abdb21bd20e334d6d3b046fca08081925f8e34fa3c13534d", 74]` | the node adds a `token` object |
| `embedded.bridge.getAllUnwrapTokenRequests.json` | `[0, 2]` | |
| `embedded.bridge.getAllUnwrapTokenRequestsByToAddress.json` | `["z1qp53j4f49te2ydtepjg9wkpxjp62k3qy4mgdwg", 0, 2]` | the node answers `unknown network` for `z1qr9vtwsfr2n0nsxl2nfh6l5esqjh2wfj85cfq9` |
| `embedded.bridge.getFeeTokenPair.json` | `["zts1znnxxxxxxxxxxxxx9z4ulx"]` | |
| `embedded.bridge.getSecurityInfo.json` | `[]` | |
| `embedded.bridge.getTimeChallengesInfo.json` | `[]` | the node serialises the entries with capitalised keys (`MethodName`) |
| `embedded.liquidity.getLiquidityInfo.json` | `[]` | |
| `embedded.liquidity.getLiquidityStakeEntriesByAddress.json` | `["z1qzdaaacqdpp0sukztstumfd2lcalpuv34a8u2t", 0, 2]` | |
| `embedded.liquidity.getUncollectedReward.json` | `["z1qzdaaacqdpp0sukztstumfd2lcalpuv34a8u2t"]` | |
| `embedded.liquidity.getFrontierRewardByPage.json` | `["z1qzdaaacqdpp0sukztstumfd2lcalpuv34a8u2t", 0, 2]` | |
| `embedded.liquidity.getSecurityInfo.json` | `[]` | |
| `embedded.liquidity.getTimeChallengesInfo.json` | `[]` | the node serialises the entries with capitalised keys |
| `stats.osInfo.json` | `[]` | host strings (`platform`, `platformFamily`, `platformVersion`, `kernelVersion`) replaced with neutral values |
| `stats.processInfo.json` | `[]` | |
| `stats.networkInfo.json` | `[]` | trimmed (`peers` has 16 entries); the node adds a `name` to each peer; peer `ip` values replaced with documentation addresses (`192.0.2.1`, `198.51.100.1`, `203.0.113.1`) |
| `stats.syncInfo.json` | `[]` | |
| `stats.extraData.json` | `[]` | the result is a JSON string holding an object |
