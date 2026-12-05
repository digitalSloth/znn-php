<?php

namespace DigitalSloth\ZnnPhp\Model\Nom;

use DigitalSloth\ZnnPhp\Model\Model;

final class TokenList extends Model
{
    /**
     * @param array<int, Token> $list
     */
    public function __construct(
        public readonly int $count,
        public readonly array $list,
    ) {}

    public static function fromJson(array $json): self
    {
        return new self(
            (int) $json['count'],
            array_map(fn (array $token) => Token::fromJson($token), $json['list'] ?? []),
        );
    }
}
