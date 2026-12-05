<?php

namespace DigitalSloth\ZnnPhp\Model\Nom;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;

final class AccountInfo extends Model
{
    /**
     * @param array<string, BalanceInfoListItem> $balanceInfoMap
     */
    public function __construct(
        public readonly Address $address,
        public readonly int $blockCount,
        public readonly array $balanceInfoMap,
    ) {}

    public static function fromJson(array $json): self
    {
        $height = (int) $json['accountHeight'];
        $map = [];

        if ($height > 0) {
            foreach ($json['balanceInfoMap'] ?? [] as $key => $item) {
                $map[$key] = BalanceInfoListItem::fromJson($item);
            }
        }

        return new self(Address::parse($json['address']), $height, $map);
    }

    public function toJson(): array
    {
        return [
            'address' => $this->address->toString(),
            'accountHeight' => $this->blockCount,
            'balanceInfoMap' => array_map(fn (BalanceInfoListItem $item) => $item->toJson(), $this->balanceInfoMap),
        ];
    }
}
