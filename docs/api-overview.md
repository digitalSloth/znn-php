# API Overview

Reference for the `Zenon` client, its providers, errors, and contract builders.

---

## Client setup

`Zenon` takes three constructor arguments, all optional:

```php
$znn = new \DigitalSloth\ZnnPhp\Zenon(
    nodeUrl: 'https://node.zenonhub.io:35997',
    chainIdentifier: 1,
    httpClient: null,
);
```

- `nodeUrl` needs an `http://` or `https://` scheme. The default is `http://127.0.0.1:35997`.
- `chainIdentifier` defaults to 1 (mainnet).
- An injected Guzzle client (`httpClient`) wins over `nodeUrl`.

The client exposes 13 providers as properties: `accelerator`, `bridge`, `htlc`, `ledger`, `liquidity`, `pillar`, `plasma`, `sentinel`, `spork`, `stake`, `stats`, `swap`, and `token`.

---

## Reading data

- `Address::parse`, `Hash::parse`, and `TokenStandard::parse` turn strings into typed arguments.
- Amounts are `phpseclib3\Math\BigInteger` values in base units.
- Lookups that can miss, such as `ledger->getAccountBlockByHash`, return `null` when the node finds nothing.
- Models have `toJson()`, which returns the node's JSON shape.
- Paged calls accept a page size up to 1024 (50 for memory-pool calls). A larger size throws `\InvalidArgumentException` before any request is sent.

---

## Raw JSON-RPC calls

`$znn->request()` sends any JSON-RPC method and returns the decoded `result`, untyped. Use it for methods the providers do not wrap.

```php
$momentum = $znn->request('ledger.getFrontierMomentum');

$info = $znn->request('ledger.getAccountInfoByAddress', ['z1qxemdeddedxpyllarxxxxxxxxxxxxxxxsy3fmg']);
```

- Params are a list of plain JSON values, not typed primitives.
- By default, JSON objects decode as associative arrays. Pass `associative: false` to decode them as `stdClass`, which keeps an empty object distinct from an empty array.
- Large integers decode as strings.
- Failures throw the same `ApiException` and `HttpException` as provider methods.

---

## Errors

Every SDK exception extends `DigitalSloth\ZnnPhp\Exceptions\Exception`.

- `ApiException`: the node returned a JSON-RPC error. It has `getCode()`, `rpcMethod`, `params`, and `data`.
- `HttpException`: a transport failure, a non-200 response, or invalid JSON.
- `TransactionException`: a block cannot be built, signed, or published.
- `KeyFileDecryptException`: a keyfile cannot be read or decrypted.
- `EncodeException`: ABI encoding failed, including inside builders.
- `DecodeException`: ABI decoding failed.

Invalid arguments throw `\InvalidArgumentException`.

```php
use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;

try {
    $pillars = $znn->pillar->getAll();
} catch (ApiException $e) {
    echo $e->getCode(), ' ', $e->getMessage();
} catch (HttpException $e) {
    echo 'node unreachable: ', $e->getMessage();
}
```

---

## Contract builders

Each embedded-contract provider has builders that return an unsent `AccountBlockTemplate`. Builders make no RPC call. Pass the template to `send`:

```php
$znn->send($znn->pillar->delegate('Name'), $keyPair);
```

Fixed amounts are public constants:

- `Token::ISSUE_FEE`
- `Accelerator::PROJECT_CREATION_FEE`
- `Sentinel::REGISTER_ZNN_AMOUNT`
- `Pillar::REGISTER_ZNN_AMOUNT`

Deviations from the TS SDK:

- `createProject` sends the 1 ZNN fee the node requires (`100000000` base units). The TS SDK sends 10 base units.
- `depositQsr` on `pillar` and `sentinel` sends QSR. The TS SDK sends ZNN.
- `liquidity->setTokenTuple` takes four lists, one per ABI array input.

---

## Available APIs

