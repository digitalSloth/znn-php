<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Builders;

use DigitalSloth\ZnnPhp\Abi\Contracts\Swap as SwapContract;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Providers\Swap;
use GuzzleHttp\Client;
use phpseclib3\Math\BigInteger;

class SwapBuildersTest extends BuildersTestCase
{
    private function provider(): Swap
    {
        return new Swap(new Client());
    }

    private function hashHex(): string
    {
        return '00f0' . str_repeat('ab', 30);
    }

    public function testRetrieveAssets(): void
    {
        $this->assertContractCall(
            $this->provider()->retrieveAssets('pubkey', 'sig'),
            Address::SWAP,
            TokenStandard::ZNN,
            '0',
            new SwapContract(),
            'RetrieveAssets',
            ['pubkey', 'sig'],
        );
    }
}
