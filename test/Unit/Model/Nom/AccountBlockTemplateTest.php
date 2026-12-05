<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Model\Nom;

use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Nom\BlockType;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use DigitalSloth\ZnnPhp\Test\TestCase;
use phpseclib3\Math\BigInteger;
use PHPUnit\Framework\Attributes\DataProvider;

class AccountBlockTemplateTest extends TestCase
{
    public static function fixtureProvider(): array
    {
        return [
            'user send with pow' => ['blocks/user-send-pow.json'],
            'user send to contract' => ['blocks/user-send-contract.json'],
            'user receive' => ['blocks/user-receive.json'],
            'user send transfer' => ['blocks/user-send-transfer.json'],
        ];
    }

    #[DataProvider('fixtureProvider')]
    public function testComputeHashMatchesNodeHash(string $path): void
    {
        $fixture = $this->fixture($path);

        $this->assertSame($fixture['hash'], AccountBlockTemplate::fromJson($fixture)->computeHash()->toString());
    }

    #[DataProvider('fixtureProvider')]
    public function testSignatureVerifies(string $path): void
    {
        $block = AccountBlockTemplate::fromJson($this->fixture($path));

        $this->assertTrue(
            sodium_crypto_sign_verify_detached($block->signature, $block->computeHash()->core, $block->publicKey)
        );
    }

    #[DataProvider('fixtureProvider')]
    public function testPublicKeyMatchesAddress(string $path): void
    {
        $block = AccountBlockTemplate::fromJson($this->fixture($path));

        $this->assertTrue(Address::fromPublicKey($block->publicKey)->equals($block->address));
    }

    #[DataProvider('fixtureProvider')]
    public function testToJsonMatchesNodeJson(string $path): void
    {
        $fixture = $this->fixture($path);
        $actual = AccountBlockTemplate::fromJson($fixture)->toJson();
        $expected = array_intersect_key($fixture, $actual);
        $expected['data'] = $expected['data'] ?? '';

        $this->assertCount(18, $actual);
        $this->assertCount(18, $expected);
        ksort($actual);
        ksort($expected);
        $this->assertSame($expected, $actual);
    }

    public function testSendFactory(): void
    {
        $to = Address::parse(Address::PILLAR);
        $block = AccountBlockTemplate::send($to, TokenStandard::parse(TokenStandard::ZNN), new BigInteger(5));

        $this->assertSame(BlockType::UserSend, $block->blockType);
        $this->assertTrue($block->toAddress->equals($to));
        $this->assertSame(TokenStandard::ZNN, $block->tokenStandard->toString());
        $this->assertSame('5', $block->amount->toString());
        $this->assertSame('', $block->data);
    }

    public function testReceiveFactory(): void
    {
        $from = Hash::digest('x');
        $block = AccountBlockTemplate::receive($from);

        $this->assertSame(BlockType::UserReceive, $block->blockType);
        $this->assertSame($from->toString(), $block->fromBlockHash->toString());
    }

    public function testCallContractFactory(): void
    {
        $to = Address::parse(Address::PLASMA);
        $block = AccountBlockTemplate::callContract($to, TokenStandard::parse(TokenStandard::QSR), new BigInteger(9), 'abc');

        $this->assertSame(BlockType::UserSend, $block->blockType);
        $this->assertTrue($block->toAddress->equals($to));
        $this->assertTrue($block->address->equals(Address::parse(Address::EMPTY)));
        $this->assertSame(TokenStandard::QSR, $block->tokenStandard->toString());
        $this->assertSame('9', $block->amount->toString());
        $this->assertSame('abc', $block->data);
    }

    public function testComputeHashThrowsForNegativeAmount(): void
    {
        $block = AccountBlockTemplate::send(Address::parse(Address::PILLAR), TokenStandard::parse(TokenStandard::ZNN), new BigInteger(-1));

        $this->expectException(\InvalidArgumentException::class);
        $block->computeHash();
    }

    public function testComputeHashThrowsForOversizedAmount(): void
    {
        $block = AccountBlockTemplate::send(
            Address::parse(Address::PILLAR),
            TokenStandard::parse(TokenStandard::ZNN),
            (new BigInteger(2))->pow(new BigInteger(256))
        );

        $this->expectException(\InvalidArgumentException::class);
        $block->computeHash();
    }

    public function testComputeHashThrowsForInvalidNonce(): void
    {
        $block = new AccountBlockTemplate(BlockType::UserSend, nonce: "00\n");

        $this->expectException(\InvalidArgumentException::class);
        $block->computeHash();
    }

    #[DataProvider('emptyBinaryProvider')]
    public function testFromJsonMapsEmptyBinaryFieldsToEmptyString(?string $value): void
    {
        $json = $this->fixture('blocks/user-receive.json');
        $json['data'] = $value;
        $json['publicKey'] = $value;
        $json['signature'] = $value;

        $block = AccountBlockTemplate::fromJson($json);

        $this->assertSame('', $block->data);
        $this->assertSame('', $block->publicKey);
        $this->assertSame('', $block->signature);
        $this->assertSame('', $block->toJson()['data']);
    }

    public static function emptyBinaryProvider(): array
    {
        return [[null], ['']];
    }
}
