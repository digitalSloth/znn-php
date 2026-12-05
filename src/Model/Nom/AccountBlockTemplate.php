<?php

namespace DigitalSloth\ZnnPhp\Model\Nom;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\HashHeight;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use InvalidArgumentException;
use phpseclib3\Math\BigInteger;

class AccountBlockTemplate extends Model
{
    public const DEFAULT_CHAIN_IDENTIFIER = 1;

    public Hash $hash;
    public Hash $previousHash;
    public HashHeight $momentumAcknowledged;
    public Address $address;
    public Address $toAddress;
    public BigInteger $amount;
    public TokenStandard $tokenStandard;
    public Hash $fromBlockHash;

    public function __construct(
        public BlockType $blockType,
        public int $version = 1,
        public int $chainIdentifier = self::DEFAULT_CHAIN_IDENTIFIER,
        ?Hash $hash = null,
        ?Hash $previousHash = null,
        public int $height = 0,
        ?HashHeight $momentumAcknowledged = null,
        ?Address $address = null,
        ?Address $toAddress = null,
        ?BigInteger $amount = null,
        ?TokenStandard $tokenStandard = null,
        ?Hash $fromBlockHash = null,
        public string $data = '',
        public int $fusedPlasma = 0,
        public int $difficulty = 0,
        public string $nonce = '',
        public string $publicKey = '',
        public string $signature = '',
    ) {
        $this->hash = $hash ?? Hash::empty();
        $this->previousHash = $previousHash ?? Hash::empty();
        $this->momentumAcknowledged = $momentumAcknowledged ?? new HashHeight(Hash::empty(), 0);
        $this->address = $address ?? Address::parse(Address::EMPTY);
        $this->toAddress = $toAddress ?? Address::parse(Address::EMPTY);
        $this->amount = $amount ?? new BigInteger(0);
        $this->tokenStandard = $tokenStandard ?? TokenStandard::parse(TokenStandard::EMPTY);
        $this->fromBlockHash = $fromBlockHash ?? Hash::empty();
    }

    public static function send(Address $toAddress, TokenStandard $tokenStandard, BigInteger $amount): self
    {
        $block = new self(BlockType::UserSend);
        $block->toAddress = $toAddress;
        $block->tokenStandard = $tokenStandard;
        $block->amount = $amount;

        return $block;
    }

    public static function receive(Hash $fromBlockHash): self
    {
        $block = new self(BlockType::UserReceive);
        $block->fromBlockHash = $fromBlockHash;

        return $block;
    }

    public static function callContract(Address $toAddress, TokenStandard $tokenStandard, BigInteger $amount, string $data): self
    {
        $block = new self(BlockType::UserSend);
        $block->toAddress = $toAddress;
        $block->tokenStandard = $tokenStandard;
        $block->amount = $amount;
        $block->data = $data;

        return $block;
    }

    public static function fromJson(array $json): static
    {
        return new static(
            blockType: BlockType::from((int) $json['blockType']),
            version: (int) $json['version'],
            chainIdentifier: (int) $json['chainIdentifier'],
            hash: Hash::parse($json['hash']),
            previousHash: Hash::parse($json['previousHash']),
            height: (int) $json['height'],
            momentumAcknowledged: HashHeight::fromJson($json['momentumAcknowledged']),
            address: Address::parse($json['address']),
            toAddress: Address::parse($json['toAddress']),
            amount: self::parseAmount($json['amount']),
            tokenStandard: TokenStandard::parse($json['tokenStandard']),
            fromBlockHash: Hash::parse($json['fromBlockHash']),
            data: self::decodeBase64($json['data'] ?? null, 'data'),
            fusedPlasma: (int) $json['fusedPlasma'],
            difficulty: (int) $json['difficulty'],
            nonce: (string) $json['nonce'],
            publicKey: self::decodeBase64($json['publicKey'] ?? null, 'publicKey'),
            signature: self::decodeBase64($json['signature'] ?? null, 'signature'),
        );
    }

    public function toJson(): array
    {
        return [
            'version' => $this->version,
            'chainIdentifier' => $this->chainIdentifier,
            'blockType' => $this->blockType->value,
            'hash' => $this->hash->toString(),
            'previousHash' => $this->previousHash->toString(),
            'height' => $this->height,
            'momentumAcknowledged' => $this->momentumAcknowledged->toJson(),
            'address' => $this->address->toString(),
            'toAddress' => $this->toAddress->toString(),
            'amount' => $this->amount->toString(),
            'tokenStandard' => $this->tokenStandard->toString(),
            'fromBlockHash' => $this->fromBlockHash->toString(),
            'data' => base64_encode($this->data),
            'fusedPlasma' => $this->fusedPlasma,
            'difficulty' => $this->difficulty,
            'nonce' => $this->nonce,
            'publicKey' => base64_encode($this->publicKey),
            'signature' => base64_encode($this->signature),
        ];
    }

    public function computeHash(): Hash
    {
        $amount = $this->amount->toBytes();

        if ($this->amount->isNegative() || strlen($amount) > 32) {
            throw new InvalidArgumentException('invalid block amount ' . $this->amount->toString() . '; should fit in 32 unsigned bytes');
        }

        if (! preg_match('/^([0-9a-fA-F]{2}){0,8}\z/', $this->nonce)) {
            throw new InvalidArgumentException("invalid block nonce: {$this->nonce}; should be at most 16 hex characters");
        }

        return Hash::digest(
            pack('J', $this->version) . pack('J', $this->chainIdentifier) . pack('J', $this->blockType->value)
            . $this->previousHash->core . pack('J', $this->height) . $this->momentumAcknowledged->getBytes()
            . $this->address->core . $this->toAddress->core
            . str_pad($amount, 32, "\0", STR_PAD_LEFT)
            . $this->tokenStandard->core . $this->fromBlockHash->core
            . Hash::digest('')->core . Hash::digest($this->data)->core
            . pack('J', $this->fusedPlasma) . pack('J', $this->difficulty)
            . str_pad(hex2bin($this->nonce), 8, "\0", STR_PAD_LEFT)
        );
    }

    public function powHash(): Hash
    {
        return Hash::digest($this->address->core . $this->previousHash->core);
    }

    private static function decodeBase64(?string $value, string $field): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        $decoded = base64_decode($value, true);

        if ($decoded === false) {
            throw new InvalidArgumentException("invalid base64 for block $field: $value");
        }

        return $decoded;
    }
}
