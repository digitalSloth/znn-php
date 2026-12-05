<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;

final class SentinelInfo extends Model
{
    public function __construct(
        public readonly Address $owner,
        public readonly int $registrationTimestamp,
        public readonly bool $isRevocable,
        public readonly int $revokeCooldown,
        public readonly bool $active,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            Address::parse($json['owner']),
            (int) $json['registrationTimestamp'],
            $json['isRevocable'],
            (int) $json['revokeCooldown'],
            $json['active'],
        );
    }
}
