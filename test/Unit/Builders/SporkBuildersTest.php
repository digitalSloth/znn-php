<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Builders;

use DigitalSloth\ZnnPhp\Abi\Contracts\Spork as SporkContract;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Providers\Spork;
use GuzzleHttp\Client;
use phpseclib3\Math\BigInteger;

class SporkBuildersTest extends BuildersTestCase
{
    private function provider(): Spork
    {
        return new Spork(new Client());
    }

    private function hashHex(): string
    {
        return '00f0' . str_repeat('ab', 30);
    }

    public function testCreateSpork(): void
    {
        $this->assertContractCall(
            $this->provider()->createSpork('spork', 'a description'),
            Address::SPORK,
            TokenStandard::ZNN,
            '0',
            new SporkContract(),
            'CreateSpork',
            ['spork', 'a description'],
        );
    }

    public function testActivateSpork(): void
    {
        $this->assertContractCall(
            $this->provider()->activateSpork(Hash::parse($this->hashHex())),
            Address::SPORK,
            TokenStandard::ZNN,
            '0',
            new SporkContract(),
            'ActivateSpork',
            [$this->hashHex()],
        );
    }
}
