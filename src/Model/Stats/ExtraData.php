<?php

namespace DigitalSloth\ZnnPhp\Model\Stats;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;

final class ExtraData extends Model
{
    public function __construct(
        public readonly Address $affiliate,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            Address::parse($json['affiliate']),
        );
    }
}
