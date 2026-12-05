<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;

final class SecurityInfo extends Model
{
    /**
     * @param array<int, Address> $guardians
     * @param array<int, Address> $guardiansVotes
     */
    public function __construct(
        public readonly array $guardians,
        public readonly array $guardiansVotes,
        public readonly int $administratorDelay,
        public readonly int $softDelay,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            array_map(fn (string $item) => Address::parse($item), $json['guardians'] ?? []),
            array_map(fn (string $item) => Address::parse($item), $json['guardiansVotes'] ?? []),
            (int) $json['administratorDelay'],
            (int) $json['softDelay'],
        );
    }
}
