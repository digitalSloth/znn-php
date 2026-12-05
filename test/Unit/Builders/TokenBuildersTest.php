<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Builders;

use DigitalSloth\ZnnPhp\Abi\Contracts\Token as TokenContract;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Providers\Token;
use GuzzleHttp\Client;
use phpseclib3\Math\BigInteger;

class TokenBuildersTest extends BuildersTestCase
{
    private function provider(): Token
    {
        return new Token(new Client());
    }

    private function hashHex(): string
    {
        return '00f0' . str_repeat('ab', 30);
    }

    public function testIssueToken(): void
    {
        $this->assertContractCall(
            $this->provider()->issueToken('Test Token', 'TST', 'zenon.network', new BigInteger('1000'), new BigInteger('2000'), 8, true, false, true),
            Address::TOKEN,
            TokenStandard::ZNN,
            '100000000',
            new TokenContract(),
            'IssueToken',
            ['Test Token', 'TST', 'zenon.network', '1000', '2000', '8', true, false, true],
        );
    }

    public function testIssueTokenMaxSupplyAbovePhpIntMax(): void
    {
        $this->assertContractCall(
            $this->provider()->issueToken('Test Token', 'TST', 'zenon.network', new BigInteger('1000'), new BigInteger('90000000000000000000'), 8, true, false, true),
            Address::TOKEN,
            TokenStandard::ZNN,
            '100000000',
            new TokenContract(),
            'IssueToken',
            ['Test Token', 'TST', 'zenon.network', '1000', '90000000000000000000', '8', true, false, true],
        );
    }

    public function testMint(): void
    {
        $this->assertContractCall(
            $this->provider()->mint(TokenStandard::parse(TokenStandard::QSR), new BigInteger('77'), Address::parse(Address::PILLAR)),
            Address::TOKEN,
            TokenStandard::ZNN,
            '0',
            new TokenContract(),
            'Mint',
            [TokenStandard::QSR, '77', Address::PILLAR],
        );
    }

    public function testMintAmountWithHighTopByte(): void
    {
        $this->assertContractCall(
            $this->provider()->mint(TokenStandard::parse(TokenStandard::QSR), new BigInteger('4026531840'), Address::parse(Address::PILLAR)),
            Address::TOKEN,
            TokenStandard::ZNN,
            '0',
            new TokenContract(),
            'Mint',
            [TokenStandard::QSR, '4026531840', Address::PILLAR],
        );
    }

    public function testBurnToken(): void
    {
        $this->assertContractCall(
            $this->provider()->burnToken(TokenStandard::parse(TokenStandard::QSR), new BigInteger('55')),
            Address::TOKEN,
            TokenStandard::QSR,
            '55',
            new TokenContract(),
            'Burn',
            [],
        );
    }

    public function testUpdateToken(): void
    {
        $this->assertContractCall(
            $this->provider()->updateToken(TokenStandard::parse(TokenStandard::QSR), Address::parse(Address::PILLAR), true, false),
            Address::TOKEN,
            TokenStandard::ZNN,
            '0',
            new TokenContract(),
            'UpdateToken',
            [TokenStandard::QSR, Address::PILLAR, true, false],
        );
    }
}
