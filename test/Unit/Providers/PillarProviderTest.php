<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Providers;

use DigitalSloth\ZnnPhp\Model\Embedded\DelegationInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\PillarEpochHistoryList;
use DigitalSloth\ZnnPhp\Model\Embedded\PillarInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\PillarInfoList;
use DigitalSloth\ZnnPhp\Model\Embedded\RewardHistoryList;
use DigitalSloth\ZnnPhp\Model\Embedded\UncollectedReward;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Zenon;
use PHPUnit\Framework\Attributes\DataProvider;
use phpseclib3\Math\BigInteger;

class PillarProviderTest extends ProviderTestCase
{
    public static function methods(): array
    {
        return [
            ['embedded.pillar.getAll', fn (Zenon $z) => $z->pillar->getAll(0, 2), [0, 2], PillarInfoList::class],
            ['embedded.pillar.getByName', fn (Zenon $z) => $z->pillar->getByName('DeeZNNutz.com'), ['DeeZNNutz.com'], PillarInfo::class],
            ['embedded.pillar.getDelegatedPillar', fn (Zenon $z) => $z->pillar->getDelegatedPillar(Address::parse('z1qqf8urvszzlckksz4m4e2skklkrdxcdkzy807k')), ['z1qqf8urvszzlckksz4m4e2skklkrdxcdkzy807k'], DelegationInfo::class],
            ['embedded.pillar.getPillarEpochHistory', fn (Zenon $z) => $z->pillar->getPillarEpochHistory('DeeZNNutz.com', 0, 2), ['DeeZNNutz.com', 0, 2], PillarEpochHistoryList::class],
            ['embedded.pillar.getPillarsHistoryByEpoch', fn (Zenon $z) => $z->pillar->getPillarsHistoryByEpoch(1776, 0, 2), [1776, 0, 2], PillarEpochHistoryList::class],
            ['embedded.pillar.getUncollectedReward', fn (Zenon $z) => $z->pillar->getUncollectedReward(Address::parse('z1qrztagl9rukq3ltdflnvg4zrvpfp84mydfejk9')), ['z1qrztagl9rukq3ltdflnvg4zrvpfp84mydfejk9'], UncollectedReward::class],
            ['embedded.pillar.getFrontierRewardByPage', fn (Zenon $z) => $z->pillar->getFrontierRewardByPage(Address::parse('z1qrztagl9rukq3ltdflnvg4zrvpfp84mydfejk9'), 0, 2), ['z1qrztagl9rukq3ltdflnvg4zrvpfp84mydfejk9', 0, 2], RewardHistoryList::class],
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
            'getByName' => [fn (Zenon $z) => $z->pillar->getByName('x')],
            'getDelegatedPillar' => [fn (Zenon $z) => $z->pillar->getDelegatedPillar(Address::parse('z1qqf8urvszzlckksz4m4e2skklkrdxcdkzy807k'))],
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
            $znn->pillar->getAll(0, 1025);
            $this->fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException) {
            $this->assertSame([], $this->history);
        }
    }

    public function testGetQsrRegistrationCostReturnsBigInteger(): void
    {
        $znn = $this->zenon([$this->rpcFixture('embedded.pillar.getQsrRegistrationCost')]);

        $cost = $znn->pillar->getQsrRegistrationCost();

        $this->assertRpcCall('embedded.pillar.getQsrRegistrationCost', []);
        $this->assertInstanceOf(BigInteger::class, $cost);
        $this->assertSame($this->fixture('rpc/embedded.pillar.getQsrRegistrationCost.json')['result'], $cost->toString());
    }

    public function testGetDepositedQsrReturnsBigInteger(): void
    {
        $znn = $this->zenon([$this->rpcFixture('embedded.pillar.getDepositedQsr')]);

        $deposited = $znn->pillar->getDepositedQsr(Address::parse('z1qrztagl9rukq3ltdflnvg4zrvpfp84mydfejk9'));

        $this->assertRpcCall('embedded.pillar.getDepositedQsr', ['z1qrztagl9rukq3ltdflnvg4zrvpfp84mydfejk9']);
        $this->assertInstanceOf(BigInteger::class, $deposited);
        $this->assertSame($this->fixture('rpc/embedded.pillar.getDepositedQsr.json')['result'], $deposited->toString());
    }

    public function testCheckNameAvailabilityReturnsBoolean(): void
    {
        $znn = $this->zenon([$this->rpcFixture('embedded.pillar.checkNameAvailability')]);

        $available = $znn->pillar->checkNameAvailability('DeeZNNutz.com');

        $this->assertRpcCall('embedded.pillar.checkNameAvailability', ['DeeZNNutz.com']);
        $this->assertSame($this->fixture('rpc/embedded.pillar.checkNameAvailability.json')['result'], $available);
    }

    public function testGetByOwnerReturnsPillarInfoList(): void
    {
        $znn = $this->zenon([$this->rpcFixture('embedded.pillar.getByOwner')]);

        $pillars = $znn->pillar->getByOwner(Address::parse('z1qrztagl9rukq3ltdflnvg4zrvpfp84mydfejk9'));

        $this->assertRpcCall('embedded.pillar.getByOwner', ['z1qrztagl9rukq3ltdflnvg4zrvpfp84mydfejk9']);
        $expected = $this->fixture('rpc/embedded.pillar.getByOwner.json')['result'];
        $this->assertCount(count($expected), $pillars);

        foreach ($pillars as $index => $pillar) {
            $this->assertInstanceOf(PillarInfo::class, $pillar);
            $this->assertSame(PillarInfo::fromJson($expected[$index])->toJson(), $pillar->toJson());
        }
    }

    public function testMalformedAmountThrows(): void
    {
        $znn = $this->zenon([$this->rpcResult('abc')]);

        $this->expectException(\InvalidArgumentException::class);
        $znn->pillar->getQsrRegistrationCost();
    }
}
