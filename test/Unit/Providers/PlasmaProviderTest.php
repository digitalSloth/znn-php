<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Providers;

use DigitalSloth\ZnnPhp\Model\Embedded\FusionEntryList;
use DigitalSloth\ZnnPhp\Model\Embedded\GetRequiredPowParam;
use DigitalSloth\ZnnPhp\Model\Embedded\GetRequiredPowResponse;
use DigitalSloth\ZnnPhp\Model\Embedded\PlasmaInfo;
use DigitalSloth\ZnnPhp\Model\Nom\BlockType;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Zenon;
use PHPUnit\Framework\Attributes\DataProvider;

class PlasmaProviderTest extends ProviderTestCase
{
    private const A = 'z1qp930kvkrpreke27mqf9nvedpn0cfd5f6qmr8y';
    private const B = 'z1qzlaadsmar8pm0rdfwkctvxc8n2g5gaadxvmqj';
    private const P = 'z1qp972aed9levp34gwn32xw24j2evsmcmu6knx0';

    public static function methods(): array
    {
        $p = fn () => Address::parse(self::P);

        return [
            ['embedded.plasma.get', fn (Zenon $z) => $z->plasma->get($p()), [self::P], PlasmaInfo::class],
            ['embedded.plasma.getEntriesByAddress', fn (Zenon $z) => $z->plasma->getEntriesByAddress($p(), 0, 2), [self::P, 0, 2], FusionEntryList::class],
            [
                'embedded.plasma.getRequiredPoWForAccountBlock',
                fn (Zenon $z) => $z->plasma->getRequiredPoWForAccountBlock(
                    new GetRequiredPowParam(Address::parse(self::A), BlockType::UserSend, Address::parse(self::B))
                ),
                [['address' => self::A, 'blockType' => 2, 'toAddress' => self::B, 'data' => '']],
                GetRequiredPowResponse::class,
            ],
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

    public function testRequiredFusedPlasmaIsParsedWhenPresentAndNullWhenAbsent(): void
    {
        $quote = ['availablePlasma' => 0, 'basePlasma' => 21000, 'requiredDifficulty' => 31500000];
        $znn = $this->zenon([
            $this->rpcResult($quote + ['requiredFusedPlasma' => 42000]),
            $this->rpcResult($quote),
        ]);
        $param = new GetRequiredPowParam(Address::parse(self::A), BlockType::UserSend, Address::parse(self::B));

        $this->assertSame(42000, $znn->plasma->getRequiredPoWForAccountBlock($param)->requiredFusedPlasma);
        $this->assertNull($znn->plasma->getRequiredPoWForAccountBlock($param)->requiredFusedPlasma);
    }

    public function testPageSizeAboveMaxThrowsBeforeRequest(): void
    {
        $znn = $this->zenon([]);

        $this->expectException(\InvalidArgumentException::class);

        try {
            $znn->plasma->getEntriesByAddress(Address::parse(self::P), 0, 1025);
        } finally {
            $this->assertSame([], $this->history);
        }
    }
}
