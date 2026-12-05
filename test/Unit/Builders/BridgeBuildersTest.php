<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Builders;

use DigitalSloth\ZnnPhp\Abi\Contracts\Bridge as BridgeContract;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Providers\Bridge;
use GuzzleHttp\Client;
use phpseclib3\Math\BigInteger;

class BridgeBuildersTest extends BuildersTestCase
{
    private function provider(): Bridge
    {
        return new Bridge(new Client());
    }

    private function hashHex(): string
    {
        return '00f0' . str_repeat('ab', 30);
    }

    public function testWrapToken(): void
    {
        $this->assertContractCall(
            $this->provider()->wrapToken(2, 1, '0xb2e96a63479c2edd2fd62b382c89d5ca79f572d3', new BigInteger('4026531840'), TokenStandard::parse(TokenStandard::QSR)),
            Address::BRIDGE,
            TokenStandard::QSR,
            '4026531840',
            new BridgeContract(),
            'WrapToken',
            ['2', '1', '0xb2e96a63479c2edd2fd62b382c89d5ca79f572d3'],
        );
    }

    public function testUpdateWrapRequest(): void
    {
        $this->assertContractCall(
            $this->provider()->updateWrapRequest(Hash::parse($this->hashHex()), 'sig'),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'UpdateWrapRequest',
            [$this->hashHex(), 'sig'],
        );
    }

    public function testHalt(): void
    {
        $this->assertContractCall(
            $this->provider()->halt('sig'),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'Halt',
            ['sig'],
        );
    }

    public function testChangeTssECDSAPubKey(): void
    {
        $this->assertContractCall(
            $this->provider()->changeTssECDSAPubKey('pub', 'oldsig', 'newsig'),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'ChangeTssECDSAPubKey',
            ['pub', 'oldsig', 'newsig'],
        );
    }

    public function testRedeem(): void
    {
        $this->assertContractCall(
            $this->provider()->redeem(Hash::parse($this->hashHex()), 3),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'Redeem',
            [$this->hashHex(), '3'],
        );
    }

    public function testUnwrapToken(): void
    {
        $this->assertContractCall(
            $this->provider()->unwrapToken(2, 1, Hash::parse($this->hashHex()), 3, Address::parse(Address::PILLAR), '0xb2e96a63479c2edd2fd62b382c89d5ca79f572d3', new BigInteger('4026531840'), 'sig'),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'UnwrapToken',
            ['2', '1', $this->hashHex(), '3', Address::PILLAR, '0xb2e96a63479c2edd2fd62b382c89d5ca79f572d3', '4026531840', 'sig'],
        );
    }

    public function testProposeAdministrator(): void
    {
        $this->assertContractCall(
            $this->provider()->proposeAdministrator(Address::parse(Address::PILLAR)),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'ProposeAdministrator',
            [Address::PILLAR],
        );
    }

    public function testSetNetwork(): void
    {
        $this->assertContractCall(
            $this->provider()->setNetwork(2, 1, 'Ethereum', '0xb2e96a63479c2edd2fd62b382c89d5ca79f572d3', '{}'),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'SetNetwork',
            ['2', '1', 'Ethereum', '0xb2e96a63479c2edd2fd62b382c89d5ca79f572d3', '{}'],
        );
    }

    public function testRemoveNetwork(): void
    {
        $this->assertContractCall(
            $this->provider()->removeNetwork(2, 1),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'RemoveNetwork',
            ['2', '1'],
        );
    }

    public function testSetTokenPair(): void
    {
        $this->assertContractCall(
            $this->provider()->setTokenPair(2, 1, TokenStandard::parse(TokenStandard::ZNN), '0xb2e96a63479c2edd2fd62b382c89d5ca79f572d3', true, false, true, new BigInteger('4026531840'), 100, 90, '{}'),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'SetTokenPair',
            ['2', '1', TokenStandard::ZNN, '0xb2e96a63479c2edd2fd62b382c89d5ca79f572d3', true, false, true, '4026531840', '100', '90', '{}'],
        );
    }

    public function testSetNetworkMetadata(): void
    {
        $this->assertContractCall(
            $this->provider()->setNetworkMetadata(2, 1, '{}'),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'SetNetworkMetadata',
            ['2', '1', '{}'],
        );
    }

    public function testRemoveTokenPair(): void
    {
        $this->assertContractCall(
            $this->provider()->removeTokenPair(2, 1, TokenStandard::parse(TokenStandard::ZNN), '0xb2e96a63479c2edd2fd62b382c89d5ca79f572d3'),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'RemoveTokenPair',
            ['2', '1', TokenStandard::ZNN, '0xb2e96a63479c2edd2fd62b382c89d5ca79f572d3'],
        );
    }

    public function testUnhalt(): void
    {
        $this->assertContractCall(
            $this->provider()->unhalt(),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'Unhalt',
            [],
        );
    }

    public function testEmergency(): void
    {
        $this->assertContractCall(
            $this->provider()->emergency(),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'Emergency',
            [],
        );
    }

    public function testChangeAdministrator(): void
    {
        $this->assertContractCall(
            $this->provider()->changeAdministrator(Address::parse(Address::PILLAR)),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'ChangeAdministrator',
            [Address::PILLAR],
        );
    }

    public function testSetAllowKeyGen(): void
    {
        $this->assertContractCall(
            $this->provider()->setAllowKeyGen(true),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'SetAllowKeyGen',
            [true],
        );
    }

    public function testSetBridgeMetadata(): void
    {
        $this->assertContractCall(
            $this->provider()->setBridgeMetadata('{}'),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'SetBridgeMetadata',
            ['{}'],
        );
    }

    public function testRevokeUnwrapRequest(): void
    {
        $this->assertContractCall(
            $this->provider()->revokeUnwrapRequest(Hash::parse($this->hashHex()), 3),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'RevokeUnwrapRequest',
            [$this->hashHex(), '3'],
        );
    }

    public function testNominateGuardians(): void
    {
        $this->assertContractCall(
            $this->provider()->nominateGuardians([Address::parse(Address::PILLAR), Address::parse(Address::PLASMA)]),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'NominateGuardians',
            [[Address::PILLAR, Address::PLASMA]],
        );
    }

    public function testSetOrchestratorInfo(): void
    {
        $this->assertContractCall(
            $this->provider()->setOrchestratorInfo(30, 2, 20, 10),
            Address::BRIDGE,
            TokenStandard::ZNN,
            '0',
            new BridgeContract(),
            'SetOrchestratorInfo',
            ['30', '2', '20', '10'],
        );
    }
}
