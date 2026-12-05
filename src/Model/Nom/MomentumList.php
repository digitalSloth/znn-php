<?php

namespace DigitalSloth\ZnnPhp\Model\Nom;

use DigitalSloth\ZnnPhp\Model\Model;

final class MomentumList extends Model
{
    /**
     * @param array<int, Momentum> $list
     */
    public function __construct(
        public readonly int $count,
        public readonly array $list,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['count'],
            array_map(fn (array $momentum) => Momentum::fromJson($momentum), $json['list'] ?? []),
        );
    }
}
