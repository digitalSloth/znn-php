<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Builders;

use DigitalSloth\ZnnPhp\Abi\Contracts\Liquidity as LiquidityContract;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Providers\Liquidity;
use GuzzleHttp\Client;
use phpseclib3\Math\BigInteger;

class LiquidityBuildersTest extends BuildersTestCase
{
    private function provider(): Liquidity
    {
        return new Liquidity(new Client());
    }

    private function hashHex(): string
    {
        return '00f0' . str_repeat('ab', 30);
    }

    public function testLiquidityStake(): void
    {
        $this->assertContractCall(
            $this->provider()->liquidityStake(2592000, new BigInteger('900'), TokenStandard::parse(TokenStandard::QSR)),
            Address::LIQUIDITY,
            TokenStandard::QSR,
            '900',
            new LiquidityContract(),
            'LiquidityStake',
            ['2592000'],
        );
    }

    public function testCancelLiquidityStake(): void
    {
        $this->assertContractCall(
            $this->provider()->cancelLiquidityStake(Hash::parse($this->hashHex())),
            Address::LIQUIDITY,
            TokenStandard::ZNN,
            '0',
            new LiquidityContract(),
            'CancelLiquidityStake',
            [$this->hashHex()],
        );
    }

    public function testUnlockLiquidityStakeEntries(): void
    {
        $this->assertContractCall(
            $this->provider()->unlockLiquidityStakeEntries(TokenStandard::parse(TokenStandard::QSR)),
            Address::LIQUIDITY,
            TokenStandard::QSR,
            '0',
            new LiquidityContract(),
            'UnlockLiquidityStakeEntries',
            [],
        );
    }

    public function testSetTokenTuple(): void
    {
        $this->assertContractCall(
            $this->provider()->setTokenTuple([TokenStandard::ZNN, TokenStandard::QSR], [6000, 4000], [4000, 6000], [new BigInteger('100000000'), new BigInteger('90000000000000000000')]),
            Address::LIQUIDITY,
            TokenStandard::ZNN,
            '0',
            new LiquidityContract(),
            'SetTokenTuple',
            [[TokenStandard::ZNN, TokenStandard::QSR], ['6000', '4000'], ['4000', '6000'], ['100000000', '90000000000000000000']],
        );
    }

    public function testNominateGuardians(): void
    {
        $this->assertContractCall(
            $this->provider()->nominateGuardians([Address::parse(Address::PILLAR), Address::parse(Address::PLASMA)]),
            Address::LIQUIDITY,
            TokenStandard::ZNN,
            '0',
            new LiquidityContract(),
            'NominateGuardians',
            [[Address::PILLAR, Address::PLASMA]],
        );
    }

    public function testProposeAdministrator(): void
    {
        $this->assertContractCall(
            $this->provider()->proposeAdministrator(Address::parse(Address::PILLAR)),
            Address::LIQUIDITY,
            TokenStandard::ZNN,
            '0',
            new LiquidityContract(),
            'ProposeAdministrator',
            [Address::PILLAR],
        );
    }

    public function testSetIsHalted(): void
    {
        $this->assertContractCall(
            $this->provider()->setIsHalted(true),
            Address::LIQUIDITY,
            TokenStandard::ZNN,
            '0',
            new LiquidityContract(),
            'SetIsHalted',
            [true],
        );
    }

    public function testSetAdditionalReward(): void
    {
        $this->assertContractCall(
            $this->provider()->setAdditionalReward(new BigInteger('100'), new BigInteger('90000000000000000000')),
            Address::LIQUIDITY,
            TokenStandard::ZNN,
            '0',
            new LiquidityContract(),
            'SetAdditionalReward',
            ['100', '90000000000000000000'],
        );
    }

    public function testChangeAdministrator(): void
    {
        $this->assertContractCall(
            $this->provider()->changeAdministrator(Address::parse(Address::PILLAR)),
            Address::LIQUIDITY,
            TokenStandard::ZNN,
            '0',
            new LiquidityContract(),
            'ChangeAdministrator',
            [Address::PILLAR],
        );
    }

    public function testCollectReward(): void
    {
        $this->assertContractCall(
            $this->provider()->collectReward(),
            Address::LIQUIDITY,
            TokenStandard::ZNN,
            '0',
            new LiquidityContract(),
            'CollectReward',
            [],
        );
    }

    public function testEmergency(): void
    {
        $this->assertContractCall(
            $this->provider()->emergency(),
            Address::LIQUIDITY,
            TokenStandard::ZNN,
            '0',
            new LiquidityContract(),
            'Emergency',
            [],
        );
    }
}
