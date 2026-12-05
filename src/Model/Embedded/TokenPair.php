<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

final class TokenPair extends Model
{
    public function __construct(
        public readonly TokenStandard $tokenStandard,
        public readonly string $tokenAddress,
        public readonly bool $bridgeable,
        public readonly bool $redeemable,
        public readonly bool $owned,
        public readonly BigInteger $minAmount,
        public readonly int $feePercentage,
        public readonly int $redeemDelay,
        public readonly string $metadata,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            TokenStandard::parse($json['tokenStandard']),
            $json['tokenAddress'],
            $json['bridgeable'],
            $json['redeemable'],
            $json['owned'],
            self::parseAmount($json['minAmount']),
            (int) $json['feePercentage'],
            (int) $json['redeemDelay'],
            $json['metadata'],
        );
    }
}
