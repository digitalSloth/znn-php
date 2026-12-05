<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;

final class BridgeNetworkInfo extends Model
{
    /**
     * @param array<int, TokenPair> $tokenPairs
     */
    public function __construct(
        public readonly int $networkClass,
        public readonly int $chainId,
        public readonly string $name,
        public readonly string $contractAddress,
        public readonly string $metadata,
        public readonly array $tokenPairs,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['networkClass'],
            (int) $json['chainId'],
            $json['name'],
            $json['contractAddress'],
            $json['metadata'],
            array_map(fn (array $item) => TokenPair::fromJson($item), $json['tokenPairs'] ?? []),
        );
    }
}
