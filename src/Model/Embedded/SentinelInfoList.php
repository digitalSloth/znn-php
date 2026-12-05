<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;

final class SentinelInfoList extends Model
{
    /**
     * @param array<int, SentinelInfo> $list
     */
    public function __construct(
        public readonly int $count,
        public readonly array $list,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['count'],
            array_map(fn (array $item) => SentinelInfo::fromJson($item), $json['list'] ?? []),
        );
    }
}
