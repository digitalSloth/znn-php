<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Model;

use DigitalSloth\ZnnPhp\Model\Embedded\BridgeInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\BridgeNetworkInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\BridgeNetworkInfoList;
use DigitalSloth\ZnnPhp\Model\Embedded\DelegationInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\FusionEntryList;
use DigitalSloth\ZnnPhp\Model\Embedded\GetRequiredPowResponse;
use DigitalSloth\ZnnPhp\Model\Embedded\HtlcInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\LiquidityInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\LiquidityStakeList;
use DigitalSloth\ZnnPhp\Model\Embedded\OrchestratorInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\Phase;
use DigitalSloth\ZnnPhp\Model\Embedded\PillarEpochHistoryList;
use DigitalSloth\ZnnPhp\Model\Embedded\PillarInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\PillarInfoList;
use DigitalSloth\ZnnPhp\Model\Embedded\PillarVote;
use DigitalSloth\ZnnPhp\Model\Embedded\PlasmaInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\Project;
use DigitalSloth\ZnnPhp\Model\Embedded\ProjectList;
use DigitalSloth\ZnnPhp\Model\Embedded\RewardDeposit;
use DigitalSloth\ZnnPhp\Model\Embedded\RewardHistoryList;
use DigitalSloth\ZnnPhp\Model\Embedded\SecurityInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\SentinelInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\SentinelInfoList;
use DigitalSloth\ZnnPhp\Model\Embedded\SporkList;
use DigitalSloth\ZnnPhp\Model\Embedded\StakeList;
use DigitalSloth\ZnnPhp\Model\Embedded\SwapAssetEntry;
use DigitalSloth\ZnnPhp\Model\Embedded\SwapAssetList;
use DigitalSloth\ZnnPhp\Model\Embedded\SwapLegacyPillarList;
use DigitalSloth\ZnnPhp\Model\Embedded\TimeChallengesList;
use DigitalSloth\ZnnPhp\Model\Embedded\UncollectedReward;
use DigitalSloth\ZnnPhp\Model\Embedded\UnwrapTokenRequest;
use DigitalSloth\ZnnPhp\Model\Embedded\UnwrapTokenRequestList;
use DigitalSloth\ZnnPhp\Model\Embedded\VoteBreakdown;
use DigitalSloth\ZnnPhp\Model\Embedded\WrapTokenRequest;
use DigitalSloth\ZnnPhp\Model\Embedded\WrapTokenRequestList;
use DigitalSloth\ZnnPhp\Model\Embedded\ZtsFeesInfo;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlock;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockList;
use DigitalSloth\ZnnPhp\Model\Nom\AccountInfo;
use DigitalSloth\ZnnPhp\Model\Nom\DetailedMomentumList;
use DigitalSloth\ZnnPhp\Model\Nom\Momentum;
use DigitalSloth\ZnnPhp\Model\Nom\MomentumList;
use DigitalSloth\ZnnPhp\Model\Nom\Token;
use DigitalSloth\ZnnPhp\Model\Nom\TokenList;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Stats\ExtraData;
use DigitalSloth\ZnnPhp\Model\Stats\NetworkInfo;
use DigitalSloth\ZnnPhp\Model\Stats\OsInfo;
use DigitalSloth\ZnnPhp\Model\Stats\ProcessInfo;
use DigitalSloth\ZnnPhp\Model\Stats\SyncInfo;
use DigitalSloth\ZnnPhp\Test\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class RoundTripTest extends TestCase
{
    /**
     * Each row is [fixture file, model class, whether the result is a list of models].
     */
    public static function fixtureProvider(): array
    {
        $rows = [
            ['ledger.getUnconfirmedBlocksByAddress', AccountBlockList::class, false],
            ['ledger.getUnreceivedBlocksByAddress', AccountBlockList::class, false],
            ['ledger.getFrontierAccountBlock', AccountBlock::class, false],
            ['ledger.getAccountBlockByHash', AccountBlock::class, false],
            ['ledger.getAccountBlocksByHeight', AccountBlockList::class, false],
            ['ledger.getAccountBlocksByPage', AccountBlockList::class, false],
            ['ledger.getAccountInfoByAddress', AccountInfo::class, false],
            ['ledger.getFrontierMomentum', Momentum::class, false],
            ['ledger.getMomentumBeforeTime', Momentum::class, false],
            ['ledger.getMomentumByHash', Momentum::class, false],
            ['ledger.getMomentumsByHeight', MomentumList::class, false],
            ['ledger.getMomentumsByHeight.genesis', MomentumList::class, false],
            ['ledger.getMomentumsByPage', MomentumList::class, false],
            ['ledger.getDetailedMomentumsByHeight', DetailedMomentumList::class, false],
            ['embedded.token.getAll', TokenList::class, false],
            ['embedded.token.getByOwner', TokenList::class, false],
            ['embedded.token.getByZts', Token::class, false],
            ['embedded.plasma.get', PlasmaInfo::class, false],
            ['embedded.plasma.getEntriesByAddress', FusionEntryList::class, false],
            ['embedded.plasma.getRequiredPoWForAccountBlock', GetRequiredPowResponse::class, false],
            ['embedded.stake.getEntriesByAddress', StakeList::class, false],
            ['embedded.stake.getUncollectedReward', UncollectedReward::class, false],
            ['embedded.stake.getFrontierRewardByPage', RewardHistoryList::class, false],
            ['embedded.swap.getAssets', SwapAssetList::class, false],
            ['embedded.swap.getLegacyPillars', SwapLegacyPillarList::class, false],
            ['embedded.htlc.getById', HtlcInfo::class, false],
            ['embedded.accelerator.getAll', ProjectList::class, false],
            ['embedded.accelerator.getProjectById', Project::class, false],
            ['embedded.accelerator.getPhaseById', Phase::class, false],
            ['embedded.accelerator.getPillarVotes', PillarVote::class, true],
            ['embedded.accelerator.getVoteBreakdown', VoteBreakdown::class, false],
            ['embedded.pillar.getAll', PillarInfoList::class, false],
            ['embedded.pillar.getByOwner', PillarInfo::class, true],
            ['embedded.pillar.getByName', PillarInfo::class, false],
            ['embedded.pillar.getDelegatedPillar', DelegationInfo::class, false],
            ['embedded.pillar.getPillarEpochHistory', PillarEpochHistoryList::class, false],
            ['embedded.pillar.getPillarsHistoryByEpoch', PillarEpochHistoryList::class, false],
            ['embedded.pillar.getUncollectedReward', UncollectedReward::class, false],
            ['embedded.pillar.getFrontierRewardByPage', RewardHistoryList::class, false],
            ['embedded.sentinel.getAllActive', SentinelInfoList::class, false],
            ['embedded.sentinel.getByOwner', SentinelInfo::class, false],
            ['embedded.sentinel.getUncollectedReward', UncollectedReward::class, false],
            ['embedded.sentinel.getFrontierRewardByPage', RewardHistoryList::class, false],
            ['embedded.spork.getAll', SporkList::class, false],
            ['embedded.bridge.getBridgeInfo', BridgeInfo::class, false],
            ['embedded.bridge.getOrchestratorInfo', OrchestratorInfo::class, false],
            ['embedded.bridge.getNetworkInfo', BridgeNetworkInfo::class, false],
            ['embedded.bridge.getAllNetworks', BridgeNetworkInfoList::class, false],
            ['embedded.bridge.getWrapTokenRequestById', WrapTokenRequest::class, false],
            ['embedded.bridge.getAllWrapTokenRequests', WrapTokenRequestList::class, false],
            ['embedded.bridge.getAllWrapTokenRequestsByToAddress', WrapTokenRequestList::class, false],
            ['embedded.bridge.getAllWrapTokenRequestsByToAddressNetworkClassAndChainId', WrapTokenRequestList::class, false],
            ['embedded.bridge.getAllUnsignedWrapTokenRequests', WrapTokenRequestList::class, false],
            ['embedded.bridge.getUnwrapTokenRequestByHashAndLog', UnwrapTokenRequest::class, false],
            ['embedded.bridge.getAllUnwrapTokenRequests', UnwrapTokenRequestList::class, false],
            ['embedded.bridge.getAllUnwrapTokenRequestsByToAddress', UnwrapTokenRequestList::class, false],
            ['embedded.bridge.getFeeTokenPair', ZtsFeesInfo::class, false],
            ['embedded.bridge.getSecurityInfo', SecurityInfo::class, false],
            ['embedded.bridge.getTimeChallengesInfo', TimeChallengesList::class, false],
            ['embedded.liquidity.getLiquidityInfo', LiquidityInfo::class, false],
            ['embedded.liquidity.getLiquidityStakeEntriesByAddress', LiquidityStakeList::class, false],
            ['embedded.liquidity.getUncollectedReward', RewardDeposit::class, false],
            ['embedded.liquidity.getFrontierRewardByPage', RewardHistoryList::class, false],
            ['embedded.liquidity.getSecurityInfo', SecurityInfo::class, false],
            ['embedded.liquidity.getTimeChallengesInfo', TimeChallengesList::class, false],
            ['stats.osInfo', OsInfo::class, false],
            ['stats.processInfo', ProcessInfo::class, false],
            ['stats.networkInfo', NetworkInfo::class, false],
            ['stats.syncInfo', SyncInfo::class, false],
        ];

        return array_combine(array_column($rows, 0), $rows);
    }

    #[DataProvider('fixtureProvider')]
    public function testRoundTrip(string $file, string $class, bool $isList): void
    {
        $result = $this->fixture("rpc/$file.json")['result'];
        $expected = self::nullBinaryToEmpty(self::fillDescendantKeys($result));

        if (str_contains(strtolower($file), 'wraptokenrequest')) {
            // The node adds a token object to each wrap and unwrap request; the model has no such field.
            $expected = self::withoutKey($expected, 'token');
        }

        if ($file === 'stats.networkInfo') {
            // The node adds a name to each peer; the model has no such field.
            $expected = self::withoutKey($expected, 'name');
        }

        if ($file === 'embedded.plasma.getEntriesByAddress') {
            // The node omits isRevocable; the model defaults it to false.
            $expected['list'] = array_map(fn (array $entry) => $entry + ['isRevocable' => false], $expected['list']);
        }

        if ($file === 'embedded.plasma.getRequiredPoWForAccountBlock') {
            // Nodes without dynamic plasma omit requiredFusedPlasma; the model keeps it null.
            $expected += ['requiredFusedPlasma' => null];
        }

        $actual = $isList
            ? array_map(fn (?array $item) => $item === null ? null : $class::fromJson($item)->toJson(), $result)
            : $class::fromJson($result)->toJson();

        $this->assertJsonRoundTrip($expected, $actual);
    }

    public function testRequiredFusedPlasmaRoundTrip(): void
    {
        $result = $this->fixture('rpc/embedded.plasma.getRequiredPoWForAccountBlock.json')['result'];
        $result['requiredFusedPlasma'] = 42000;

        $response = GetRequiredPowResponse::fromJson($result);

        $this->assertSame(42000, $response->requiredFusedPlasma);
        $this->assertJsonRoundTrip($result, $response->toJson());
    }

    public function testMomentumContentIsDecoded(): void
    {
        $momentum = Momentum::fromJson($this->fixture('rpc/ledger.getMomentumByHash.json')['result']);

        $this->assertNotEmpty($momentum->content);
    }

    public function testGenesisMomentumDataIsBase64(): void
    {
        $json = $this->fixture('rpc/ledger.getMomentumsByHeight.genesis.json')['result']['list'][0];
        $momentum = Momentum::fromJson($json);

        $this->assertSame(
            "000000000000000000004dd040595540d43ce8ff5946eeaa403fb13d0e582d8f#We are all Satoshi#Don't trust. Verify",
            $momentum->data,
        );
        $this->assertSame($json['data'], $momentum->toJson()['data']);
    }

    public function testExtraDataRoundTrip(): void
    {
        $result = $this->fixture('rpc/stats.extraData.json')['result'];
        $decoded = json_decode($result, true, 512, JSON_BIGINT_AS_STRING | JSON_THROW_ON_ERROR);

        $this->assertJsonRoundTrip($decoded, ExtraData::fromJson($decoded)->toJson());
    }

    public function testSwapAssetEntryRoundTrip(): void
    {
        $result = $this->fixture('rpc/embedded.swap.getAssetsByKeyIdHash.json')['result'];

        $entry = SwapAssetEntry::fromJson(Hash::parse($result['keyIdHash']), $result);

        $this->assertJsonRoundTrip($result, $entry->toJson());
    }

    public function testHtlcHashLockIsRawBytes(): void
    {
        $json = $this->fixture('rpc/embedded.htlc.getById.json')['result'];
        $htlc = HtlcInfo::fromJson($json);

        $this->assertNotSame('', $htlc->hashLock);
        $this->assertSame($json['hashLock'], base64_encode($htlc->hashLock));
    }

    public function testAmountAbovePhpIntMaxSurvives(): void
    {
        $json = $this->fixture('rpc/embedded.token.getByZts.json')['result'];
        $token = Token::fromJson($json);

        $this->assertTrue($token->maxSupply->compare(new \phpseclib3\Math\BigInteger((string) PHP_INT_MAX)) > 0);
        $this->assertSame($json['maxSupply'], $token->toJson()['maxSupply']);
    }

    private static function withoutKey(array $value, string $key): array
    {
        unset($value[$key]);

        return array_map(fn (mixed $item) => is_array($item) ? self::withoutKey($item, $key) : $item, $value);
    }

    /**
     * The node omits null token, confirmationDetail and pairedAccountBlock on descendant blocks; the model emits them as null.
     */
    private static function fillDescendantKeys(array $value): array
    {
        foreach ($value as $key => $item) {
            if (is_array($item)) {
                $value[$key] = self::fillDescendantKeys($item);
            }
        }

        if (isset($value['descendantBlocks']) && is_array($value['descendantBlocks'])) {
            $value['descendantBlocks'] = array_map(
                fn (array $block) => $block + ['token' => null, 'confirmationDetail' => null, 'pairedAccountBlock' => null],
                $value['descendantBlocks']
            );
        }

        return $value;
    }

    /**
     * The SDK maps an absent binary field to an empty string.
     */
    private static function nullBinaryToEmpty(array $value): array
    {
        foreach ($value as $key => $item) {
            if (is_array($item)) {
                $value[$key] = self::nullBinaryToEmpty($item);
            } elseif ($item === null && in_array($key, ['data', 'publicKey', 'signature'], true)) {
                $value[$key] = '';
            }
        }

        return $value;
    }
}
