<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Builders;

use DigitalSloth\ZnnPhp\Abi\Contracts\Plasma as PlasmaContract;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Providers\Plasma;
use GuzzleHttp\Client;
use phpseclib3\Math\BigInteger;

class PlasmaBuildersTest extends BuildersTestCase
{
    private function provider(): Plasma
    {
        return new Plasma(new Client());
    }

    private function hashHex(): string
    {
        return '00f0' . str_repeat('ab', 30);
    }

    public function testFuse(): void
    {
        $this->assertContractCall(
            $this->provider()->fuse(Address::parse(Address::PILLAR), new BigInteger('1000000000')),
            Address::PLASMA,
            TokenStandard::QSR,
            '1000000000',
            new PlasmaContract(),
            'Fuse',
            [Address::PILLAR],
        );
    }

    public function testCancel(): void
    {
        $this->assertContractCall(
            $this->provider()->cancel(Hash::parse($this->hashHex())),
            Address::PLASMA,
            TokenStandard::QSR,
            '0',
            new PlasmaContract(),
            'CancelFuse',
            [$this->hashHex()],
        );
    }

    public function testCancelEncodesHashBytesExactly(): void
    {
        $hash = Hash::parse($this->hashHex());
        $block = $this->provider()->cancel($hash);

        $this->assertSame(hex2bin((new PlasmaContract())->getMethodFingerprint('CancelFuse')) . $hash->core, $block->data);
    }
}
