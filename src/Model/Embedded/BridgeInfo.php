<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;

final class BridgeInfo extends Model
{
    public function __construct(
        public readonly Address $administrator,
        public readonly string $compressedTssECDSAPubKey,
        public readonly string $decompressedTssECDSAPubKey,
        public readonly bool $allowKeyGen,
        public readonly bool $halted,
        public readonly int $unhaltedAt,
        public readonly int $unhaltDurationInMomentums,
        public readonly int $tssNonce,
        public readonly string $metadata,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            Address::parse($json['administrator']),
            $json['compressedTssECDSAPubKey'],
            $json['decompressedTssECDSAPubKey'],
            $json['allowKeyGen'],
            $json['halted'],
            (int) $json['unhaltedAt'],
            (int) $json['unhaltDurationInMomentums'],
            (int) $json['tssNonce'],
            $json['metadata'],
        );
    }
}
