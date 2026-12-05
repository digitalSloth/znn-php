<?php

namespace DigitalSloth\ZnnPhp\Model\Primitives;

final readonly class HashHeight
{
    public function __construct(
        public Hash $hash,
        public int $height
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(Hash::parse($json['hash']), (int) $json['height']);
    }

    public function toJson(): array
    {
        return ['hash' => $this->hash->toString(), 'height' => $this->height];
    }

    public function getBytes(): string
    {
        return $this->hash->core . pack('J', $this->height);
    }
}
