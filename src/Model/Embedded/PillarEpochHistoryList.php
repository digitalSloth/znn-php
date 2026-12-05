<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;

final class PillarEpochHistoryList extends Model
{
    /**
     * @param array<int, PillarEpochHistory> $list
     */
    public function __construct(
        public readonly int $count,
        public readonly array $list,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['count'],
            array_map(fn (array $item) => PillarEpochHistory::fromJson($item), $json['list'] ?? []),
        );
    }
}
