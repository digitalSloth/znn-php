<?php

namespace DigitalSloth\ZnnPhp\Model\Nom;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;

final class AccountBlockConfirmationDetail extends Model
{
    public function __construct(
        public readonly int $numConfirmations,
        public readonly int $momentumHeight,
        public readonly Hash $momentumHash,
        public readonly int $momentumTimestamp,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['numConfirmations'],
            (int) $json['momentumHeight'],
            Hash::parse($json['momentumHash']),
            (int) $json['momentumTimestamp'],
        );
    }
}
