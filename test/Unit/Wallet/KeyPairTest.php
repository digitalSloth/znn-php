<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Wallet;

use DigitalSloth\ZnnPhp\Test\TestCase;
use DigitalSloth\ZnnPhp\Wallet\KeyPair;
use PHPUnit\Framework\Attributes\DataProvider;

class KeyPairTest extends TestCase
{
    private const SEED = 'f58cb2e1add0382c2004fa8e04895a65a3c755553e60187d697c2e5ab9df67ea';

    public function testGetAddressFromPrivateKey(): void
    {
        $keyPair = KeyPair::fromPrivateKey(hex2bin(self::SEED));

        $this->assertEquals('z1qq9n7fpaqd8lpcljandzmx4xtku9w4ftwyg0mq', $keyPair->getAddress()->toString());
    }

    public function testGetPublicKeyFromPrivateKey(): void
    {
        $keyPair = KeyPair::fromPrivateKey(hex2bin(self::SEED));

        $this->assertEquals('881967d6529347a07f73ee2c5f0596b1b4bce44b828ac0a1fd77a0c3f1903559', bin2hex($keyPair->getPublicKey()));
    }

    public static function rfc8032Provider(): array
    {
        return [
            'test 1' => [
                '9d61b19deffd5a60ba844af492ec2cc44449c5697b326919703bac031cae7f60',
                'd75a980182b10ab7d54bfed3c964073a0ee172f3daa62325af021a68f707511a',
                '',
                'e5564300c360ac729086e2cc806e828a84877f1eb8e5d974d873e065224901555fb8821590a33bacc61e39701cf9b46bd25bf5f0595bbe24655141438e7a100b',
            ],
            'test 2' => [
                '4ccd089b28ff96da9db6c346ec114e0f5b8a319f35aba624da8cf6ed4fb8a6fb',
                '3d4017c3e843895a92b70aa74d1b7ebc9c982ccf2ec4968cc0cd55f12af4660c',
                '72',
                '92a009a9f0d4cab8720e820b5f642540a2b27b5416503f8fb3762223ebdb69da085ac1e43e15996e458f3613d0f11d8c387b2eaeb4302aeeb00d291612bb0c00',
            ],
        ];
    }

    #[DataProvider('rfc8032Provider')]
    public function testMatchesRfc8032Vectors(string $seed, string $publicKey, string $message, string $signature): void
    {
        $keyPair = KeyPair::fromPrivateKey(hex2bin($seed));

        $this->assertSame($publicKey, bin2hex($keyPair->getPublicKey()));
        $this->assertSame($signature, bin2hex($keyPair->sign(hex2bin($message))));
    }

    public function testVerify(): void
    {
        $keyPair = KeyPair::fromPrivateKey(hex2bin(self::SEED));
        $signature = $keyPair->sign('message');

        $this->assertTrue($keyPair->verify($signature, 'message'));
        $this->assertFalse($keyPair->verify($signature, 'messagf'));
        $this->assertFalse($keyPair->verify(substr($signature, 0, 63), 'message'));
    }

    public function testConstructorThrowsForShortSeed(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new KeyPair(str_repeat("\0", 31));
    }

    public function testConstructorThrowsForHexSeed(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new KeyPair(self::SEED);
    }
}
