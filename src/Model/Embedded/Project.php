<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use phpseclib3\Math\BigInteger;

final class Project extends Model
{
    /**
     * @param array<int, Hash> $phaseIds
     * @param array<int, Phase> $phases
     */
    public function __construct(
        public readonly Hash $id,
        public readonly string $name,
        public readonly Address $owner,
        public readonly string $description,
        public readonly string $url,
        public readonly BigInteger $znnFundsNeeded,
        public readonly BigInteger $qsrFundsNeeded,
        public readonly int $creationTimestamp,
        public readonly int $lastUpdateTimestamp,
        public readonly AcceleratorProjectStatus $status,
        public readonly array $phaseIds,
        public readonly VoteBreakdown $voteBreakdown,
        public readonly array $phases,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            Hash::parse($json['id']),
            $json['name'],
            Address::parse($json['owner']),
            $json['description'],
            $json['url'],
            self::parseAmount($json['znnFundsNeeded']),
            self::parseAmount($json['qsrFundsNeeded']),
            (int) $json['creationTimestamp'],
            (int) $json['lastUpdateTimestamp'],
            AcceleratorProjectStatus::from((int) $json['status']),
            array_map(fn (string $id) => Hash::parse($id), $json['phaseIds'] ?? []),
            VoteBreakdown::fromJson($json['votes']),
            array_map(fn (array $phase) => Phase::fromJson($phase), $json['phases'] ?? []),
        );
    }

    public function toJson(): array
    {
        $json = parent::toJson();
        $json['votes'] = $json['voteBreakdown'];
        unset($json['voteBreakdown']);

        return $json;
    }
}
