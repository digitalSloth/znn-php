<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Builders;

use DigitalSloth\ZnnPhp\Abi\Contracts\Sentinel as SentinelContract;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Providers\Sentinel;
use GuzzleHttp\Client;
use phpseclib3\Math\BigInteger;

class SentinelBuildersTest extends BuildersTestCase
{
    private function provider(): Sentinel
    {
        return new Sentinel(new Client());
    }

    private function hashHex(): string
    {
        return '00f0' . str_repeat('ab', 30);
    }

    public function testRegister(): void
    {
        $this->assertContractCall(
            $this->provider()->register(),
            Address::SENTINEL,
            TokenStandard::ZNN,
            '500000000000',
            new SentinelContract(),
            'Register',
            [],
        );
    }

    public function testRevoke(): void
    {
        $this->assertContractCall(
            $this->provider()->revoke(),
            Address::SENTINEL,
            TokenStandard::ZNN,
            '0',
            new SentinelContract(),
            'Revoke',
            [],
        );
    }

    public function testCollectRewards(): void
    {
        $this->assertContractCall(
            $this->provider()->collectRewards(),
            Address::SENTINEL,
            TokenStandard::ZNN,
            '0',
            new SentinelContract(),
            'CollectReward',
            [],
        );
    }

    public function testDepositQsr(): void
    {
        $this->assertContractCall(
            $this->provider()->depositQsr(new BigInteger('250')),
            Address::SENTINEL,
            TokenStandard::QSR,
            '250',
            new SentinelContract(),
            'DepositQsr',
            [],
        );
    }

    public function testWithdrawQsr(): void
    {
        $this->assertContractCall(
            $this->provider()->withdrawQsr(),
            Address::SENTINEL,
            TokenStandard::ZNN,
            '0',
            new SentinelContract(),
            'WithdrawQsr',
            [],
        );
    }
}
