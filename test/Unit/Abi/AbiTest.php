<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Abi;

use DigitalSloth\ZnnPhp\Abi\Contracts\Htlc;
use DigitalSloth\ZnnPhp\Abi\Contracts\Pillar;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Test\TestCase;

class AbiTest extends TestCase
{
    public function testEncodesZeroInputMethodAsFingerprint(): void
    {
        $abi = new Pillar();
        $encoded = $abi->encode('CollectReward', []);

        $this->assertSame(4, strlen($encoded));
        $this->assertSame(hex2bin($abi->getMethodFingerprint('CollectReward')), $encoded);
    }

    public function testEncodeReturnsNullForMethodWithInputs(): void
    {
        $this->assertNull((new Pillar())->encode('Delegate', []));
    }

    public function testEncodeReturnsNullForUnknownMethod(): void
    {
        $this->assertNull((new Pillar())->encode('NoSuchMethod', []));
    }

    public function testDecodeInt64BeforeOtherWords(): void
    {
        $abi = new Htlc();
        $encoded = $abi->encode('Create', [Address::PILLAR, 1700000000, 0, 32, '00ff80' . str_repeat('ab', 29)]);

        $this->assertSame(
            [Address::PILLAR, '1700000000', '0', '32', '0x00ff80' . str_repeat('ab', 29)],
            $abi->decode('Create', $encoded)
        );
    }
}
