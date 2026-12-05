<?php

namespace DigitalSloth\ZnnPhp\Test\Unit;

use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Pow;
use DigitalSloth\ZnnPhp\Test\TestCase;

class PowTest extends TestCase
{
    public function testFixtureNonceIsValid(): void
    {
        $block = AccountBlockTemplate::fromJson($this->fixture('blocks/user-send-pow.json'));

        $this->assertGreaterThan(0, $block->difficulty);
        $this->assertTrue(Pow::isValid($block->powHash(), $block->nonce, $block->difficulty));
    }

    public function testFixtureNonceFailsHigherDifficultyAndOtherNonce(): void
    {
        $block = AccountBlockTemplate::fromJson($this->fixture('blocks/user-send-pow.json'));

        $this->assertFalse(Pow::isValid($block->powHash(), '0000000000000000', $block->difficulty));
        $this->assertFalse(Pow::isValid($block->powHash(), $block->nonce, PHP_INT_MAX));
    }

    public function testGenerateProducesValidNonce(): void
    {
        $hash = Hash::digest('x');
        $nonce = Pow::generate($hash, 1000);

        $this->assertMatchesRegularExpression('/^[0-9a-f]{16}$/', $nonce);
        $this->assertTrue(Pow::isValid($hash, $nonce, 1000));
    }

    public function testDifficultyOneAcceptsAnyNonce(): void
    {
        $this->assertTrue(Pow::isValid(Hash::digest('x'), '0000000000000000', 1));
    }

    public function testDifficultyZeroThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Pow::isValid(Hash::digest('x'), '0000000000000000', 0);
    }

    public function testGenerateThrowsForDifficultyZero(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Pow::generate(Hash::digest('x'), 0);
    }

    public function testMalformedNonceIsInvalid(): void
    {
        $hash = Hash::digest('x');

        $this->assertFalse(Pow::isValid($hash, '000000000000000', 1));
        $this->assertFalse(Pow::isValid($hash, 'zzzzzzzzzzzzzzzz', 1));
        $this->assertFalse(Pow::isValid($hash, "0000000000000000\n", 1));
    }
}
