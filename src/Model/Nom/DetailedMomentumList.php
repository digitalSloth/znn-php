<?php

namespace DigitalSloth\ZnnPhp\Model\Nom;

use DigitalSloth\ZnnPhp\Model\Model;

final class DetailedMomentumList extends Model
{
    /**
     * @param array<int, DetailedMomentum> $list
     */
    public function __construct(
        public readonly int $count,
        public readonly array $list,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['count'],
            array_map(fn (array $item) => DetailedMomentum::fromJson($item), $json['list'] ?? []),
        );
    }
}
