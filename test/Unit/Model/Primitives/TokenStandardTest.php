<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Model\Primitives;

use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Test\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class TokenStandardTest extends TestCase
{
    public static function constantProvider(): array
    {
        return [
            'ZNN' => [TokenStandard::ZNN],
            'QSR' => [TokenStandard::QSR],
            'EMPTY' => [TokenStandard::EMPTY],
        ];
    }

    #[DataProvider('constantProvider')]
    public function testConstantRoundTrips(string $zts): void
    {
        $parsed = TokenStandard::parse($zts);

        $this->assertSame(10, strlen($parsed->core));
        $this->assertSame($zts, $parsed->toString());
    }

    public function testParseThrowsForAddress(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        TokenStandard::parse(Address::EMPTY);
    }

    public function testFromCoreRoundTrips(): void
    {
        $core = random_bytes(10);

        $this->assertSame($core, TokenStandard::parse(TokenStandard::fromCore($core)->toString())->core);
    }

    public function testFromCoreThrowsForShortCore(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        TokenStandard::fromCore(str_repeat("\0", 9));
    }
}
