<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Builders;

use DigitalSloth\ZnnPhp\Abi\Contracts\Stake as StakeContract;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Providers\Stake;
use GuzzleHttp\Client;
use phpseclib3\Math\BigInteger;

class StakeBuildersTest extends BuildersTestCase
{
    private function provider(): Stake
    {
        return new Stake(new Client());
    }

    private function hashHex(): string
    {
        return '00f0' . str_repeat('ab', 30);
    }

    public function testStake(): void
    {
        $this->assertContractCall(
            $this->provider()->stake(2592000, new BigInteger('5000000000')),
            Address::STAKE,
            TokenStandard::ZNN,
            '5000000000',
            new StakeContract(),
            'Stake',
            ['2592000'],
        );
    }

    public function testCancel(): void
    {
        $this->assertContractCall(
            $this->provider()->cancel(Hash::parse($this->hashHex())),
            Address::STAKE,
            TokenStandard::ZNN,
            '0',
            new StakeContract(),
            'Cancel',
            [$this->hashHex()],
        );
    }

    public function testCollectReward(): void
    {
        $this->assertContractCall(
            $this->provider()->collectReward(),
            Address::STAKE,
            TokenStandard::ZNN,
            '0',
            new StakeContract(),
            'CollectReward',
            [],
        );
    }
}
