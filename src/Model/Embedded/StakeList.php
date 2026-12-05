<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use phpseclib3\Math\BigInteger;

final class StakeList extends Model
{
    /**
     * @param array<int, StakeEntry> $list
     */
    public function __construct(
        public readonly BigInteger $totalAmount,
        public readonly BigInteger $totalWeightedAmount,
        public readonly int $count,
        public readonly array $list,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            self::parseAmount($json['totalAmount']),
            self::parseAmount($json['totalWeightedAmount']),
            (int) $json['count'],
            array_map(fn (array $item) => StakeEntry::fromJson($item), $json['list'] ?? []),
        );
    }
}
