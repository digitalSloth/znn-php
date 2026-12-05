<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

final class UnwrapTokenRequest extends Model
{
    public function __construct(
        public readonly int $registrationMomentumHeight,
        public readonly int $networkClass,
        public readonly int $chainId,
        public readonly Hash $transactionHash,
        public readonly int $logIndex,
        public readonly Address $toAddress,
        public readonly string $tokenAddress,
        public readonly TokenStandard $tokenStandard,
        public readonly BigInteger $amount,
        public readonly string $signature,
        public readonly int $redeemed,
        public readonly int $revoked,
        public readonly int $redeemableIn,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['registrationMomentumHeight'],
            (int) $json['networkClass'],
            (int) $json['chainId'],
            Hash::parse($json['transactionHash']),
            (int) $json['logIndex'],
            Address::parse($json['toAddress']),
            $json['tokenAddress'],
            TokenStandard::parse($json['tokenStandard']),
            self::parseAmount($json['amount']),
            $json['signature'],
            (int) $json['redeemed'],
            (int) $json['revoked'],
            (int) $json['redeemableIn'],
        );
    }
}
