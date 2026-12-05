<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Builders;

use DigitalSloth\ZnnPhp\Abi\Abi;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Nom\BlockType;
use DigitalSloth\ZnnPhp\Test\TestCase;
use phpseclib3\Math\BigInteger;

abstract class BuildersTestCase extends TestCase
{
    /**
     * Asserts the block is a user send to a contract whose data is the encoding of $method.
     *
     * @param list<mixed> $expectedArgs decoded form of the arguments
     */
    protected function assertContractCall(
        AccountBlockTemplate $block,
        string $toAddress,
        string $tokenStandard,
        string $amount,
        Abi $abi,
        string $method,
        array $expectedArgs,
    ): void {
        $this->assertSame(BlockType::UserSend, $block->blockType);
        $this->assertSame($toAddress, $block->toAddress->toString());
        $this->assertSame($tokenStandard, $block->tokenStandard->toString());
        $this->assertSame($amount, $block->amount->toString());
        $this->assertSame(hex2bin($abi->getMethodFingerprint($method)), substr($block->data, 0, 4));

        if ($expectedArgs === []) {
            $this->assertSame(4, strlen($block->data));

            return;
        }

        $this->assertSame($expectedArgs, self::stringifyAmounts($abi->decode($method, $block->data)));
    }

    private static function stringifyAmounts(mixed $value): mixed
    {
        if ($value instanceof BigInteger) {
            return $value->toString();
        }

        return is_array($value) ? array_map(self::stringifyAmounts(...), $value) : $value;
    }
}