Paged arguments default to page 0 and the maximum page size.

#### Accelerator

Reads:

- `$znn->accelerator->getAll($pageIndex, $pageSize)`
- `$znn->accelerator->getProjectById($id)`
- `$znn->accelerator->getPhaseById($id)`
- `$znn->accelerator->getPillarVotes($name, $hashes)`
- `$znn->accelerator->getVoteBreakdown($id)`

Builders:

- `$znn->accelerator->createProject($name, $description, $url, $znnFundsNeeded, $qsrFundsNeeded)`
- `$znn->accelerator->addPhase($id, $name, $description, $url, $znnFundsNeeded, $qsrFundsNeeded)`
- `$znn->accelerator->updatePhase($id, $name, $description, $url, $znnFundsNeeded, $qsrFundsNeeded)`
- `$znn->accelerator->donate($amount, $zts)`
- `$znn->accelerator->voteByName($id, $pillarName, $vote)`
- `$znn->accelerator->voteByProdAddress($id, $vote)`

#### Bridge

Reads:

- `$znn->bridge->getBridgeInfo()`
- `$znn->bridge->getOrchestratorInfo()`
- `$znn->bridge->getNetworkInfo($networkClass, $chainId)`
- `$znn->bridge->getAllNetworks($pageIndex, $pageSize)`
- `$znn->bridge->getWrapTokenRequestById($id)`
- `$znn->bridge->getAllWrapTokenRequests($pageIndex, $pageSize)`
- `$znn->bridge->getAllUnsignedWrapTokenRequests($pageIndex, $pageSize)`
- `$znn->bridge->getAllWrapTokenRequestsByToAddress($toAddress, $pageIndex, $pageSize)`
- `$znn->bridge->getAllWrapTokenRequestsByToAddressNetworkClassAndChainId($toAddress, $networkClass, $chainId, $pageIndex, $pageSize)`
- `$znn->bridge->getUnwrapTokenRequestByHashAndLog($txHash, $logIndex)`
- `$znn->bridge->getAllUnwrapTokenRequests($pageIndex, $pageSize)`
- `$znn->bridge->getAllUnwrapTokenRequestsByToAddress($toAddress, $pageIndex, $pageSize)`
- `$znn->bridge->getFeeTokenPair($zts)`
- `$znn->bridge->getSecurityInfo()`
- `$znn->bridge->getTimeChallengesInfo()`

Builders:

- `$znn->bridge->wrapToken($networkClass, $chainId, $toAddress, $amount, $tokenStandard)`
- `$znn->bridge->updateWrapRequest($id, $signature)`
- `$znn->bridge->halt($signature)`
- `$znn->bridge->changeTssECDSAPubKey($pubKey, $oldPubKeySignature, $newPubKeySignature)`
- `$znn->bridge->redeem($transactionHash, $logIndex)`
- `$znn->bridge->unwrapToken($networkClass, $chainId, $transactionHash, $logIndex, $toAddress, $tokenAddress, $amount, $signature)`
- `$znn->bridge->proposeAdministrator($address)`
- `$znn->bridge->setNetwork($networkClass, $chainId, $name, $contractAddress, $metadata)`
- `$znn->bridge->removeNetwork($networkClass, $chainId)`
- `$znn->bridge->setTokenPair($networkClass, $chainId, $tokenStandard, $tokenAddress, $bridgeable, $redeemable, $owned, $minAmount, $feePercentage, $redeemDelay, $metadata)`
- `$znn->bridge->setNetworkMetadata($networkClass, $chainId, $metadata)`
- `$znn->bridge->removeTokenPair($networkClass, $chainId, $tokenStandard, $tokenAddress)`
- `$znn->bridge->unhalt()`
- `$znn->bridge->emergency()`
- `$znn->bridge->changeAdministrator($administrator)`
- `$znn->bridge->setAllowKeyGen($allowKeyGen)`
- `$znn->bridge->setBridgeMetadata($metadata)`
- `$znn->bridge->revokeUnwrapRequest($transactionHash, $logIndex)`
- `$znn->bridge->nominateGuardians($guardians)`
- `$znn->bridge->setOrchestratorInfo($windowSize, $keyGenThreshold, $confirmationsToFinality, $estimatedMomentumTime)`

