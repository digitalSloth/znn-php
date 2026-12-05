<?php

namespace DigitalSloth\ZnnPhp\Model\Stats;

use DigitalSloth\ZnnPhp\Model\Model;

final class SyncInfo extends Model
{
    public function __construct(
        public readonly SyncState $state,
        public readonly int $currentHeight,
        public readonly int $targetHeight,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            SyncState::from((int) $json['state']),
            (int) $json['currentHeight'],
            (int) $json['targetHeight'],
        );
    }
}
