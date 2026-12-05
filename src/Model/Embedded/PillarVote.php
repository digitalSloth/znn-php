<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;

final class PillarVote extends Model
{
    public function __construct(
        public readonly Hash $id,
        public readonly string $name,
        public readonly int $vote,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            Hash::parse($json['id']),
            $json['name'],
            (int) $json['vote'],
        );
    }
}
