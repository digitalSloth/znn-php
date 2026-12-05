<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Model\Primitives;

use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Test\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class HashTest extends TestCase
{
    public function testDigestOfEmptyInput(): void
    {
        $this->assertSame(
            'a7ffc6f8bf1ed76651c14756a061d662f580ff4de43b49fa82d80a4b80f8434a',
            Hash::digest('')->toString()
        );
    }

    public function testParseRoundTripsAndLowercases(): void
    {
        $hex = 'A7FFC6F8BF1ED76651C14756A061D662F580FF4DE43B49FA82D80A4B80F8434A';

        $this->assertSame(strtolower($hex), Hash::parse($hex)->toString());
    }

    public static function invalidHexProvider(): array
    {
        $valid = str_repeat('ab', 32);

        return [
            '0x prefix' => ['0x' . $valid],
            '63 chars' => [substr($valid, 1)],
            '65 chars' => [$valid . 'a'],
            'non hex' => [str_repeat('zz', 32)],
            'trailing newline' => [$valid . "\n"],
        ];
    }

    #[DataProvider('invalidHexProvider')]
    public function testParseThrows(string $hex): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Hash::parse($hex);
    }

    public function testEmptyIs32ZeroBytes(): void
    {
        $this->assertSame(str_repeat("\0", 32), Hash::empty()->core);
    }

    public function testConstructorThrowsForShortCore(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Hash(str_repeat("\0", 31));
    }
}
