<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Providers;

use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Test\TestCase;
use DigitalSloth\ZnnPhp\Zenon;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;

abstract class ProviderTestCase extends TestCase
{
    protected array $history = [];

    /**
     * @param list<\Psr\Http\Message\ResponseInterface|\Throwable> $responses
     */
    protected function zenon(array $responses, int $chainIdentifier = AccountBlockTemplate::DEFAULT_CHAIN_IDENTIFIER): Zenon
    {
        $this->history = [];
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($this->history));

        return new Zenon(chainIdentifier: $chainIdentifier, httpClient: new Client(['handler' => $stack]));
    }

    protected function rpcFixture(string $method): Response
    {
        return new Response(200, [], file_get_contents(__DIR__ . "/../../Fixtures/rpc/$method.json"));
    }

    protected function rpcResult(mixed $result): Response
    {
        return new Response(200, [], json_encode(['jsonrpc' => '2.0', 'id' => 0, 'result' => $result]));
    }

    protected function sentBody(int $index = 0): array
    {
        return json_decode((string) $this->history[$index]['request']->getBody(), true, 512, JSON_THROW_ON_ERROR);
    }

    protected function assertRpcCall(string $method, array $params, int $index = 0): void
    {
        $this->assertSame(['jsonrpc' => '2.0', 'id' => 0, 'method' => $method, 'params' => $params], $this->sentBody($index));
    }
}
