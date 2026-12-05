<?php

namespace DigitalSloth\ZnnPhp\Model\Primitives;

use BitWasp\Bech32\Exception\Bech32Exception;
use InvalidArgumentException;
use Stringable;
use function BitWasp\Bech32\convertBits;
use function BitWasp\Bech32\decode;
use function BitWasp\Bech32\encode;

final readonly class Address implements Stringable
{
    public const PREFIX = 'z';
    public const CORE_SIZE = 20;
    public const EMPTY = 'z1qqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqsggv2f';
    public const PLASMA = 'z1qxemdeddedxplasmaxxxxxxxxxxxxxxxxsctrp';
    public const PILLAR = 'z1qxemdeddedxpyllarxxxxxxxxxxxxxxxsy3fmg';
    public const TOKEN = 'z1qxemdeddedxt0kenxxxxxxxxxxxxxxxxh9amk0';
    public const SENTINEL = 'z1qxemdeddedxsentynelxxxxxxxxxxxxxwy0r2r';
    public const SWAP = 'z1qxemdeddedxswapxxxxxxxxxxxxxxxxxxl4yww';
    public const STAKE = 'z1qxemdeddedxstakexxxxxxxxxxxxxxxxjv8v62';
    public const LIQUIDITY = 'z1qxemdeddedxlyquydytyxxxxxxxxxxxxflaaae';
    public const SPORK = 'z1qxemdeddedxsp0rkxxxxxxxxxxxxxxxx956u48';
    public const ACCELERATOR = 'z1qxemdeddedxaccelerat0rxxxxxxxxxxp4tk22';
    public const BRIDGE = 'z1qxemdeddedxdrydgexxxxxxxxxxxxxxxmqgr0d';
    public const HTLC = 'z1qxemdeddedxhtlcxxxxxxxxxxxxxxxxxygecvw';

    public function __construct(public string $core)
    {
        if (strlen($core) !== self::CORE_SIZE) {
            throw new InvalidArgumentException(
                'invalid address core length ' . strlen($core) . '; should be ' . self::CORE_SIZE
            );
        }
    }

    public static function parse(string $address): self
    {
        try {
            [$prefix, $words] = decode($address);
            $bytes = convertBits($words, count($words), 5, 8, false);
        } catch (Bech32Exception $e) {
            throw new InvalidArgumentException("invalid bech32 encoding for address: $address", 0, $e);
        }

        if ($prefix !== self::PREFIX) {
            throw new InvalidArgumentException("invalid prefix '$prefix' for address: $address; should be '" . self::PREFIX . "'");
        }

        if (count($bytes) !== self::CORE_SIZE) {
            throw new InvalidArgumentException(
                'invalid length ' . count($bytes) . " for address: $address; should be " . self::CORE_SIZE
            );
        }

        return new self(pack('C*', ...$bytes));
    }

    public static function fromPublicKey(string $publicKey): self
    {
        return new self("\x00" . substr(hash('sha3-256', $publicKey, true), 0, 19));
    }

    public function getBytes(): string
    {
        return $this->core;
    }

    public function toString(): string
    {
        return encode(self::PREFIX, convertBits(array_values(unpack('C*', $this->core)), self::CORE_SIZE, 8, 5));
    }

    public function __toString(): string
    {
        return $this->toString();
    }

    public function equals(self $other): bool
    {
        return $this->core === $other->core;
    }
}
