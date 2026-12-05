<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Providers;

use DigitalSloth\ZnnPhp\Model\Embedded\SporkList;
use DigitalSloth\ZnnPhp\Zenon;
use PHPUnit\Framework\Attributes\DataProvider;

class SporkProviderTest extends ProviderTestCase
{
    public static function methods(): array
    {
        return [
            ['embedded.spork.getAll', fn (Zenon $z) => $z->spork->getAll(0, 2), [0, 2], SporkList::class],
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

        $this->expectException(\InvalidArgumentException::class);

        try {
            $znn->spork->getAll(0, 1025);
        } finally {
            $this->assertSame([], $this->history);
        }
    }
}
