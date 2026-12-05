<?php

namespace DigitalSloth\ZnnPhp\Model\Nom;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;

final class AccountHeader extends Model
{
    public function __construct(
        public readonly Address $address,
        public readonly Hash $hash,
        public readonly int $height,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(Address::parse($json['address']), Hash::parse($json['hash']), (int) $json['height']);
    }
}
