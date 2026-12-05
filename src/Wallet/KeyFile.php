<?php

namespace DigitalSloth\ZnnPhp\Wallet;

use DigitalSloth\ZnnPhp\Exceptions\KeyFileDecryptException;

class KeyFile
{
    private const TIME_COST = 1;
    private const MEMORY_COST = 65536; // KiB
    private const HASH_LENGTH = 32;
    private const PARALLELISM = 1;
    private const DEFAULT_PARALLELISM = 4;
    private const SALT_LENGTH = 16;
    private const MAX_TIME_COST = 16;
    private const MIN_MEMORY_COST = 8; // KiB
    private const MAX_MEMORY_COST = 262144; // KiB

    public static function encrypt(KeyStore $store, string $password): array
    {
        $baseAddress = $store->baseAddress->toString();
        $salt = random_bytes(self::SALT_LENGTH);
        $key = self::deriveKey($password, $salt, self::TIME_COST, self::MEMORY_COST);
        $encrypted = Encryptor::setKey($key)->encrypt(hex2bin($store->getEntropy()));

        return [
            'baseAddress' => $baseAddress,
            'crypto' => [
                'argon2Params' => [
                    'salt' => '0x' . bin2hex($salt),
                    'timeCost' => self::TIME_COST,
                    'memoryCost' => self::MEMORY_COST,
                    'hashLength' => self::HASH_LENGTH,
                    'parallelism' => self::PARALLELISM,
                ],
                'cipherData' => "0x" . $encrypted['data'] . $encrypted['tag'],
                'cipherName' => "aes-256-gcm",
                'kdf' => "argon2.IDKey",
                'nonce' => "0x" . $encrypted['nonce'],
            ],
            'timestamp' => time(),
            'version' => 1
        ];
    }

    /**
     * @throws KeyFileDecryptException
     */
    public static function decrypt(string $json, string $password): KeyStore
    {
        try {
            $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new KeyFileDecryptException('Invalid keyfile JSON: ' . $e->getMessage());
        }

        $params = $data['crypto']['argon2Params'] ?? null;
        if (!is_array($params)) {
            throw new KeyFileDecryptException('Missing keyfile field: argon2Params');
        }

        $timeCost = self::intParam($params, 'timeCost', self::TIME_COST);
        $memoryCost = self::intParam($params, 'memoryCost', self::MEMORY_COST);
        $hashLength = self::intParam($params, 'hashLength', self::HASH_LENGTH);
        $parallelism = self::intParam($params, 'parallelism', self::DEFAULT_PARALLELISM);

        $salt = self::hexField($params['salt'] ?? null, 'salt');
        $nonce = self::hexField($data['crypto']['nonce'] ?? null, 'nonce');
        $cipherData = self::hexField($data['crypto']['cipherData'] ?? null, 'cipherData');

        if (strlen($nonce) !== 12) {
            throw new KeyFileDecryptException('Missing or invalid keyfile field: nonce');
        }
        if (strlen($cipherData) <= 16) {
            throw new KeyFileDecryptException('Missing or invalid keyfile field: cipherData');
        }

        if (strlen($salt) !== self::SALT_LENGTH) {
            self::unsupported('salt length ' . strlen($salt) . ' bytes (supported: ' . self::SALT_LENGTH . ')');
        }
        if ($hashLength !== self::HASH_LENGTH) {
            self::unsupported("hashLength $hashLength (supported: " . self::HASH_LENGTH . ')');
        }
        if ($parallelism !== self::PARALLELISM) {
            self::unsupported("parallelism $parallelism (supported: " . self::PARALLELISM . ')');
        }
        if ($timeCost < 1 || $timeCost > self::MAX_TIME_COST) {
            self::unsupported("timeCost $timeCost (supported: 1-" . self::MAX_TIME_COST . ')');
        }
        if ($memoryCost < self::MIN_MEMORY_COST || $memoryCost > self::MAX_MEMORY_COST) {
            self::unsupported(
                "memoryCost $memoryCost KiB (supported: " . self::MIN_MEMORY_COST . '-' . self::MAX_MEMORY_COST . ')'
            );
        }

        try {
            $key = self::deriveKey($password, $salt, $timeCost, $memoryCost);
        } catch (\SodiumException $e) {
            throw new KeyFileDecryptException('Key derivation failed: ' . $e->getMessage());
        }

        try {
            $plaintext = Encryptor::setKey($key)->decrypt(
                bin2hex(substr($cipherData, 0, -16)),
                bin2hex($nonce),
                bin2hex(substr($cipherData, -16))
            );
        } catch (\RuntimeException) {
            throw new KeyFileDecryptException('Wrong password or corrupt keyfile');
        }

        $keyStore = KeyStore::fromEntropy(bin2hex($plaintext));
        $derived = $keyStore->baseAddress->toString();

        if ($derived !== ($data['baseAddress'] ?? null)) {
            throw new KeyFileDecryptException("Invalid base address: derived $derived does not match the keyfile");
        }

        return $keyStore;
    }

    private static function deriveKey(string $password, string $salt, int $timeCost, int $memoryCostKib): string
    {
        return sodium_crypto_pwhash(
            self::HASH_LENGTH,
            $password,
            $salt,
            $timeCost,
            $memoryCostKib * 1024,
            SODIUM_CRYPTO_PWHASH_ALG_ARGON2ID13
        );
    }

    private static function intParam(array $params, string $name, int $fallback): int
    {
        $value = $params[$name] ?? $fallback;

        if (!is_int($value)) {
            throw new KeyFileDecryptException("Invalid keyfile parameter: $name must be an integer");
        }

        return $value;
    }

    private static function hexField(mixed $value, string $name): string
    {
        if (!is_string($value) || !preg_match('/\A0x((?:[0-9a-f]{2})*)\z/i', $value, $matches)) {
            throw new KeyFileDecryptException("Missing or invalid keyfile field: $name");
        }

        return hex2bin($matches[1]);
    }

    private static function unsupported(string $detail): never
    {
        throw new KeyFileDecryptException("Unsupported keyfile parameter: $detail");
    }
}
