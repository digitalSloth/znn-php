<?php

namespace DigitalSloth\ZnnPhp\Model\Primitives;

use InvalidArgumentException;
use Stringable;

final readonly class Hash implements Stringable
{
    public const CORE_SIZE = 32;

    public function __construct(public string $core)
    {
        if (strlen($core) !== self::CORE_SIZE) {
            throw new InvalidArgumentException(
                'invalid hash core length ' . strlen($core) . '; should be ' . self::CORE_SIZE
            );
        }
    }

    public static function parse(string $hex): self
    {
        if (! preg_match('/^[0-9a-fA-F]{64}\z/', $hex)) {
            throw new InvalidArgumentException("invalid hash hex: $hex; should be 64 hex characters");
        }

        return new self(hex2bin($hex));
    }

    public static function digest(string $bytes): self
    {
        return new self(hash('sha3-256', $bytes, true));
    }

    public static function empty(): self
    {
        return new self(str_repeat("\0", self::CORE_SIZE));
    }

    public function getBytes(): string
    {
        return $this->core;
    }

    public function toString(): string
    {
        return bin2hex($this->core);
    }

    public function __toString(): string
    {
        return $this->toString();
    }
}
