<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use phpseclib3\Math\BigInteger;

final class DelegationInfo extends Model
{
    public function __construct(
        public readonly string $name,
        public readonly int $status,
        public readonly BigInteger $weight,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            $json['name'],
            (int) $json['status'],
            self::parseAmount($json['weight']),
        );
    }
}
