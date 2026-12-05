<?php

namespace DigitalSloth\ZnnPhp\Model\Nom;

use DigitalSloth\ZnnPhp\Model\Model;

final class DetailedMomentum extends Model
{
    /**
     * @param array<int, AccountBlock> $blocks
     */
    public function __construct(
        public readonly array $blocks,
        public readonly Momentum $momentum,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            array_map(fn (array $block) => AccountBlock::fromJson($block), $json['blocks'] ?? []),
            Momentum::fromJson($json['momentum']),
        );
    }
}
