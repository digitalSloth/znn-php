<?php

namespace DigitalSloth\ZnnPhp\Model\Stats;

use DigitalSloth\ZnnPhp\Model\Model;

final class Peer extends Model
{
    public function __construct(
        public readonly string $publicKey,
        public readonly string $ip,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            $json['publicKey'],
            $json['ip'],
        );
    }
}
