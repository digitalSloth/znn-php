<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;

final class WrapTokenRequestList extends Model
{
    /**
     * @param array<int, WrapTokenRequest> $list
     */
    public function __construct(
        public readonly int $count,
        public readonly array $list,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['count'],
            array_map(fn (array $item) => WrapTokenRequest::fromJson($item), $json['list'] ?? []),
        );
    }
}
