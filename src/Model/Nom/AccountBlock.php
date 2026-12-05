<?php

namespace DigitalSloth\ZnnPhp\Model\Nom;

use DigitalSloth\ZnnPhp\Model\Primitives\Hash;

class AccountBlock extends AccountBlockTemplate
{
    public ?Token $token = null;
    public array $descendantBlocks = [];
    public int $basePlasma = 0;
    public int $usedPlasma = 0;
    public Hash $changesHash;
    public ?AccountBlockConfirmationDetail $confirmationDetail = null;
    public ?AccountBlock $pairedAccountBlock = null;

    public function __construct(mixed ...$args)
    {
        parent::__construct(...$args);
        $this->changesHash = Hash::empty();
    }

    public static function fromJson(array $json): static
    {
        $block = parent::fromJson($json);

        $block->token = isset($json['token']) ? Token::fromJson($json['token']) : null;
        $block->descendantBlocks = array_map(
            fn (array $descendant) => self::fromJson($descendant),
            $json['descendantBlocks'] ?? []
        );
        $block->basePlasma = (int) ($json['basePlasma'] ?? 0);
        $block->usedPlasma = (int) ($json['usedPlasma'] ?? 0);
        $block->changesHash = empty($json['changesHash']) ? Hash::empty() : Hash::parse($json['changesHash']);
        $block->confirmationDetail = isset($json['confirmationDetail'])
            ? AccountBlockConfirmationDetail::fromJson($json['confirmationDetail'])
            : null;
        $block->pairedAccountBlock = isset($json['pairedAccountBlock'])
            ? self::fromJson($json['pairedAccountBlock'])
            : null;

        return $block;
    }

    public function toJson(): array
    {
        return [
            ...parent::toJson(),
            'token' => $this->token?->toJson(),
            'descendantBlocks' => array_map(fn (self $block) => $block->toJson(), $this->descendantBlocks),
            'basePlasma' => $this->basePlasma,
            'usedPlasma' => $this->usedPlasma,
            'changesHash' => $this->changesHash->toString(),
            'confirmationDetail' => $this->confirmationDetail?->toJson(),
            'pairedAccountBlock' => $this->pairedAccountBlock?->toJson(),
        ];
    }
}
