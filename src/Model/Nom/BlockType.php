<?php

namespace DigitalSloth\ZnnPhp\Model\Nom;

enum BlockType: int
{
    case Unknown = 0;
    case GenesisReceive = 1;
    case UserSend = 2;
    case UserReceive = 3;
    case ContractSend = 4;
    case ContractReceive = 5;

    public function isSend(): bool
    {
        return $this === self::UserSend || $this === self::ContractSend;
    }

    public function isReceive(): bool
    {
        return $this === self::GenesisReceive
            || $this === self::UserReceive
            || $this === self::ContractReceive;
    }
}
