<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Formatters;

use DigitalSloth\ZnnPhp\Formatters\FormatterInterface;
use DigitalSloth\ZnnPhp\Formatters\IntegerFormatter;
use DigitalSloth\ZnnPhp\Test\TestCase;

class IntegerFormatterTest extends TestCase
{
    /**
     * formatter
     *
     * @var FormatterInterface
     */
    protected FormatterInterface $formatter;

    /**
     * setUp
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->formatter = new IntegerFormatter;
    }

    /**
     * testFormat
     *
     * @return void
     */
    public function testFormat(): void
    {
        $formatter = $this->formatter;

        $hex = $formatter->format('1');
        $this->assertEquals($hex, implode('', array_fill(0, 63, '0')) . '1');

        $hex = $formatter->format('-1');
        $this->assertEquals($hex, implode('', array_fill(0, 64, 'f')));

        $hex = $formatter->format('ae');
        $this->assertEquals($hex, implode('', array_fill(0, 62, '0')) . 'ae');

        $hex = $formatter->format('1', 20);
        $this->assertEquals($hex, implode('', array_fill(0, 19, '0')) . '1');

        $hex = $formatter->format(48);
        $this->assertEquals($hex, implode('', array_fill(0, 62, '0')) . '30');

        $hex = $formatter->format('48');
        $this->assertEquals($hex, implode('', array_fill(0, 62, '0')) . '30');

        $hex = $formatter->format('255');
        $this->assertEquals($hex, implode('', array_fill(0, 62, '0')) . 'ff');

        $hex = $formatter->format('-128');
        $this->assertEquals($hex, implode('', array_fill(0, 62, 'f')) . '80');

        $hex = $formatter->format('0xf0');
        $this->assertEquals($hex, implode('', array_fill(0, 62, '0')) . 'f0');
    }

    /**
     * testFormatPadsPositiveValuesWithZeros
     *
     * @return void
     */
    public function testFormatPadsPositiveValuesWithZeros(): void
    {
        $this->assertSame(str_repeat('0', 64), $this->formatter->format('0'));
        $this->assertSame(str_repeat('0', 56) . 'f0000000', $this->formatter->format('4026531840'));
        $this->assertSame(str_repeat('0', 62) . 'f0', $this->formatter->format('240'));
    }

    /**
     * testFormatMaxUint256
     *
     * @return void
     */
    public function testFormatMaxUint256(): void
    {
        $max = '115792089237316195423570985008687907853269984665640564039457584007913129639935';

        $this->assertSame(str_repeat('f', 64), $this->formatter->format($max));
    }
}
