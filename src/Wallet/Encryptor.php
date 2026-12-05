<?php

namespace DigitalSloth\ZnnPhp\Wallet;

class Encryptor
{
    private const AAD = 'zenon';
    private const TAG_LENGTH = 16;
    private const NONCE_LENGTH = 12;

    public function __construct(
        protected readonly string $key,
        protected readonly string $cipher
    ) {}

    public static function setKey(string $key, string $cipher = 'aes-256-gcm'): Encryptor
    {
        return new Encryptor($key, $cipher);
    }

    public function encrypt(string $value): array
    {
        // Generate random nonce (IV)
        $nonce = random_bytes(self::NONCE_LENGTH);

        // Initialize encryption
        $tag = '';
        $ciphertext = openssl_encrypt(
            $value,
            $this->cipher,
            $this->key,
            OPENSSL_RAW_DATA,
            $nonce,
            $tag,
            self::AAD,
            self::TAG_LENGTH
        );

        if ($ciphertext === false) {
            throw new \RuntimeException('Encryption failed: ' . openssl_error_string());
        }

        // Return encrypted data, nonce, and auth tag
        return [
            'data' => bin2hex($ciphertext),
            'nonce' => bin2hex($nonce),
            'tag' => bin2hex($tag)
        ];
    }

    public function decrypt(string $data, string $nonce, string $authTag): string
    {
        // Convert hex strings back to binary
        $ciphertext = hex2bin($data);
        $iv = hex2bin($nonce);
        $tag = hex2bin($authTag);

        // Decrypt the data
        $decrypted = openssl_decrypt(
            $ciphertext,
            $this->cipher,
            $this->key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
            self::AAD
        );

        if ($decrypted === false) {
            throw new \RuntimeException('Decryption failed: ' . openssl_error_string());
        }

        return $decrypted;
    }
}
