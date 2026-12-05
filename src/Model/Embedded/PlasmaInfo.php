<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use phpseclib3\Math\BigInteger;

final class PlasmaInfo extends Model
{
    public function __construct(
        public readonly int $currentPlasma,
        public readonly int $maxPlasma,
        public readonly BigInteger $qsrAmount,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['currentPlasma'],
            (int) $json['maxPlasma'],
            self::parseAmount($json['qsrAmount']),
        );
    }
}
