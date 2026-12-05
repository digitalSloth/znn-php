<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Providers;

use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlock;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockList;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Nom\AccountInfo;
use DigitalSloth\ZnnPhp\Model\Nom\DetailedMomentumList;
use DigitalSloth\ZnnPhp\Model\Nom\Momentum;
use DigitalSloth\ZnnPhp\Model\Nom\MomentumList;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Zenon;
use PHPUnit\Framework\Attributes\DataProvider;

class LedgerProviderTest extends ProviderTestCase
{
    private const A = 'z1qp930kvkrpreke27mqf9nvedpn0cfd5f6qmr8y';
    private const B = 'z1qzlaadsmar8pm0rdfwkctvxc8n2g5gaadxvmqj';
    private const BLOCK_HASH = '494e0840be62b9d7767e65d7bbc9f5ae5b9ece4d88c65905395eabec06691f0f';
    private const MOMENTUM_HASH = '0033c7fbc5f5c85971f3bdfb22a77abc64efc4c9c7cd83dd7414c6c0db375c84';

    public static function methods(): array
    {
        $a = fn () => Address::parse(self::A);

        return [
            ['ledger.getUnconfirmedBlocksByAddress', fn (Zenon $z) => $z->ledger->getUnconfirmedBlocksByAddress($a(), 0, 2), [self::A, 0, 2], AccountBlockList::class],
            ['ledger.getUnreceivedBlocksByAddress', fn (Zenon $z) => $z->ledger->getUnreceivedBlocksByAddress($a(), 0, 2), [self::A, 0, 2], AccountBlockList::class],
            ['ledger.getFrontierAccountBlock', fn (Zenon $z) => $z->ledger->getFrontierAccountBlock($a()), [self::A], AccountBlock::class],
            ['ledger.getAccountBlockByHash', fn (Zenon $z) => $z->ledger->getAccountBlockByHash(Hash::parse(self::BLOCK_HASH)), [self::BLOCK_HASH], AccountBlock::class],
            ['ledger.getAccountBlocksByHeight', fn (Zenon $z) => $z->ledger->getAccountBlocksByHeight($a(), 9000, 2), [self::A, 9000, 2], AccountBlockList::class],
            ['ledger.getAccountBlocksByPage', fn (Zenon $z) => $z->ledger->getAccountBlocksByPage($a(), 0, 2), [self::A, 0, 2], AccountBlockList::class],
            ['ledger.getAccountInfoByAddress', fn (Zenon $z) => $z->ledger->getAccountInfoByAddress(Address::parse(self::B)), [self::B], AccountInfo::class],
            ['ledger.getFrontierMomentum', fn (Zenon $z) => $z->ledger->getFrontierMomentum(), [], Momentum::class],
            ['ledger.getMomentumBeforeTime', fn (Zenon $z) => $z->ledger->getMomentumBeforeTime(1791459000), [1791459000], Momentum::class],
            ['ledger.getMomentumByHash', fn (Zenon $z) => $z->ledger->getMomentumByHash(Hash::parse(self::MOMENTUM_HASH)), [self::MOMENTUM_HASH], Momentum::class],
            ['ledger.getMomentumsByHeight', fn (Zenon $z) => $z->ledger->getMomentumsByHeight(14368827, 2), [14368827, 2], MomentumList::class],
            ['ledger.getMomentumsByPage', fn (Zenon $z) => $z->ledger->getMomentumsByPage(0, 2), [0, 2], MomentumList::class],
            ['ledger.getDetailedMomentumsByHeight', fn (Zenon $z) => $z->ledger->getDetailedMomentumsByHeight(14368827, 2), [14368827, 2], DetailedMomentumList::class],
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
        $a = fn () => Address::parse(self::A);

        return [
            'getFrontierAccountBlock' => [fn (Zenon $z) => $z->ledger->getFrontierAccountBlock($a())],
            'getAccountBlockByHash' => [fn (Zenon $z) => $z->ledger->getAccountBlockByHash(Hash::parse(self::BLOCK_HASH))],
            'getAccountInfoByAddress' => [fn (Zenon $z) => $z->ledger->getAccountInfoByAddress($a())],
            'getMomentumBeforeTime' => [fn (Zenon $z) => $z->ledger->getMomentumBeforeTime(1)],
            'getMomentumByHash' => [fn (Zenon $z) => $z->ledger->getMomentumByHash(Hash::parse(self::MOMENTUM_HASH))],
            'getDetailedMomentumsByHeight' => [fn (Zenon $z) => $z->ledger->getDetailedMomentumsByHeight(1, 1)],
        ];
    }

    #[DataProvider('nullableMethods')]
    public function testNullResult(\Closure $call): void
    {
        $znn = $this->zenon([$this->rpcResult(null)]);

        $this->assertNull($call($znn));
    }

    public static function invalidArguments(): array
    {
        $a = fn () => Address::parse(self::A);

        return [
            'unreceived page size' => [fn (Zenon $z) => $z->ledger->getUnreceivedBlocksByAddress($a(), 0, 51)],
            'unreceived page index' => [fn (Zenon $z) => $z->ledger->getUnreceivedBlocksByAddress($a(), -1)],
            'momentums height' => [fn (Zenon $z) => $z->ledger->getMomentumsByHeight(0)],
            'account blocks count' => [fn (Zenon $z) => $z->ledger->getAccountBlocksByHeight($a(), 1, 1025)],
            'account blocks page size' => [fn (Zenon $z) => $z->ledger->getAccountBlocksByPage($a(), 0, 1025)],
        ];
    }

    #[DataProvider('invalidArguments')]
    public function testInvalidArgumentsThrowBeforeRequest(\Closure $call): void
    {
        $znn = $this->zenon([]);

        try {
            $call($znn);
            $this->fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException) {
            $this->assertSame([], $this->history);
        }
    }

    public function testPublishRawTransactionReturnsTheBlock(): void
    {
        $znn = $this->zenon([$this->rpcResult(null)]);
        $block = AccountBlockTemplate::receive(Hash::parse(self::BLOCK_HASH));

        $this->assertSame($block, $znn->ledger->publishRawTransaction($block));
        $this->assertRpcCall('ledger.publishRawTransaction', [$block->toJson()]);
    }

    public function testPublishRawTransactionRejectionThrows(): void
    {
        $znn = $this->zenon([$this->rpcResult('rejected')]);

        try {
            $znn->ledger->publishRawTransaction(AccountBlockTemplate::receive(Hash::parse(self::BLOCK_HASH)));
            $this->fail('expected ApiException');
        } catch (ApiException $e) {
            $this->assertSame('rejected', $e->data);
            $this->assertSame('ledger.publishRawTransaction', $e->rpcMethod);
        }
    }
}
