<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;

final class Spork extends Model
{
    public function __construct(
        public readonly Hash $id,
        public readonly string $name,
        public readonly string $description,
        public readonly bool $activated,
        public readonly int $enforcementHeight,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            Hash::parse($json['id']),
            $json['name'],
            $json['description'],
            $json['activated'],
            (int) $json['enforcementHeight'],
        );
    }
}
