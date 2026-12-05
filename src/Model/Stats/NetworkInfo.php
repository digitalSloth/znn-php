<?php

namespace DigitalSloth\ZnnPhp\Model\Stats;

use DigitalSloth\ZnnPhp\Model\Model;

final class NetworkInfo extends Model
{
    /**
     * @param array<int, Peer> $peers
     */
    public function __construct(
        public readonly int $numPeers,
        public readonly Peer $self,
        public readonly array $peers,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['numPeers'],
            Peer::fromJson($json['self']),
            array_map(fn (array $item) => Peer::fromJson($item), $json['peers'] ?? []),
        );
    }
}
