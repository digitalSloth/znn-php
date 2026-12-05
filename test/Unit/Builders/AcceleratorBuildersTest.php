<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Builders;

use DigitalSloth\ZnnPhp\Abi\Contracts\Accelerator as AcceleratorContract;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Providers\Accelerator;
use GuzzleHttp\Client;
use phpseclib3\Math\BigInteger;

class AcceleratorBuildersTest extends BuildersTestCase
{
    private function provider(): Accelerator
    {
        return new Accelerator(new Client());
    }

    private function hashHex(): string
    {
        return '00f0' . str_repeat('ab', 30);
    }

    public function testCreateProject(): void
    {
        $this->assertContractCall(
            $this->provider()->createProject('proj', 'a description', 'https://example.org', new BigInteger('1000'), new BigInteger('2000')),
            Address::ACCELERATOR,
            TokenStandard::ZNN,
            '100000000',
            new AcceleratorContract(),
            'CreateProject',
            ['proj', 'a description', 'https://example.org', '1000', '2000'],
        );
    }

    public function testCreateProjectFeeConstant(): void
    {
        $this->assertSame('100000000', Accelerator::PROJECT_CREATION_FEE);
    }

    public function testCreateProjectLongDescription(): void
    {
        $description = str_repeat('a', 240);

        $this->assertContractCall(
            $this->provider()->createProject('proj', $description, 'https://example.org', new BigInteger('1000'), new BigInteger('2000')),
            Address::ACCELERATOR,
            TokenStandard::ZNN,
            '100000000',
            new AcceleratorContract(),
            'CreateProject',
            ['proj', $description, 'https://example.org', '1000', '2000'],
        );
    }

    public function testAddPhase(): void
    {
        $this->assertContractCall(
            $this->provider()->addPhase(Hash::parse($this->hashHex()), 'proj', 'a description', 'https://example.org', new BigInteger('1000'), new BigInteger('2000')),
            Address::ACCELERATOR,
            TokenStandard::ZNN,
            '0',
            new AcceleratorContract(),
            'AddPhase',
            [$this->hashHex(), 'proj', 'a description', 'https://example.org', '1000', '2000'],
        );
    }

    public function testUpdatePhase(): void
    {
        $this->assertContractCall(
            $this->provider()->updatePhase(Hash::parse($this->hashHex()), 'proj', 'a description', 'https://example.org', new BigInteger('1000'), new BigInteger('2000')),
            Address::ACCELERATOR,
            TokenStandard::ZNN,
            '0',
            new AcceleratorContract(),
            'UpdatePhase',
            [$this->hashHex(), 'proj', 'a description', 'https://example.org', '1000', '2000'],
        );
    }

    public function testDonate(): void
    {
        $this->assertContractCall(
            $this->provider()->donate(new BigInteger('300'), TokenStandard::parse(TokenStandard::QSR)),
            Address::ACCELERATOR,
            TokenStandard::QSR,
            '300',
            new AcceleratorContract(),
            'Donate',
            [],
        );
    }

    public function testVoteByName(): void
    {
        $this->assertContractCall(
            $this->provider()->voteByName(Hash::parse($this->hashHex()), 'pillar-a', 1),
            Address::ACCELERATOR,
            TokenStandard::ZNN,
            '0',
            new AcceleratorContract(),
            'VoteByName',
            [$this->hashHex(), 'pillar-a', '1'],
        );
    }

    public function testVoteByProdAddress(): void
    {
        $this->assertContractCall(
            $this->provider()->voteByProdAddress(Hash::parse($this->hashHex()), 2),
            Address::ACCELERATOR,
            TokenStandard::ZNN,
            '0',
            new AcceleratorContract(),
            'VoteByProdAddress',
            [$this->hashHex(), '2'],
        );
    }
}
