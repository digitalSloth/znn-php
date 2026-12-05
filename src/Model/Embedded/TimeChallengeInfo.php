<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;

final class TimeChallengeInfo extends Model
{
    public function __construct(
        public readonly string $methodName,
        public readonly Hash $paramsHash,
        public readonly int $challengeStartHeight,
    ) {}

    /**
     * The node serialises these fields with capitalised keys.
     */
    public static function fromJson(array $json): self
    {
        return new self(
            $json['MethodName'],
            Hash::parse($json['ParamsHash']),
            (int) $json['ChallengeStartHeight'],
        );
    }

    public function toJson(): array
    {
        return [
            'MethodName' => $this->methodName,
            'ParamsHash' => $this->paramsHash->toString(),
            'ChallengeStartHeight' => $this->challengeStartHeight,
        ];
    }
}
