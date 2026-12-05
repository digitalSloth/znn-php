<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;

final class SwapLegacyPillarEntry extends Model
{
    public function __construct(
        public readonly int $numPillars,
        public readonly Hash $keyIdHash,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['numPillars'],
            Hash::parse($json['keyIdHash']),
        );
    }
}
