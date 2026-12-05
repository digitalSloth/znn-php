<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Builders;

use DigitalSloth\ZnnPhp\Abi\Contracts\Pillar as PillarContract;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Providers\Pillar;
use GuzzleHttp\Client;
use phpseclib3\Math\BigInteger;

class PillarBuildersTest extends BuildersTestCase
{
    private function provider(): Pillar
    {
        return new Pillar(new Client());
    }

    private function hashHex(): string
    {
        return '00f0' . str_repeat('ab', 30);
    }

    public function testRegister(): void
    {
        $this->assertContractCall(
            $this->provider()->register('pillar-a', Address::parse(Address::PLASMA), Address::parse(Address::SWAP), 10, 90),
            Address::PILLAR,
            TokenStandard::ZNN,
            '1500000000000',
            new PillarContract(),
            'Register',
            ['pillar-a', Address::PLASMA, Address::SWAP, '10', '90'],
        );
    }

    public function testRegisterDefaultPercentages(): void
    {
        $this->assertContractCall(
            $this->provider()->register('pillar-a', Address::parse(Address::PLASMA), Address::parse(Address::SWAP)),
            Address::PILLAR,
            TokenStandard::ZNN,
            '1500000000000',
            new PillarContract(),
            'Register',
            ['pillar-a', Address::PLASMA, Address::SWAP, '0', '100'],
        );
    }

    public function testRegisterAmountConstant(): void
    {
        $this->assertSame('1500000000000', Pillar::REGISTER_ZNN_AMOUNT);
    }

    public function testRegisterLegacy(): void
    {
        $this->assertContractCall(
            $this->provider()->registerLegacy('pillar-a', Address::parse(Address::PLASMA), Address::parse(Address::SWAP), 'pubkey', 'sig', 5, 95),
            Address::PILLAR,
            TokenStandard::ZNN,
            '1500000000000',
            new PillarContract(),
            'RegisterLegacy',
            ['pillar-a', Address::PLASMA, Address::SWAP, '5', '95', 'pubkey', 'sig'],
        );
    }

    public function testUpdatePillar(): void
    {
        $this->assertContractCall(
            $this->provider()->updatePillar('pillar-a', Address::parse(Address::PLASMA), Address::parse(Address::SWAP), 1, 2),
            Address::PILLAR,
            TokenStandard::ZNN,
            '0',
            new PillarContract(),
            'UpdatePillar',
            ['pillar-a', Address::PLASMA, Address::SWAP, '1', '2'],
        );
    }

    public function testRevoke(): void
    {
        $this->assertContractCall(
            $this->provider()->revoke('pillar-a'),
            Address::PILLAR,
            TokenStandard::ZNN,
            '0',
            new PillarContract(),
            'Revoke',
            ['pillar-a'],
        );
    }

    public function testDelegate(): void
    {
        $this->assertContractCall(
            $this->provider()->delegate('pillar-a'),
            Address::PILLAR,
            TokenStandard::ZNN,
            '0',
            new PillarContract(),
            'Delegate',
            ['pillar-a'],
        );
    }

    public function testUndelegate(): void
    {
        $this->assertContractCall(
            $this->provider()->undelegate(),
            Address::PILLAR,
            TokenStandard::ZNN,
            '0',
            new PillarContract(),
            'Undelegate',
            [],
        );
    }

    public function testCollectRewards(): void
    {
        $this->assertContractCall(
            $this->provider()->collectRewards(),
            Address::PILLAR,
            TokenStandard::ZNN,
            '0',
            new PillarContract(),
            'CollectReward',
            [],
        );
    }

    public function testDepositQsr(): void
    {
        $this->assertContractCall(
            $this->provider()->depositQsr(new BigInteger('250')),
            Address::PILLAR,
            TokenStandard::QSR,
            '250',
            new PillarContract(),
            'DepositQsr',
            [],
        );
    }

    public function testWithdrawQsr(): void
    {
        $this->assertContractCall(
            $this->provider()->withdrawQsr(),
            Address::PILLAR,
            TokenStandard::ZNN,
            '0',
            new PillarContract(),
            'WithdrawQsr',
            [],
        );
    }
}
