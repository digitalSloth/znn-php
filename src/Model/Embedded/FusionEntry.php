<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use phpseclib3\Math\BigInteger;

final class FusionEntry extends Model
{
    public function __construct(
        public readonly BigInteger $qsrAmount,
        public readonly Address $beneficiary,
        public readonly int $expirationHeight,
        public readonly Hash $id,
        public readonly bool $isRevocable,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            self::parseAmount($json['qsrAmount']),
            Address::parse($json['beneficiary']),
            (int) $json['expirationHeight'],
            Hash::parse($json['id']),
            (bool) ($json['isRevocable'] ?? false),
        );
    }
}
