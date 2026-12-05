<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use phpseclib3\Math\BigInteger;

final class PillarInfo extends Model
{
    public const TYPE_UNKNOWN = 0;

    public function __construct(
        public readonly string $name,
        public readonly int $rank,
        public readonly int $type,
        public readonly Address $ownerAddress,
        public readonly Address $producerAddress,
        public readonly Address $withdrawAddress,
        public readonly int $giveMomentumRewardPercentage,
        public readonly int $giveDelegateRewardPercentage,
        public readonly bool $isRevocable,
        public readonly int $revokeCooldown,
        public readonly int $revokeTimestamp,
        public readonly PillarEpochStats $currentStats,
        public readonly BigInteger $weight,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            $json['name'],
            (int) $json['rank'],
            (int) ($json['type'] ?? self::TYPE_UNKNOWN),
            Address::parse($json['ownerAddress']),
            Address::parse($json['producerAddress']),
            Address::parse($json['withdrawAddress']),
            (int) $json['giveMomentumRewardPercentage'],
            (int) $json['giveDelegateRewardPercentage'],
            $json['isRevocable'],
            (int) $json['revokeCooldown'],
            (int) $json['revokeTimestamp'],
            PillarEpochStats::fromJson($json['currentStats']),
            self::parseAmount($json['weight']),
        );
    }
}
