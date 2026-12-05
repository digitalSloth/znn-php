<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use phpseclib3\Math\BigInteger;

final class Phase extends Model
{
    public function __construct(
        public readonly Hash $id,
        public readonly Hash $projectId,
        public readonly string $name,
        public readonly string $description,
        public readonly string $url,
        public readonly BigInteger $znnFundsNeeded,
        public readonly BigInteger $qsrFundsNeeded,
        public readonly int $creationTimestamp,
        public readonly int $acceptedTimestamp,
        public readonly AcceleratorProjectStatus $status,
        public readonly VoteBreakdown $voteBreakdown,
    ) {}

    public static function fromJson(array $json): self
    {
        $phase = $json['phase'];

        return new self(
            Hash::parse($phase['id']),
            Hash::parse($phase['projectID']),
            $phase['name'],
            $phase['description'],
            $phase['url'],
            self::parseAmount($phase['znnFundsNeeded']),
            self::parseAmount($phase['qsrFundsNeeded']),
            (int) $phase['creationTimestamp'],
            (int) $phase['acceptedTimestamp'],
            AcceleratorProjectStatus::from((int) $phase['status']),
            VoteBreakdown::fromJson($json['votes']),
        );
    }

    public function toJson(): array
    {
        return [
            'phase' => [
                'id' => $this->id->toString(),
                'projectID' => $this->projectId->toString(),
                'name' => $this->name,
                'description' => $this->description,
                'url' => $this->url,
                'znnFundsNeeded' => $this->znnFundsNeeded->toString(),
                'qsrFundsNeeded' => $this->qsrFundsNeeded->toString(),
                'creationTimestamp' => $this->creationTimestamp,
                'acceptedTimestamp' => $this->acceptedTimestamp,
                'status' => $this->status->value,
            ],
            'votes' => $this->voteBreakdown->toJson(),
        ];
    }
}
