<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;

final class PillarInfoList extends Model
{
    /**
     * @param array<int, PillarInfo> $list
     */
    public function __construct(
        public readonly int $count,
        public readonly array $list,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['count'],
            array_map(fn (array $item) => PillarInfo::fromJson($item), $json['list'] ?? []),
        );
    }
}
