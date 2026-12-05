<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Providers;

use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlock;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use phpseclib3\Math\BigInteger;

class ProviderBaseTest extends ProviderTestCase
{
    private const HASH = '494e0840be62b9d7767e65d7bbc9f5ae5b9ece4d88c65905395eabec06691f0f';

    public function testJsonRpcErrorRaisesApiException(): void
    {
        $body = json_encode(['jsonrpc' => '2.0', 'id' => 0, 'error' => ['code' => -32000, 'message' => 'boom', 'data' => ['x' => 1]]]);
        $znn = $this->zenon([new Response(200, [], $body)]);

        try {
            $znn->ledger->getAccountBlockByHash(Hash::parse(self::HASH));
            $this->fail('expected ApiException');
        } catch (ApiException $e) {
            $this->assertSame('boom', $e->getMessage());
            $this->assertSame(-32000, $e->getCode());
            $this->assertSame('ledger.getAccountBlockByHash', $e->rpcMethod);
            $this->assertSame([self::HASH], $e->params);
            $this->assertSame(['x' => 1], $e->data);
        }
    }

    public function testNonArrayErrorRaisesApiException(): void
    {
        $znn = $this->zenon([new Response(200, [], '{"jsonrpc":"2.0","id":0,"error":"bad"}')]);

        try {
            $znn->ledger->getAccountBlockByHash(Hash::parse(self::HASH));
            $this->fail('expected ApiException');
        } catch (ApiException $e) {
            $this->assertSame('unknown JSON-RPC error', $e->getMessage());
            $this->assertSame(0, $e->getCode());
            $this->assertSame('bad', $e->data);
        }
    }

    public function testServerErrorRaisesHttpException(): void
    {
        $znn = $this->zenon([new Response(500, [], 'oops')]);

        try {
            $znn->ledger->getAccountBlockByHash(Hash::parse(self::HASH));
            $this->fail('expected HttpException');
        } catch (HttpException $e) {
            $this->assertSame(500, $e->getCode());
            $this->assertSame('oops', $e->data);
            $this->assertSame('ledger.getAccountBlockByHash', $e->rpcMethod);
        }
    }

    public function testUnexpectedSuccessStatusRaisesHttpException(): void
    {
        $znn = $this->zenon([new Response(202, [], '{}')]);

        try {
            $znn->ledger->getAccountBlockByHash(Hash::parse(self::HASH));
            $this->fail('expected HttpException');
        } catch (HttpException $e) {
            $this->assertSame(202, $e->getCode());
        }
    }

    public function testConnectionFailureRaisesHttpException(): void
    {
        $connect = new ConnectException('refused', new Request('POST', ''));
        $znn = $this->zenon([$connect]);

        try {
            $znn->ledger->getAccountBlockByHash(Hash::parse(self::HASH));
            $this->fail('expected HttpException');
        } catch (HttpException $e) {
            $this->assertSame(0, $e->getCode());
            $this->assertNull($e->data);
            $this->assertSame($connect, $e->getPrevious());
        }
    }

    public function testInvalidJsonRaisesHttpException(): void
    {
        $znn = $this->zenon([new Response(200, [], 'not json')]);

        $this->expectException(HttpException::class);
        $znn->ledger->getAccountBlockByHash(Hash::parse(self::HASH));
    }

    public function testBodyWithoutErrorOrResultRaisesHttpException(): void
    {
        $znn = $this->zenon([new Response(200, [], '{"jsonrpc":"2.0","id":0}')]);

        $this->expectException(HttpException::class);
        $znn->ledger->getAccountBlockByHash(Hash::parse(self::HASH));
    }

    public function testFailedCallDoesNotLeakIntoNextCall(): void
    {
        $znn = $this->zenon([new Response(500, [], 'oops'), $this->rpcFixture('ledger.getAccountBlockByHash')]);
        $hash = Hash::parse(self::HASH);

        try {
            $znn->ledger->getAccountBlockByHash($hash);
            $this->fail('expected HttpException');
        } catch (HttpException) {
        }

        $block = $znn->ledger->getAccountBlockByHash($hash);

        $this->assertInstanceOf(AccountBlock::class, $block);
        $this->assertSame(self::HASH, $block->hash->toString());
    }

    public function testBareBigIntegerResultKeepsPrecision(): void
    {
        $znn = $this->zenon([new Response(200, [], '{"jsonrpc":"2.0","id":0,"result":123456789012345678901234567890}')]);

        $cost = $znn->pillar->getQsrRegistrationCost();

        $this->assertInstanceOf(BigInteger::class, $cost);
        $this->assertSame('123456789012345678901234567890', $cost->toString());
    }

    public function testSuccessEmitsNoWarning(): void
    {
        set_error_handler(
            fn (int $no, string $msg) => throw new \ErrorException($msg, 0, $no),
            E_WARNING | E_NOTICE
        );

        try {
            $znn = $this->zenon([
                $this->rpcFixture('ledger.getAccountBlockByHash'),
                new Response(200, [], '{"jsonrpc":"2.0","id":0,"error":null}'),
            ]);
            $hash = Hash::parse(self::HASH);

            $this->assertInstanceOf(AccountBlock::class, $znn->ledger->getAccountBlockByHash($hash));
            $this->assertNull($znn->ledger->getAccountBlockByHash($hash));
        } finally {
            restore_error_handler();
        }
    }
}
