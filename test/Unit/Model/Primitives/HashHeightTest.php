<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Model\Primitives;

use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\HashHeight;
use DigitalSloth\ZnnPhp\Test\TestCase;

class HashHeightTest extends TestCase
{
    public function testGetBytes(): void
    {
        $hashHeight = new HashHeight(Hash::digest('x'), 5);

        $this->assertSame(Hash::digest('x')->core . "\0\0\0\0\0\0\0\x05", $hashHeight->getBytes());
    }

    public function testJsonRoundTrip(): void
    {
        $json = ['hash' => Hash::digest('x')->toString(), 'height' => 42];

        $this->assertSame($json, HashHeight::fromJson($json)->toJson());
    }
}
