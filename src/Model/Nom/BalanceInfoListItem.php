<?php

namespace DigitalSloth\ZnnPhp\Model\Nom;

use DigitalSloth\ZnnPhp\Model\Model;
use phpseclib3\Math\BigInteger;

final class BalanceInfoListItem extends Model
{
    public function __construct(
        public readonly Token $token,
        public readonly BigInteger $balance,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(Token::fromJson($json['token']), self::parseAmount($json['balance']));
    }
}
