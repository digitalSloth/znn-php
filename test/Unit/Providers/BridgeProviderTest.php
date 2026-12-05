<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Providers;

use DigitalSloth\ZnnPhp\Model\Embedded\BridgeInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\BridgeNetworkInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\BridgeNetworkInfoList;
use DigitalSloth\ZnnPhp\Model\Embedded\OrchestratorInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\SecurityInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\TimeChallengesList;
use DigitalSloth\ZnnPhp\Model\Embedded\UnwrapTokenRequest;
use DigitalSloth\ZnnPhp\Model\Embedded\UnwrapTokenRequestList;
use DigitalSloth\ZnnPhp\Model\Embedded\WrapTokenRequest;
use DigitalSloth\ZnnPhp\Model\Embedded\WrapTokenRequestList;
use DigitalSloth\ZnnPhp\Model\Embedded\ZtsFeesInfo;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Zenon;
use PHPUnit\Framework\Attributes\DataProvider;

class BridgeProviderTest extends ProviderTestCase
{
    public static function methods(): array
    {
        return [
            ['embedded.bridge.getBridgeInfo', fn (Zenon $z) => $z->bridge->getBridgeInfo(), [], BridgeInfo::class],
            ['embedded.bridge.getOrchestratorInfo', fn (Zenon $z) => $z->bridge->getOrchestratorInfo(), [], OrchestratorInfo::class],
            ['embedded.bridge.getNetworkInfo', fn (Zenon $z) => $z->bridge->getNetworkInfo(2, 1), [2, 1], BridgeNetworkInfo::class],
            ['embedded.bridge.getAllNetworks', fn (Zenon $z) => $z->bridge->getAllNetworks(0, 2), [0, 2], BridgeNetworkInfoList::class],
            ['embedded.bridge.getWrapTokenRequestById', fn (Zenon $z) => $z->bridge->getWrapTokenRequestById(Hash::parse('e3ed187a8f0594dbf73114b9ee5ce660f46ab4b99fac5edfdeef03d831b61ff2')), ['e3ed187a8f0594dbf73114b9ee5ce660f46ab4b99fac5edfdeef03d831b61ff2'], WrapTokenRequest::class],
            ['embedded.bridge.getAllWrapTokenRequests', fn (Zenon $z) => $z->bridge->getAllWrapTokenRequests(0, 2), [0, 2], WrapTokenRequestList::class],
            ['embedded.bridge.getAllUnsignedWrapTokenRequests', fn (Zenon $z) => $z->bridge->getAllUnsignedWrapTokenRequests(0, 2), [0, 2], WrapTokenRequestList::class],
            ['embedded.bridge.getAllWrapTokenRequestsByToAddress', fn (Zenon $z) => $z->bridge->getAllWrapTokenRequestsByToAddress('0xbe090c3788bc0383165cf92283df919308901c87', 0, 2), ['0xbe090c3788bc0383165cf92283df919308901c87', 0, 2], WrapTokenRequestList::class],
            ['embedded.bridge.getAllWrapTokenRequestsByToAddressNetworkClassAndChainId', fn (Zenon $z) => $z->bridge->getAllWrapTokenRequestsByToAddressNetworkClassAndChainId('0xbe090c3788bc0383165cf92283df919308901c87', 2, 1, 0, 2), ['0xbe090c3788bc0383165cf92283df919308901c87', 2, 1, 0, 2], WrapTokenRequestList::class],
            ['embedded.bridge.getUnwrapTokenRequestByHashAndLog', fn (Zenon $z) => $z->bridge->getUnwrapTokenRequestByHashAndLog(Hash::parse('00149ed5a387f0d8abdb21bd20e334d6d3b046fca08081925f8e34fa3c13534d'), 74), ['00149ed5a387f0d8abdb21bd20e334d6d3b046fca08081925f8e34fa3c13534d', 74], UnwrapTokenRequest::class],
            ['embedded.bridge.getAllUnwrapTokenRequests', fn (Zenon $z) => $z->bridge->getAllUnwrapTokenRequests(0, 2), [0, 2], UnwrapTokenRequestList::class],
            ['embedded.bridge.getAllUnwrapTokenRequestsByToAddress', fn (Zenon $z) => $z->bridge->getAllUnwrapTokenRequestsByToAddress('z1qp53j4f49te2ydtepjg9wkpxjp62k3qy4mgdwg', 0, 2), ['z1qp53j4f49te2ydtepjg9wkpxjp62k3qy4mgdwg', 0, 2], UnwrapTokenRequestList::class],
            ['embedded.bridge.getFeeTokenPair', fn (Zenon $z) => $z->bridge->getFeeTokenPair(TokenStandard::parse('zts1znnxxxxxxxxxxxxx9z4ulx')), ['zts1znnxxxxxxxxxxxxx9z4ulx'], ZtsFeesInfo::class],
            ['embedded.bridge.getSecurityInfo', fn (Zenon $z) => $z->bridge->getSecurityInfo(), [], SecurityInfo::class],
            ['embedded.bridge.getTimeChallengesInfo', fn (Zenon $z) => $z->bridge->getTimeChallengesInfo(), [], TimeChallengesList::class],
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
            $znn->bridge->getAllNetworks(0, 1025);
            $this->fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException) {
            $this->assertSame([], $this->history);
        }
    }
}
