<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Providers;

use DigitalSloth\ZnnPhp\Model\Embedded\RewardHistoryList;
use DigitalSloth\ZnnPhp\Model\Embedded\SentinelInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\SentinelInfoList;
use DigitalSloth\ZnnPhp\Model\Embedded\UncollectedReward;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Zenon;
use PHPUnit\Framework\Attributes\DataProvider;
use phpseclib3\Math\BigInteger;

class SentinelProviderTest extends ProviderTestCase
{
    public static function methods(): array
    {
        return [
            ['embedded.sentinel.getAllActive', fn (Zenon $z) => $z->sentinel->getAllActive(0, 2), [0, 2], SentinelInfoList::class],
            ['embedded.sentinel.getByOwner', fn (Zenon $z) => $z->sentinel->getByOwner(Address::parse('z1qp78nml2gtc9zxmgfv7pjegm4s6fjnhm2thnuv')), ['z1qp78nml2gtc9zxmgfv7pjegm4s6fjnhm2thnuv'], SentinelInfo::class],
            ['embedded.sentinel.getUncollectedReward', fn (Zenon $z) => $z->sentinel->getUncollectedReward(Address::parse('z1qp78nml2gtc9zxmgfv7pjegm4s6fjnhm2thnuv')), ['z1qp78nml2gtc9zxmgfv7pjegm4s6fjnhm2thnuv'], UncollectedReward::class],
            ['embedded.sentinel.getFrontierRewardByPage', fn (Zenon $z) => $z->sentinel->getFrontierRewardByPage(Address::parse('z1qp78nml2gtc9zxmgfv7pjegm4s6fjnhm2thnuv'), 0, 2), ['z1qp78nml2gtc9zxmgfv7pjegm4s6fjnhm2thnuv', 0, 2], RewardHistoryList::class],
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

    public static function nullableMethods(): array
    {
        return [
            'getByOwner' => [fn (Zenon $z) => $z->sentinel->getByOwner(Address::parse('z1qp78nml2gtc9zxmgfv7pjegm4s6fjnhm2thnuv'))],
        ];
    }

    #[DataProvider('nullableMethods')]
    public function testNullResult(\Closure $call): void
    {
        $znn = $this->zenon([$this->rpcResult(null)]);

        $this->assertNull($call($znn));
    }

    public function testPageSizeAboveMaxThrowsBeforeRequest(): void
    {
        $znn = $this->zenon([]);

        try {
            $znn->sentinel->getAllActive(0, 1025);
            $this->fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException) {
            $this->assertSame([], $this->history);
        }
    }

    public function testGetDepositedQsrReturnsBigInteger(): void
    {
        $znn = $this->zenon([$this->rpcFixture('embedded.sentinel.getDepositedQsr')]);

        $deposited = $znn->sentinel->getDepositedQsr(Address::parse('z1qp78nml2gtc9zxmgfv7pjegm4s6fjnhm2thnuv'));

        $this->assertRpcCall('embedded.sentinel.getDepositedQsr', ['z1qp78nml2gtc9zxmgfv7pjegm4s6fjnhm2thnuv']);
        $this->assertInstanceOf(BigInteger::class, $deposited);
        $this->assertSame($this->fixture('rpc/embedded.sentinel.getDepositedQsr.json')['result'], $deposited->toString());
    }
}
