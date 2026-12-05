<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

final class TokenTuple extends Model
{
    public function __construct(
        public readonly TokenStandard $tokenStandard,
        public readonly int $znnPercentage,
        public readonly int $qsrPercentage,
        public readonly BigInteger $minAmount,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            TokenStandard::parse($json['tokenStandard']),
            (int) $json['znnPercentage'],
            (int) $json['qsrPercentage'],
            self::parseAmount($json['minAmount']),
        );
    }
}
