<?php

namespace DigitalSloth\ZnnPhp\Model\Nom;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

final class Token extends Model
{
    public function __construct(
        public readonly string $name,
        public readonly string $symbol,
        public readonly string $domain,
        public readonly BigInteger $totalSupply,
        public readonly int $decimals,
        public readonly Address $owner,
        public readonly TokenStandard $tokenStandard,
        public readonly BigInteger $maxSupply,
        public readonly bool $isBurnable,
        public readonly bool $isMintable,
        public readonly bool $isUtility,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            $json['name'],
            $json['symbol'],
            $json['domain'],
            self::parseAmount($json['totalSupply']),
            (int) $json['decimals'],
            Address::parse($json['owner']),
            TokenStandard::parse($json['tokenStandard']),
            self::parseAmount($json['maxSupply']),
            $json['isBurnable'],
            $json['isMintable'],
            $json['isUtility'],
        );
    }
}
