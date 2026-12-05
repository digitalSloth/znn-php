<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;

final class OrchestratorInfo extends Model
{
    public function __construct(
        public readonly int $windowSize,
        public readonly int $keyGenThreshold,
        public readonly int $confirmationsToFinality,
        public readonly int $estimatedMomentumTime,
        public readonly int $allowKeyGenHeight,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['windowSize'],
            (int) $json['keyGenThreshold'],
            (int) $json['confirmationsToFinality'],
            (int) $json['estimatedMomentumTime'],
            (int) $json['allowKeyGenHeight'],
        );
    }
}
