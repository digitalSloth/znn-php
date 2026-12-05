<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use phpseclib3\Math\BigInteger;

final class LiquidityInfo extends Model
{
    /**
     * @param array<int, TokenTuple> $tokenTuples
     */
    public function __construct(
        public readonly Address $administrator,
        public readonly bool $isHalted,
        public readonly BigInteger $znnReward,
        public readonly BigInteger $qsrReward,
        public readonly array $tokenTuples,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            Address::parse($json['administrator']),
            $json['isHalted'],
            self::parseAmount($json['znnReward']),
            self::parseAmount($json['qsrReward']),
            array_map(fn (array $item) => TokenTuple::fromJson($item), $json['tokenTuples'] ?? []),
        );
    }
}
