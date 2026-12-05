<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Nom\BlockType;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use InvalidArgumentException;

final class GetRequiredPowParam extends Model
{
    public readonly ?Address $toAddress;

    public function __construct(
        public readonly Address $address,
        public readonly BlockType $blockType,
        ?Address $toAddress = null,
        public readonly string $data = '',
    ) {
        $this->toAddress = $blockType === BlockType::UserReceive ? $address : $toAddress;
    }

    public static function fromJson(array $json): self
    {
        $data = base64_decode($json['data'] ?? '', true);

        if ($data === false) {
            throw new InvalidArgumentException("invalid base64 for pow param data: {$json['data']}");
        }

        return new self(
            Address::parse($json['address']),
            BlockType::from((int) $json['blockType']),
            isset($json['toAddress']) ? Address::parse($json['toAddress']) : null,
            $data,
        );
    }

    public function toJson(): array
    {
        $json = [
            'address' => $this->address->toString(),
            'blockType' => $this->blockType->value,
        ];

        if ($this->toAddress !== null) {
            $json['toAddress'] = $this->toAddress->toString();
        }

        $json['data'] = base64_encode($this->data);

        return $json;
    }
}
