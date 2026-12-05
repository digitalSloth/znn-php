<?php

namespace DigitalSloth\ZnnPhp\Test\Unit;

use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use DigitalSloth\ZnnPhp\Test\Unit\Providers\ProviderTestCase;
use GuzzleHttp\Psr7\Response;

class RawRequestTest extends ProviderTestCase
{
    public function test_associative_decode_returns_arrays(): void
    {
        $zenon = $this->zenon([new Response(200, [], '{"jsonrpc":"2.0","id":0,"result":{"a":{},"b":[]}}')]);

        $this->assertSame(['a' => [], 'b' => []], $zenon->request('ledger.getFoo', [1]));
        $this->assertRpcCall('ledger.getFoo', [1]);
    }

    public function test_object_decode_keeps_an_empty_object_distinct_from_an_empty_array(): void
    {
        $zenon = $this->zenon([new Response(200, [], '{"jsonrpc":"2.0","id":0,"result":{"a":{},"b":[]}}')]);

        $result = $zenon->request('ledger.getFoo', [], associative: false);

        $this->assertInstanceOf(\stdClass::class, $result);
        $this->assertSame('{"a":{},"b":[]}', json_encode($result));
    }

    public function test_object_decode_returns_a_null_result_as_null(): void
    {
        $zenon = $this->zenon([new Response(200, [], '{"jsonrpc":"2.0","id":0,"result":null}')]);

        $this->assertNull($zenon->request('ledger.getFoo', [], associative: false));
    }

    public function test_object_decode_maps_a_node_error_to_an_api_exception(): void
    {
        $zenon = $this->zenon([new Response(200, [], '{"jsonrpc":"2.0","id":0,"error":{"code":-32601,"message":"method not found","data":{"x":1}}}')]);

        try {
            $zenon->request('nope.nope', ['p'], associative: false);
            $this->fail('expected ApiException');
        } catch (ApiException $e) {
            $this->assertSame('method not found', $e->getMessage());
            $this->assertSame(-32601, $e->getCode());
            $this->assertEquals((object) ['x' => 1], $e->data);
        }
    }

    public function test_associative_decode_maps_a_node_error_to_an_api_exception(): void
    {
        $zenon = $this->zenon([new Response(200, [], '{"jsonrpc":"2.0","id":0,"error":{"code":-1,"message":"boom"}}')]);

        $this->expectException(ApiException::class);
        $this->expectExceptionMessage('boom');

        $zenon->request('nope.nope');
    }

    public function test_object_decode_rejects_a_body_without_result_or_error(): void
    {
        $zenon = $this->zenon([new Response(200, [], '{"jsonrpc":"2.0","id":0}')]);

        $this->expectException(HttpException::class);

        $zenon->request('ledger.getFoo', [], associative: false);
    }
}
