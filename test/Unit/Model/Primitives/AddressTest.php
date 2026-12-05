<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Model\Primitives;

use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Test\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class AddressTest extends TestCase
{
    public static function constantProvider(): array
    {
        $constants = (new \ReflectionClass(Address::class))->getConstants();
        $cases = [];

        foreach ($constants as $name => $value) {
            if (is_string($value) && str_starts_with($value, 'z1')) {
                $cases[$name] = [$value];
            }
        }

        return $cases;
    }

    #[DataProvider('constantProvider')]
    public function testConstantRoundTrips(string $address): void
    {
        $parsed = Address::parse($address);

        $this->assertSame(20, strlen($parsed->core));
        $this->assertSame($address, $parsed->toString());
        $this->assertSame($address, (string) $parsed);
    }

    public function testFromPublicKey(): void
    {
        $address = Address::fromPublicKey(hex2bin('881967d6529347a07f73ee2c5f0596b1b4bce44b828ac0a1fd77a0c3f1903559'));

        $this->assertSame('z1qq9n7fpaqd8lpcljandzmx4xtku9w4ftwyg0mq', $address->toString());
    }

    public function testParseThrowsForChangedChecksum(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Address::parse('z1qq9n7fpaqd8lpcljandzmx4xtku9w4ftwyg0mp');
    }

    public function testParseThrowsForOtherPrefix(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Address::parse(TokenStandard::ZNN);
    }

    public function testConstructorThrowsForShortCore(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Address(str_repeat("\0", 19));
    }

    public function testEquals(): void
    {
        $this->assertTrue(Address::parse(Address::PILLAR)->equals(Address::parse(Address::PILLAR)));
        $this->assertFalse(Address::parse(Address::PILLAR)->equals(Address::parse(Address::PLASMA)));
    }
}
