<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Providers;

use DigitalSloth\ZnnPhp\Model\Embedded\SwapAssetEntry;
use DigitalSloth\ZnnPhp\Model\Embedded\SwapAssetList;
use DigitalSloth\ZnnPhp\Model\Embedded\SwapLegacyPillarList;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Zenon;
use PHPUnit\Framework\Attributes\DataProvider;

class SwapProviderTest extends ProviderTestCase
{
    public static function methods(): array
    {
        return [
            ['embedded.swap.getAssets', fn (Zenon $z) => $z->swap->getAssets(), [], SwapAssetList::class],
            ['embedded.swap.getLegacyPillars', fn (Zenon $z) => $z->swap->getLegacyPillars(), [], SwapLegacyPillarList::class],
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
            'getAssetsByKeyIdHash' => [fn (Zenon $z) => $z->swap->getAssetsByKeyIdHash(Hash::parse('00218c7ccd0935c0a5eee11c8e1f8d276b7d1d72b8cb67974fb206155a75a8c8'))],
        ];
    }

    #[DataProvider('nullableMethods')]
    public function testNullResult(\Closure $call): void
    {
        $znn = $this->zenon([$this->rpcResult(null)]);

        $this->assertNull($call($znn));
    }

    public function testGetAssetsByKeyIdHashBuildsEntryWithPassedHash(): void
    {
        $znn = $this->zenon([$this->rpcFixture('embedded.swap.getAssetsByKeyIdHash')]);
        $keyIdHash = Hash::parse('00218c7ccd0935c0a5eee11c8e1f8d276b7d1d72b8cb67974fb206155a75a8c8');

        $entry = $znn->swap->getAssetsByKeyIdHash($keyIdHash);

        $this->assertRpcCall('embedded.swap.getAssetsByKeyIdHash', ['00218c7ccd0935c0a5eee11c8e1f8d276b7d1d72b8cb67974fb206155a75a8c8']);
        $this->assertInstanceOf(SwapAssetEntry::class, $entry);
        $this->assertSame($keyIdHash, $entry->keyIdHash);
        $expected = $this->fixture('rpc/embedded.swap.getAssetsByKeyIdHash.json')['result'];
        $this->assertSame(SwapAssetEntry::fromJson($keyIdHash, $expected)->toJson(), $entry->toJson());
    }
}
