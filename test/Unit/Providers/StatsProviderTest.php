<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Providers;

use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Model\Stats\ExtraData;
use DigitalSloth\ZnnPhp\Model\Stats\NetworkInfo;
use DigitalSloth\ZnnPhp\Model\Stats\OsInfo;
use DigitalSloth\ZnnPhp\Model\Stats\ProcessInfo;
use DigitalSloth\ZnnPhp\Model\Stats\SyncInfo;
use DigitalSloth\ZnnPhp\Zenon;
use PHPUnit\Framework\Attributes\DataProvider;

class StatsProviderTest extends ProviderTestCase
{
    public static function methods(): array
    {
        return [
            ['stats.osInfo', fn (Zenon $z) => $z->stats->osInfo(), [], OsInfo::class],
            ['stats.processInfo', fn (Zenon $z) => $z->stats->processInfo(), [], ProcessInfo::class],
            ['stats.networkInfo', fn (Zenon $z) => $z->stats->networkInfo(), [], NetworkInfo::class],
            ['stats.syncInfo', fn (Zenon $z) => $z->stats->syncInfo(), [], SyncInfo::class],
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

    public function testExtraDataDecodesJsonStringResult(): void
    {
        $znn = $this->zenon([$this->rpcFixture('stats.extraData')]);

        $extraData = $znn->stats->extraData();

        $this->assertRpcCall('stats.extraData', []);
        $this->assertInstanceOf(ExtraData::class, $extraData);
        $decoded = json_decode($this->fixture('rpc/stats.extraData.json')['result'], true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame(ExtraData::fromJson($decoded)->toJson(), $extraData->toJson());
    }

    public function testExtraDataWithInvalidJsonThrows(): void
    {
        $znn = $this->zenon([$this->rpcResult('not json')]);

        try {
            $znn->stats->extraData();
            $this->fail('expected ApiException');
        } catch (ApiException $e) {
            $this->assertSame('stats.extraData', $e->rpcMethod);
            $this->assertSame('not json', $e->data);
        }
    }

    public function testExtraDataWithNonStringResultThrows(): void
    {
        $znn = $this->zenon([$this->rpcResult(['affiliate' => 'x'])]);

        $this->expectException(ApiException::class);
        $znn->stats->extraData();
    }

    public function testExtraDataWithScalarJsonThrows(): void
    {
        $znn = $this->zenon([$this->rpcResult('5')]);

        $this->expectException(ApiException::class);
        $znn->stats->extraData();
    }
}