#### Htlc

Reads:

- `$znn->htlc->getById($id)`
- `$znn->htlc->getProxyUnlockStatus($address)`

Builders:

- `$znn->htlc->create($token, $amount, $hashLocked, $expirationTime, $hashType, $keyMaxSize, $hashLock)`
- `$znn->htlc->reclaim($id)`
- `$znn->htlc->unlock($id, $preimage)`
- `$znn->htlc->denyProxyUnlock()`
- `$znn->htlc->allowProxyUnlock()`

#### Ledger

Reads:

- `$znn->ledger->getUnconfirmedBlocksByAddress($address, $pageIndex, $pageSize)`
- `$znn->ledger->getUnreceivedBlocksByAddress($address, $pageIndex, $pageSize)`
- `$znn->ledger->getFrontierAccountBlock($address)`
- `$znn->ledger->getAccountBlockByHash($hash)`
- `$znn->ledger->getAccountBlocksByHeight($address, $height, $count)`
- `$znn->ledger->getAccountBlocksByPage($address, $pageIndex, $pageSize)`
- `$znn->ledger->getAccountInfoByAddress($address)`
- `$znn->ledger->getFrontierMomentum()`
- `$znn->ledger->getMomentumBeforeTime($time)`
- `$znn->ledger->getMomentumByHash($hash)`
- `$znn->ledger->getMomentumsByHeight($height, $count)`
- `$znn->ledger->getMomentumsByPage($pageIndex, $pageSize)`
- `$znn->ledger->getDetailedMomentumsByHeight($height, $count)`

Publishing:

- `$znn->ledger->publishRawTransaction($block)`

#### Liquidity

Reads:

- `$znn->liquidity->getLiquidityInfo()`
- `$znn->liquidity->getLiquidityStakeEntriesByAddress($address, $pageIndex, $pageSize)`
- `$znn->liquidity->getUncollectedReward($address)`
- `$znn->liquidity->getFrontierRewardByPage($address, $pageIndex, $pageSize)`
- `$znn->liquidity->getSecurityInfo()`
- `$znn->liquidity->getTimeChallengesInfo()`

Builders:

- `$znn->liquidity->liquidityStake($durationInSec, $amount, $zts)`
- `$znn->liquidity->cancelLiquidityStake($id)`
- `$znn->liquidity->unlockLiquidityStakeEntries($zts)`
- `$znn->liquidity->setTokenTuple($tokenStandards, $znnPercentages, $qsrPercentages, $minAmounts)`
- `$znn->liquidity->nominateGuardians($guardians)`
- `$znn->liquidity->proposeAdministrator($address)`
- `$znn->liquidity->setIsHalted($isHalted)`
- `$znn->liquidity->setAdditionalReward($znnReward, $qsrReward)`
- `$znn->liquidity->changeAdministrator($administrator)`
- `$znn->liquidity->collectReward()`
- `$znn->liquidity->emergency()`

#### Pillar

Reads:

- `$znn->pillar->getQsrRegistrationCost()`
- `$znn->pillar->getAll($pageIndex, $pageSize)`
- `$znn->pillar->getByOwner($address)`
- `$znn->pillar->getByName($name)`
- `$znn->pillar->checkNameAvailability($name)`
- `$znn->pillar->getDelegatedPillar($address)`
- `$znn->pillar->getPillarEpochHistory($name, $pageIndex, $pageSize)`
- `$znn->pillar->getPillarsHistoryByEpoch($epoch, $pageIndex, $pageSize)`
- `$znn->pillar->getDepositedQsr($address)`
- `$znn->pillar->getUncollectedReward($address)`
- `$znn->pillar->getFrontierRewardByPage($address, $pageIndex, $pageSize)`

