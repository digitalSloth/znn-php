<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use phpseclib3\Math\BigInteger;

final class SwapAssetEntry extends Model
{
    public function __construct(
        public readonly Hash $keyIdHash,
        public readonly BigInteger $qsr,
        public readonly BigInteger $znn,
    ) {}

    public static function fromJson(Hash $keyIdHash, array $json): self
    {
        return new self(
            $keyIdHash,
            self::parseAmount($json['qsr']),
            self::parseAmount($json['znn']),
        );
    }
}
