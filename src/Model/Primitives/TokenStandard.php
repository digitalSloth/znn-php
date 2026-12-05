<?php

namespace DigitalSloth\ZnnPhp\Model\Primitives;

use BitWasp\Bech32\Exception\Bech32Exception;
use InvalidArgumentException;
use Stringable;
use function BitWasp\Bech32\convertBits;
use function BitWasp\Bech32\decode;
use function BitWasp\Bech32\encode;

final readonly class TokenStandard implements Stringable
{
    public const PREFIX = 'zts';
    public const CORE_SIZE = 10;
    public const ZNN = 'zts1znnxxxxxxxxxxxxx9z4ulx';
    public const QSR = 'zts1qsrxxxxxxxxxxxxxmrhjll';
    public const EMPTY = 'zts1qqqqqqqqqqqqqqqqtq587y';

    public function __construct(public string $core)
    {
        if (strlen($core) !== self::CORE_SIZE) {
            throw new InvalidArgumentException(
                'invalid zts core length ' . strlen($core) . '; should be ' . self::CORE_SIZE
            );
        }
    }

    public static function parse(string $zts): self
    {
        try {
            [$prefix, $words] = decode($zts);
            $bytes = convertBits($words, count($words), 5, 8, false);
        } catch (Bech32Exception $e) {
            throw new InvalidArgumentException("invalid bech32 encoding for zts: $zts", 0, $e);
        }

        if ($prefix !== self::PREFIX) {
            throw new InvalidArgumentException("invalid prefix '$prefix' for zts: $zts; should be '" . self::PREFIX . "'");
        }

        if (count($bytes) !== self::CORE_SIZE) {
            throw new InvalidArgumentException(
                'invalid length ' . count($bytes) . " for zts: $zts; should be " . self::CORE_SIZE
            );
        }

        return new self(pack('C*', ...$bytes));
    }

    public static function fromCore(string $core): self
    {
        return new self($core);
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
