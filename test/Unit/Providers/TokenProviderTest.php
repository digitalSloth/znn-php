<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Providers;

use DigitalSloth\ZnnPhp\Model\Nom\Token;
use DigitalSloth\ZnnPhp\Model\Nom\TokenList;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Zenon;
use PHPUnit\Framework\Attributes\DataProvider;

class TokenProviderTest extends ProviderTestCase
{
    public static function methods(): array
    {
        return [
            ['embedded.token.getAll', fn (Zenon $z) => $z->token->getAll(0, 2), [0, 2], TokenList::class],
            ['embedded.token.getByOwner', fn (Zenon $z) => $z->token->getByOwner(Address::parse('z1qqd7hqaeq3c9ule8hkf4gmza862ek7dkcuglan'), 0, 2), ['z1qqd7hqaeq3c9ule8hkf4gmza862ek7dkcuglan', 0, 2], TokenList::class],
            ['embedded.token.getByZts', fn (Zenon $z) => $z->token->getByZts(TokenStandard::parse('zts1p3k9353n3zt6kz4250ffmd')), ['zts1p3k9353n3zt6kz4250ffmd'], Token::class],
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
            'getByZts' => [fn (Zenon $z) => $z->token->getByZts(TokenStandard::parse('zts1p3k9353n3zt6kz4250ffmd'))],
        ];
    }

    #[DataProvider('nullableMethods')]
    public function testNullResult(\Closure $call): void
    {
        $znn = $this->zenon([$this->rpcResult(null)]);

        $this->assertNull($call($znn));
    }

    public function testPageSizeAboveMaxThrowsBeforeRequest(): void
    {
        $znn = $this->zenon([]);

        try {
            $znn->token->getAll(0, 1025);
            $this->fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException) {
            $this->assertSame([], $this->history);
        }
    }
}
