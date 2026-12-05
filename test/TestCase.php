<?php

namespace DigitalSloth\ZnnPhp\Test;

use PHPUnit\Framework\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    /**
     * setUp
     */
    public function setUp(): void
    {
    }

    protected function fixture(string $relativePath): array
    {
        return json_decode(
            file_get_contents(__DIR__ . '/Fixtures/' . $relativePath),
            true,
            512,
            JSON_BIGINT_AS_STRING | JSON_THROW_ON_ERROR
        );
    }

    protected function assertJsonRoundTrip(array $expected, array $actual): void
    {
        $this->assertSame(self::sortKeys($expected), self::sortKeys($actual));
    }

    private static function sortKeys(array $value): array
    {
        if (! array_is_list($value)) {
            ksort($value);
        }

        return array_map(fn (mixed $item) => is_array($item) ? self::sortKeys($item) : $item, $value);
    }

    /**
     * tearDown
     */
    public function tearDown(): void {}
}
