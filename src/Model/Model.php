<?php

namespace DigitalSloth\ZnnPhp\Model;

use DigitalSloth\ZnnPhp\Model\Primitives\HashHeight;
use InvalidArgumentException;
use phpseclib3\Math\BigInteger;

abstract class Model
{
    public function toJson(): array
    {
        return array_map(fn (mixed $value) => self::serialize($value), get_object_vars($this));
    }

    /**
     * Parses a node amount. Accepts a decimal string or an integer and throws on anything else.
     */
    public static function parseAmount(mixed $value): BigInteger
    {
        if (is_int($value)) {
            return new BigInteger($value);
        }

        if (! is_string($value) || ! preg_match('/^-?\d+$/', $value)) {
            throw new InvalidArgumentException('invalid amount: ' . (is_scalar($value) ? (string) $value : gettype($value)));
        }

        return new BigInteger($value);
    }

    private static function serialize(mixed $value): mixed
    {
        if ($value instanceof self || $value instanceof HashHeight) {
            return $value->toJson();
        }

        if ($value instanceof \BackedEnum) {
            return $value->value;
        }

        if ($value instanceof \Stringable) {
            return (string) $value;
        }

        if (is_array($value)) {
            return array_map(fn (mixed $item) => self::serialize($item), $value);
        }

        return $value;
    }
}
