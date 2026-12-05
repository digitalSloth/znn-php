<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use InvalidArgumentException;
use phpseclib3\Math\BigInteger;

final class HtlcInfo extends Model
{
    public function __construct(
        public readonly Hash $id,
        public readonly Address $timeLocked,
        public readonly Address $hashLocked,
        public readonly TokenStandard $tokenStandard,
        public readonly BigInteger $amount,
        public readonly int $expirationTime,
        public readonly int $hashType,
        public readonly int $keyMaxSize,
        public readonly string $hashLock,
    ) {}

    public static function fromJson(array $json): self
    {
        $hashLock = base64_decode($json['hashLock'], true);

        if ($hashLock === false) {
            throw new InvalidArgumentException("invalid base64 for htlc hashLock: {$json['hashLock']}");
        }

        return new self(
            Hash::parse($json['id']),
            Address::parse($json['timeLocked']),
            Address::parse($json['hashLocked']),
            TokenStandard::parse($json['tokenStandard']),
            self::parseAmount($json['amount']),
            (int) $json['expirationTime'],
            (int) $json['hashType'],
            (int) $json['keyMaxSize'],
            $hashLock,
        );
    }

    public function toJson(): array
    {
        return [...parent::toJson(), 'hashLock' => base64_encode($this->hashLock)];
    }
}
