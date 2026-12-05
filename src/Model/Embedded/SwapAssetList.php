<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;

final class SwapAssetList extends Model
{
    /**
     * @param array<string, SwapAssetEntry> $list entries keyed by key id hash hex
     */
    public function __construct(
        public readonly array $list,
    ) {}

    public static function fromJson(array $json): self
    {
        $list = [];

        foreach ($json as $key => $entry) {
            $list[$key] = SwapAssetEntry::fromJson(Hash::parse((string) $key), $entry);
        }

        return new self($list);
    }

    public function toJson(): array
    {
        return array_map(function (SwapAssetEntry $entry) {
            $json = $entry->toJson();
            unset($json['keyIdHash']);

            return $json;
        }, $this->list);
    }
}
