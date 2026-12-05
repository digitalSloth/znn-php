<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Builders;

use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Providers\Bridge;
use DigitalSloth\ZnnPhp\Providers\Htlc;
use DigitalSloth\ZnnPhp\Providers\Liquidity;
use DigitalSloth\ZnnPhp\Providers\Token;
use DigitalSloth\ZnnPhp\Test\TestCase;
use GuzzleHttp\Client;
use phpseclib3\Math\BigInteger;

class TsVectorBuilderTest extends TestCase
{
    private const HASH_PREFIX = '00f0';

    private function vectors(): array
    {
        return $this->fixture('builders/ts-encoded.json');
    }

    private function bytes(): string
    {
        return hex2bin('00ff80' . str_repeat('ab', 29));
    }

    private function hashHex(): string
    {
        return self::HASH_PREFIX . str_repeat('ab', 30);
    }

    public function testHtlcCreate(): void
    {
        $block = (new Htlc(new Client()))->create(
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger('100000000'),
            Address::parse(Address::PILLAR),
            1700000000,
            0,
            32,
            $this->bytes(),
        );

        $this->assertSame($this->vectors()['htlc-create'], bin2hex($block->data));
    }

    public function testHtlcUnlock(): void
    {
        $block = (new Htlc(new Client()))->unlock(Hash::parse($this->hashHex()), $this->bytes());

        $this->assertSame($this->vectors()['htlc-unlock'], bin2hex($block->data));
    }

    public function testLiquiditySetTokenTuple(): void
    {
        $block = (new Liquidity(new Client()))->setTokenTuple(
            [TokenStandard::ZNN, TokenStandard::QSR],
            [6000, 4000],
            [4000, 6000],
            [new BigInteger('100000000'), new BigInteger('90000000000000000000')],
        );

        $this->assertSame($this->vectors()['liquidity-set-token-tuple'], bin2hex($block->data));
    }

    public function testLiquidityNominateGuardians(): void
    {
        $block = (new Liquidity(new Client()))->nominateGuardians([Address::parse(Address::PILLAR), Address::parse(Address::PLASMA)]);

        $this->assertSame($this->vectors()['liquidity-nominate-guardians'], bin2hex($block->data));
    }

    public function testBridgeSetTokenPair(): void
    {
        $block = (new Bridge(new Client()))->setTokenPair(
            2,
            1,
            TokenStandard::parse(TokenStandard::ZNN),
            '0xb2e96a63479c2edd2fd62b382c89d5ca79f572d3',
            true,
            false,
            true,
            new BigInteger('4026531840'),
            100,
            90,
            '{}',
        );

        $this->assertSame($this->vectors()['bridge-set-token-pair'], bin2hex($block->data));
    }

    public function testTokenIssueToken(): void
    {
        $block = (new Token(new Client()))->issueToken(
            'Test Token',
            'TST',
            'zenon.network',
            new BigInteger('90000000000000000000'),
            new BigInteger('90000000000000000000'),
            8,
            true,
            true,
            false,
        );

        $this->assertSame($this->vectors()['token-issue-token'], bin2hex($block->data));
    }
}
