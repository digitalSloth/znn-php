<?php

namespace DigitalSloth\ZnnPhp;

use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use InvalidArgumentException;
use phpseclib3\Math\BigInteger;

final class Pow
{
    public static function generate(Hash $powHash, int $difficulty): string
    {
        $target = self::target($difficulty);
        $n = random_int(PHP_INT_MIN, PHP_INT_MAX);

        while (true) {
            $nonce = pack('J', $n);

            if (self::accepts($nonce, $powHash, $target)) {
                return bin2hex($nonce);
            }

            $n = $n === PHP_INT_MAX ? PHP_INT_MIN : $n + 1;
        }
    }

    public static function isValid(Hash $powHash, string $nonceHex, int $difficulty): bool
    {
        $target = self::target($difficulty);

        if (! preg_match('/^[0-9a-fA-F]{16}\z/', $nonceHex)) {
            return false;
        }

        return self::accepts(hex2bin($nonceHex), $powHash, $target);
    }

    private static function target(int $difficulty): string
    {
        if ($difficulty < 1) {
            throw new InvalidArgumentException("invalid pow difficulty $difficulty; should be at least 1");
        }

        $max = new BigInteger('18446744073709551616');
        [$quotient] = $max->divide(new BigInteger($difficulty));

        return str_pad($max->subtract($quotient)->toBytes(), 8, "\0", STR_PAD_LEFT);
    }

    private static function accepts(string $nonceBytes, Hash $powHash, string $target): bool
    {
        $digest = hash('sha3-256', $nonceBytes . $powHash->core, true);

        return strcmp(strrev(substr($digest, 0, 8)), $target) >= 0;
    }
}
