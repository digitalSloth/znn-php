<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Providers;

use DigitalSloth\ZnnPhp\Model\Embedded\LiquidityInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\LiquidityStakeList;
use DigitalSloth\ZnnPhp\Model\Embedded\RewardDeposit;
use DigitalSloth\ZnnPhp\Model\Embedded\RewardHistoryList;
use DigitalSloth\ZnnPhp\Model\Embedded\SecurityInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\TimeChallengesList;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Zenon;
use PHPUnit\Framework\Attributes\DataProvider;

class LiquidityProviderTest extends ProviderTestCase
{
    public static function methods(): array
    {
        return [
            ['embedded.liquidity.getLiquidityInfo', fn (Zenon $z) => $z->liquidity->getLiquidityInfo(), [], LiquidityInfo::class],
            ['embedded.liquidity.getLiquidityStakeEntriesByAddress', fn (Zenon $z) => $z->liquidity->getLiquidityStakeEntriesByAddress(Address::parse('z1qzdaaacqdpp0sukztstumfd2lcalpuv34a8u2t'), 0, 2), ['z1qzdaaacqdpp0sukztstumfd2lcalpuv34a8u2t', 0, 2], LiquidityStakeList::class],
            ['embedded.liquidity.getUncollectedReward', fn (Zenon $z) => $z->liquidity->getUncollectedReward(Address::parse('z1qzdaaacqdpp0sukztstumfd2lcalpuv34a8u2t')), ['z1qzdaaacqdpp0sukztstumfd2lcalpuv34a8u2t'], RewardDeposit::class],
            ['embedded.liquidity.getFrontierRewardByPage', fn (Zenon $z) => $z->liquidity->getFrontierRewardByPage(Address::parse('z1qzdaaacqdpp0sukztstumfd2lcalpuv34a8u2t'), 0, 2), ['z1qzdaaacqdpp0sukztstumfd2lcalpuv34a8u2t', 0, 2], RewardHistoryList::class],
            ['embedded.liquidity.getSecurityInfo', fn (Zenon $z) => $z->liquidity->getSecurityInfo(), [], SecurityInfo::class],
            ['embedded.liquidity.getTimeChallengesInfo', fn (Zenon $z) => $z->liquidity->getTimeChallengesInfo(), [], TimeChallengesList::class],
        ];
    }

    #[DataProvider('methods')]
    public function testMethod(string $rpcMethod, \Closure $call, array $params, string $class): void
    {
        $znn = $this->zenon([$this->rpcFixture($rpcMethod)]);

        $actual = $call($znn);

        $this->assertRpcCall($rpcMethod, $params);
        $this->assertInstanceOf($class, $actual);
        $this->assertSame($class::fromJson($this->fixture("rpc/$rpcMethod.json")['result'])->toJson(), $actual->toJson());
    }

    public function testPageSizeAboveMaxThrowsBeforeRequest(): void
    {
        $znn = $this->zenon([]);

        try {
            $znn->liquidity->getFrontierRewardByPage(Address::parse('z1qzdaaacqdpp0sukztstumfd2lcalpuv34a8u2t'), 0, 1025);
            $this->fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException) {
            $this->assertSame([], $this->history);
        }
    }

    public function testStakeEntriesPageSizeAboveMemoryPoolMaxThrowsBeforeRequest(): void
    {
        $znn = $this->zenon([]);

        try {
            $znn->liquidity->getLiquidityStakeEntriesByAddress(Address::parse('z1qzdaaacqdpp0sukztstumfd2lcalpuv34a8u2t'), 0, 51);
            $this->fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException) {
            $this->assertSame([], $this->history);
        }
    }
}
