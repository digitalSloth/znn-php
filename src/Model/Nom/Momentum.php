<?php

namespace DigitalSloth\ZnnPhp\Model\Nom;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use InvalidArgumentException;

final class Momentum extends Model
{
    /**
     * @param array<int, AccountHeader> $content
     */
    public function __construct(
        public readonly int $version,
        public readonly int $chainIdentifier,
        public readonly Hash $hash,
        public readonly Hash $previousHash,
        public readonly int $height,
        public readonly int $timestamp,
        public readonly string $data,
        public readonly array $content,
        public readonly Hash $changesHash,
        public readonly string $publicKey,
        public readonly string $signature,
        public readonly Address $producer,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['version'],
            (int) $json['chainIdentifier'],
            Hash::parse($json['hash']),
            Hash::parse($json['previousHash']),
            (int) $json['height'],
            (int) $json['timestamp'],
            self::decodeBase64($json['data'] ?? null),
            array_map(fn (array $header) => AccountHeader::fromJson($header), $json['content'] ?? []),
            Hash::parse($json['changesHash']),
            $json['publicKey'] ?? '',
            $json['signature'] ?? '',
            Address::parse($json['producer']),
        );
    }

    public function toJson(): array
    {
        return [...parent::toJson(), 'data' => base64_encode($this->data)];
    }

    private static function decodeBase64(?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        $decoded = base64_decode($value, true);

        if ($decoded === false) {
            throw new InvalidArgumentException("invalid base64 for momentum data: $value");
        }

        return $decoded;
    }
}
