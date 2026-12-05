<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Builders;

use DigitalSloth\ZnnPhp\Abi\Contracts\Htlc as HtlcContract;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Providers\Htlc;
use GuzzleHttp\Client;
use phpseclib3\Math\BigInteger;

class HtlcBuildersTest extends BuildersTestCase
{
    private function provider(): Htlc
    {
        return new Htlc(new Client());
    }

    private function hashHex(): string
    {
        return '00f0' . str_repeat('ab', 30);
    }

    public function testCreate(): void
    {
        $raw = "\x00\xff\x80" . str_repeat("\xab", 29);

        $this->assertContractCall(
            $this->provider()->create(TokenStandard::parse(TokenStandard::ZNN), new BigInteger('100000000'), Address::parse(Address::PILLAR), 1700000000, 1, 32, $raw),
            Address::HTLC,
            TokenStandard::ZNN,
            '100000000',
            new HtlcContract(),
            'Create',
            [Address::PILLAR, '1700000000', '1', '32', '0x00ff80' . str_repeat('ab', 29)],
        );
    }

    public function testCreateCarriesGivenTokenAndAmount(): void
    {
        $raw = "\x00\xff\x80" . str_repeat("\xab", 29);

        $this->assertContractCall(
            $this->provider()->create(TokenStandard::parse(TokenStandard::QSR), new BigInteger('4026531840'), Address::parse(Address::PILLAR), 1700000000, 0, 32, $raw),
            Address::HTLC,
            TokenStandard::QSR,
            '4026531840',
            new HtlcContract(),
            'Create',
            [Address::PILLAR, '1700000000', '0', '32', '0x00ff80' . str_repeat('ab', 29)],
        );
    }

    public function testReclaim(): void
    {
        $this->assertContractCall(
            $this->provider()->reclaim(Hash::parse($this->hashHex())),
            Address::HTLC,
            TokenStandard::ZNN,
            '0',
            new HtlcContract(),
            'Reclaim',
            [$this->hashHex()],
        );
    }

    public function testUnlock(): void
    {
        $raw = "\x00\xff\x80" . str_repeat("\xab", 29);

        $this->assertContractCall(
            $this->provider()->unlock(Hash::parse($this->hashHex()), $raw),
            Address::HTLC,
            TokenStandard::ZNN,
            '0',
            new HtlcContract(),
            'Unlock',
            [$this->hashHex(), '0x00ff80' . str_repeat('ab', 29)],
        );
    }

    public function testDenyProxyUnlock(): void
    {
        $this->assertContractCall(
            $this->provider()->denyProxyUnlock(),
            Address::HTLC,
            TokenStandard::ZNN,
            '0',
            new HtlcContract(),
            'DenyProxyUnlock',
            [],
        );
    }

    public function testAllowProxyUnlock(): void
    {
        $this->assertContractCall(
            $this->provider()->allowProxyUnlock(),
            Address::HTLC,
            TokenStandard::ZNN,
            '0',
            new HtlcContract(),
            'AllowProxyUnlock',
            [],
        );
    }
}
