<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use phpseclib3\Math\BigInteger;

final class PillarEpochHistory extends Model
{
    public function __construct(
        public readonly string $name,
        public readonly int $epoch,
        public readonly int $giveBlockRewardPercentage,
        public readonly int $giveDelegateRewardPercentage,
        public readonly int $producedBlockNum,
        public readonly int $expectedBlockNum,
        public readonly BigInteger $weight,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            $json['name'],
            (int) $json['epoch'],
            (int) $json['giveBlockRewardPercentage'],
            (int) $json['giveDelegateRewardPercentage'],
            (int) $json['producedBlockNum'],
            (int) $json['expectedBlockNum'],
            self::parseAmount($json['weight']),
        );
    }
}
