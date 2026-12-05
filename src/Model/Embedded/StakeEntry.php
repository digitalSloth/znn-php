<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use phpseclib3\Math\BigInteger;

final class StakeEntry extends Model
{
    public function __construct(
        public readonly BigInteger $amount,
        public readonly BigInteger $weightedAmount,
        public readonly int $startTimestamp,
        public readonly int $expirationTimestamp,
        public readonly Address $address,
        public readonly Hash $id,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            self::parseAmount($json['amount']),
            self::parseAmount($json['weightedAmount']),
            (int) $json['startTimestamp'],
            (int) $json['expirationTimestamp'],
            Address::parse($json['address']),
            Hash::parse($json['id']),
        );
    }
}
