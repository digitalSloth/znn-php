<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

final class LiquidityStakeEntry extends Model
{
    public function __construct(
        public readonly BigInteger $amount,
        public readonly TokenStandard $tokenStandard,
        public readonly BigInteger $weightedAmount,
        public readonly int $startTime,
        public readonly int $revokeTime,
        public readonly int $expirationTime,
        public readonly Address $stakeAddress,
        public readonly Hash $id,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            self::parseAmount($json['amount']),
            TokenStandard::parse($json['tokenStandard']),
            self::parseAmount($json['weightedAmount']),
            (int) $json['startTime'],
            (int) $json['revokeTime'],
            (int) $json['expirationTime'],
            Address::parse($json['stakeAddress']),
            Hash::parse($json['id']),
        );
    }
}
