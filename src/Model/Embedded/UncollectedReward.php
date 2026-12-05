<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use phpseclib3\Math\BigInteger;

final class UncollectedReward extends Model
{
    public function __construct(
        public readonly Address $address,
        public readonly BigInteger $znnAmount,
        public readonly BigInteger $qsrAmount,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            Address::parse($json['address']),
            self::parseAmount($json['znnAmount']),
            self::parseAmount($json['qsrAmount']),
        );
    }
}
