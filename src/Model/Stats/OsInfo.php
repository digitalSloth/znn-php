<?php

namespace DigitalSloth\ZnnPhp\Model\Stats;

use DigitalSloth\ZnnPhp\Model\Model;

final class OsInfo extends Model
{
    public function __construct(
        public readonly string $os,
        public readonly string $platform,
        public readonly string $platformFamily,
        public readonly string $platformVersion,
        public readonly string $kernelVersion,
        public readonly int $memoryTotal,
        public readonly int $memoryFree,
        public readonly int $numCPU,
        public readonly int $numGoroutine,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            $json['os'],
            $json['platform'],
            $json['platformFamily'],
            $json['platformVersion'],
            $json['kernelVersion'],
            (int) $json['memoryTotal'],
            (int) $json['memoryFree'],
            (int) $json['numCPU'],
            (int) $json['numGoroutine'],
        );
    }
}
