<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;

final class VoteBreakdown extends Model
{
    public function __construct(
        public readonly Hash $id,
        public readonly int $yes,
        public readonly int $no,
        public readonly int $total,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            Hash::parse($json['id']),
            (int) $json['yes'],
            (int) $json['no'],
            (int) $json['total'],
        );
    }
}
