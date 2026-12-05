<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;

final class SwapLegacyPillarList extends Model
{
    /**
     * @param array<int, SwapLegacyPillarEntry> $list
     */
    public function __construct(
        public readonly array $list,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(array_map(fn (array $entry) => SwapLegacyPillarEntry::fromJson($entry), $json));
    }

    public function toJson(): array
    {
        return array_map(fn (SwapLegacyPillarEntry $entry) => $entry->toJson(), $this->list);
    }
}
