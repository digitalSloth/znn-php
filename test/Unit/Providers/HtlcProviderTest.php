<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Providers;

use DigitalSloth\ZnnPhp\Model\Embedded\HtlcInfo;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Zenon;
use PHPUnit\Framework\Attributes\DataProvider;

class HtlcProviderTest extends ProviderTestCase
{
    public static function methods(): array
    {
        return [
            ['embedded.htlc.getById', fn (Zenon $z) => $z->htlc->getById(Hash::parse('84367b2fffd92d6ef0d319c3d6c167de780bdeb9fe3526f5801ca065089fd092')), ['84367b2fffd92d6ef0d319c3d6c167de780bdeb9fe3526f5801ca065089fd092'], HtlcInfo::class],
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

    public function testGetProxyUnlockStatusReturnsBoolean(): void
    {
        $znn = $this->zenon([$this->rpcFixture('embedded.htlc.getProxyUnlockStatus')]);

        $status = $znn->htlc->getProxyUnlockStatus(Address::parse('z1qqf8urvszzlckksz4m4e2skklkrdxcdkzy807k'));

        $this->assertRpcCall('embedded.htlc.getProxyUnlockStatus', ['z1qqf8urvszzlckksz4m4e2skklkrdxcdkzy807k']);
        $this->assertSame($this->fixture('rpc/embedded.htlc.getProxyUnlockStatus.json')['result'], $status);
    }
}
