<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;

final class GetRequiredPowResponse extends Model
{
    public function __construct(
        public readonly int $availablePlasma,
        public readonly int $basePlasma,
        public readonly int $requiredDifficulty,
        public readonly ?int $requiredFusedPlasma = null,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['availablePlasma'],
            (int) $json['basePlasma'],
            (int) $json['requiredDifficulty'],
            isset($json['requiredFusedPlasma']) ? (int) $json['requiredFusedPlasma'] : null,
        );
    }
}
