<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use phpseclib3\Math\BigInteger;

final class RewardHistoryEntry extends Model
{
    public function __construct(
        public readonly int $epoch,
        public readonly BigInteger $znnAmount,
        public readonly BigInteger $qsrAmount,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['epoch'],
            self::parseAmount($json['znnAmount']),
            self::parseAmount($json['qsrAmount']),
        );
    }
}
