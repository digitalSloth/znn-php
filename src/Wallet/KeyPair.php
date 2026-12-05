<?php

namespace DigitalSloth\ZnnPhp\Wallet;

use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use InvalidArgumentException;
use SodiumException;

final class KeyPair
{
    private string $secretKey;
    private string $publicKey;
    private Address $address;

    public function __construct(#[\SensitiveParameter] string $privateKey)
    {
        if (strlen($privateKey) !== 32) {
            throw new InvalidArgumentException('invalid private key length ' . strlen($privateKey) . '; should be 32 bytes');
        }

        $keyPair = sodium_crypto_sign_seed_keypair($privateKey);
        $this->secretKey = sodium_crypto_sign_secretkey($keyPair);
        $this->publicKey = sodium_crypto_sign_publickey($keyPair);
        $this->address = Address::fromPublicKey($this->publicKey);
    }

    public static function fromPrivateKey(#[\SensitiveParameter] string $privateKey): self
    {
        return new self($privateKey);
    }

    public function getPublicKey(): string
    {
        return $this->publicKey;
    }

    public function getAddress(): Address
    {
        return $this->address;
    }

    public function sign(string $message): string
    {
        return sodium_crypto_sign_detached($message, $this->secretKey);
    }

    public function verify(string $signature, string $message): bool
    {
        try {
            return sodium_crypto_sign_verify_detached($signature, $message, $this->publicKey);
        } catch (SodiumException) {
            return false;
        }
    }
}
