<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

final class WrapTokenRequest extends Model
{
    public function __construct(
        public readonly int $networkClass,
        public readonly int $chainId,
        public readonly Hash $id,
        public readonly string $toAddress,
        public readonly TokenStandard $tokenStandard,
        public readonly string $tokenAddress,
        public readonly BigInteger $amount,
        public readonly BigInteger $fee,
        public readonly string $signature,
        public readonly int $creationMomentumHeight,
        public readonly int $confirmationsToFinality,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['networkClass'],
            (int) $json['chainId'],
            Hash::parse($json['id']),
            $json['toAddress'],
            TokenStandard::parse($json['tokenStandard']),
            $json['tokenAddress'],
            self::parseAmount($json['amount']),
            self::parseAmount($json['fee']),
            $json['signature'],
            (int) $json['creationMomentumHeight'],
            (int) $json['confirmationsToFinality'],
        );
    }
}
