<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use phpseclib3\Math\BigInteger;

final class FusionEntryList extends Model
{
    /**
     * @param array<int, FusionEntry> $list
     */
    public function __construct(
        public readonly BigInteger $qsrAmount,
        public readonly int $count,
        public readonly array $list,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            self::parseAmount($json['qsrAmount']),
            (int) $json['count'],
            array_map(fn (array $item) => FusionEntry::fromJson($item), $json['list'] ?? []),
        );
    }
}