Builders:

- `$znn->pillar->register($name, $producerAddress, $rewardAddress, $giveBlockRewardPercentage, $giveDelegateRewardPercentage)`
- `$znn->pillar->registerLegacy($name, $producerAddress, $rewardAddress, $publicKey, $signature, $giveBlockRewardPercentage, $giveDelegateRewardPercentage)`
- `$znn->pillar->updatePillar($name, $producerAddress, $rewardAddress, $giveBlockRewardPercentage, $giveDelegateRewardPercentage)`
- `$znn->pillar->revoke($name)`
- `$znn->pillar->delegate($name)`
- `$znn->pillar->undelegate()`
- `$znn->pillar->collectRewards()`
- `$znn->pillar->depositQsr($amount)`
- `$znn->pillar->withdrawQsr()`

#### Plasma

Reads:

- `$znn->plasma->get($address)`
- `$znn->plasma->getEntriesByAddress($address, $pageIndex, $pageSize)`
- `$znn->plasma->getRequiredPoWForAccountBlock($param)`

Builders:

- `$znn->plasma->fuse($beneficiary, $amount)`
- `$znn->plasma->cancel($id)`

#### Sentinel

Reads:

- `$znn->sentinel->getAllActive($pageIndex, $pageSize)`
- `$znn->sentinel->getByOwner($owner)`
- `$znn->sentinel->getDepositedQsr($address)`
- `$znn->sentinel->getUncollectedReward($address)`
- `$znn->sentinel->getFrontierRewardByPage($address, $pageIndex, $pageSize)`

Builders:

- `$znn->sentinel->register()`
- `$znn->sentinel->revoke()`
- `$znn->sentinel->collectRewards()`
- `$znn->sentinel->depositQsr($amount)`
- `$znn->sentinel->withdrawQsr()`

#### Spork

Reads:

- `$znn->spork->getAll($pageIndex, $pageSize)`

Builders:

- `$znn->spork->createSpork($name, $description)`
- `$znn->spork->activateSpork($id)`

#### Stake

Reads:

- `$znn->stake->getEntriesByAddress($address, $pageIndex, $pageSize)`
- `$znn->stake->getUncollectedReward($address)`
- `$znn->stake->getFrontierRewardByPage($address, $pageIndex, $pageSize)`

Builders:

- `$znn->stake->stake($durationInSec, $amount)`
- `$znn->stake->cancel($id)`
- `$znn->stake->collectReward()`

#### Stats

Reads:

- `$znn->stats->osInfo()`
- `$znn->stats->processInfo()`
- `$znn->stats->networkInfo()`
- `$znn->stats->syncInfo()`
- `$znn->stats->extraData()`

#### Swap

Reads:

- `$znn->swap->getAssetsByKeyIdHash($keyIdHash)`
- `$znn->swap->getAssets()`
- `$znn->swap->getLegacyPillars()`

Builders:

- `$znn->swap->retrieveAssets($pubKey, $signature)`

#### Token

Reads:

- `$znn->token->getAll($pageIndex, $pageSize)`
- `$znn->token->getByOwner($address, $pageIndex, $pageSize)`
- `$znn->token->getByZts($tokenStandard)`

Builders:

- `$znn->token->issueToken($tokenName, $tokenSymbol, $tokenDomain, $totalSupply, $maxSupply, $decimals, $mintable, $burnable, $utility)`
- `$znn->token->mint($tokenStandard, $amount, $receiveAddress)`
- `$znn->token->burnToken($tokenStandard, $amount)`
- `$znn->token->updateToken($tokenStandard, $owner, $isMintable, $isBurnable)`

---

## Next steps

- [Examples](./examples.md)
- [Wallet Management](./wallet.md)
- [ABI](./abi.md)
