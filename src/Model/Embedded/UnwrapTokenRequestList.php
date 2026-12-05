<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;

final class UnwrapTokenRequestList extends Model
{
    /**
     * @param array<int, UnwrapTokenRequest> $list
     */
    public function __construct(
        public readonly int $count,
        public readonly array $list,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['count'],
            array_map(fn (array $item) => UnwrapTokenRequest::fromJson($item), $json['list'] ?? []),
        );
    }
}
