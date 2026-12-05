<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Providers;

use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Providers\ProviderBase;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;

class ProviderEdgeCasesTest extends ProviderTestCase
{
    private const ADDRESS = 'z1qp930kvkrpreke27mqf9nvedpn0cfd5f6qmr8y';

    public function testErrorNullWithResultIsSuccess(): void
    {
        $znn = $this->zenon([new Response(200, [], '{"jsonrpc":"2.0","id":0,"error":null,"result":"1000"}')]);

        $this->assertSame('1000', $znn->pillar->getQsrRegistrationCost()->toString());
    }

    public function testErrorObjectWithoutFieldsUsesDefaults(): void
    {
        $znn = $this->zenon([new Response(200, [], '{"jsonrpc":"2.0","id":0,"error":{}}')]);

        try {
            $znn->pillar->getQsrRegistrationCost();
            $this->fail('expected ApiException');
        } catch (ApiException $e) {
            $this->assertSame('unknown JSON-RPC error', $e->getMessage());
            $this->assertSame(0, $e->getCode());
            $this->assertNull($e->data);
            $this->assertSame('embedded.pillar.getQsrRegistrationCost', $e->rpcMethod);
            $this->assertSame([], $e->params);
        }
    }

    public function testNon200SuccessStatusWithValidResultBodyRaisesHttpException(): void
    {
        $znn = $this->zenon([new Response(202, [], '{"jsonrpc":"2.0","id":0,"result":"5"}')]);

        try {
            $znn->pillar->getQsrRegistrationCost();
            $this->fail('expected HttpException');
        } catch (HttpException $e) {
            $this->assertSame(202, $e->getCode());
        }
    }

    public function testNonObjectJsonBodyRaisesHttpException(): void
    {
        $znn = $this->zenon([new Response(200, [], '123')]);

        $this->expectException(HttpException::class);
        $znn->pillar->getQsrRegistrationCost();
    }

    public function testMalformedAmountRaisesInvalidArgument(): void
    {
        $znn = $this->zenon([$this->rpcResult('abc')]);

        $this->expectException(\InvalidArgumentException::class);
        $znn->pillar->getQsrRegistrationCost();
    }

    public function testRequestPostsToClientBaseUri(): void
    {
        $znn = $this->zenon([$this->rpcResult('5')]);
        $znn->pillar->getQsrRegistrationCost();

        $this->assertCount(1, $this->history);
        $this->assertSame('POST', $this->history[0]['request']->getMethod());
    }

    public static function pageLimits(): array
    {
        return [
            'memory pool' => ['getUnconfirmedBlocksByAddress', ProviderBase::MEMORY_POOL_PAGE_SIZE],
            'unreceived' => ['getUnreceivedBlocksByAddress', ProviderBase::MEMORY_POOL_PAGE_SIZE],
            'blocks by page' => ['getAccountBlocksByPage', ProviderBase::RPC_MAX_PAGE_SIZE],
            'momentums by page' => ['getMomentumsByPage', ProviderBase::RPC_MAX_PAGE_SIZE],
        ];
    }

    #[DataProvider('pageLimits')]
    public function testPageSizeOverLimitThrowsBeforeAnyRequest(string $method, int $limit): void
    {
        $znn = $this->zenon([]);
        $args = $method === 'getMomentumsByPage' ? [0, $limit + 1] : [Address::parse(self::ADDRESS), 0, $limit + 1];

        try {
            $znn->ledger->$method(...$args);
            $this->fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException $e) {
            $this->assertSame("invalid pageSize, must be $limit or less", $e->getMessage());
        }

        $this->assertCount(0, $this->history);
    }

    #[DataProvider('pageLimits')]
    public function testPageSizeAtLimitIsSent(string $method, int $limit): void
    {
        $znn = $this->zenon([$this->rpcResult(['count' => 0, 'list' => [], 'more' => false])]);
        $args = $method === 'getMomentumsByPage' ? [0, $limit] : [Address::parse(self::ADDRESS), 0, $limit];

        $znn->ledger->$method(...$args);

        $this->assertCount(1, $this->history);
    }
}
