<?php

namespace DigitalSloth\ZnnPhp\Model\Nom;

use DigitalSloth\ZnnPhp\Model\Model;

final class AccountBlockList extends Model
{
    /**
     * @param array<int, AccountBlock> $list
     */
    public function __construct(
        public readonly int $count,
        public readonly array $list,
        public readonly bool $more,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['count'],
            array_map(fn (array $block) => AccountBlock::fromJson($block), $json['list'] ?? []),
            (bool) $json['more'],
        );
    }
}
