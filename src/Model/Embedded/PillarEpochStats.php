<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;

final class PillarEpochStats extends Model
{
    public function __construct(
        public readonly int $producedMomentums,
        public readonly int $expectedMomentums,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['producedMomentums'],
            (int) $json['expectedMomentums'],
        );
    }
}
