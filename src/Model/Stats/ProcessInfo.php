<?php

namespace DigitalSloth\ZnnPhp\Model\Stats;

use DigitalSloth\ZnnPhp\Model\Model;

final class ProcessInfo extends Model
{
    public function __construct(
        public readonly string $commit,
        public readonly string $version,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            $json['commit'],
            $json['version'],
        );
    }
}
