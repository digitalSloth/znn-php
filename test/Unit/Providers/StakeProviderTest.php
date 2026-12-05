<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Providers;

use DigitalSloth\ZnnPhp\Model\Embedded\RewardHistoryList;
use DigitalSloth\ZnnPhp\Model\Embedded\StakeList;
use DigitalSloth\ZnnPhp\Model\Embedded\UncollectedReward;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Zenon;
use PHPUnit\Framework\Attributes\DataProvider;

class StakeProviderTest extends ProviderTestCase
{
    public static function methods(): array
    {
        return [
            ['embedded.stake.getEntriesByAddress', fn (Zenon $z) => $z->stake->getEntriesByAddress(Address::parse('z1qqf8urvszzlckksz4m4e2skklkrdxcdkzy807k'), 0, 2), ['z1qqf8urvszzlckksz4m4e2skklkrdxcdkzy807k', 0, 2], StakeList::class],
            ['embedded.stake.getUncollectedReward', fn (Zenon $z) => $z->stake->getUncollectedReward(Address::parse('z1qqf8urvszzlckksz4m4e2skklkrdxcdkzy807k')), ['z1qqf8urvszzlckksz4m4e2skklkrdxcdkzy807k'], UncollectedReward::class],
            ['embedded.stake.getFrontierRewardByPage', fn (Zenon $z) => $z->stake->getFrontierRewardByPage(Address::parse('z1qqf8urvszzlckksz4m4e2skklkrdxcdkzy807k'), 0, 2), ['z1qqf8urvszzlckksz4m4e2skklkrdxcdkzy807k', 0, 2], RewardHistoryList::class],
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
            $znn->stake->getEntriesByAddress(Address::parse('z1qqf8urvszzlckksz4m4e2skklkrdxcdkzy807k'), 0, 1025);
            $this->fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException) {
            $this->assertSame([], $this->history);
        }
    }
}
