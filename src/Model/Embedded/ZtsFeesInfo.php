<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

final class ZtsFeesInfo extends Model
{
    public function __construct(
        public readonly TokenStandard $tokenStandard,
        public readonly BigInteger $accumulatedFee,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            TokenStandard::parse($json['tokenStandard']),
            self::parseAmount($json['accumulatedFee']),
        );
    }
}
