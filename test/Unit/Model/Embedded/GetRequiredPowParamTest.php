<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Model\Embedded;

use DigitalSloth\ZnnPhp\Model\Embedded\GetRequiredPowParam;
use DigitalSloth\ZnnPhp\Model\Nom\BlockType;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Test\TestCase;

class GetRequiredPowParamTest extends TestCase
{
    private const FROM = 'z1qp930kvkrpreke27mqf9nvedpn0cfd5f6qmr8y';
    private const TO = 'z1qzlaadsmar8pm0rdfwkctvxc8n2g5gaadxvmqj';

    public function testUserReceiveTargetsOwnAddress(): void
    {
        $param = new GetRequiredPowParam(Address::parse(self::FROM), BlockType::UserReceive, Address::parse(self::TO));

        $this->assertSame(self::FROM, $param->toAddress->toString());
    }

    public function testUserSendJsonEncodesDataAsBase64(): void
    {
        $param = new GetRequiredPowParam(
            Address::parse(self::FROM),
            BlockType::UserSend,
            Address::parse(self::TO),
            "\x00\xff\x80abc"
        );

        $this->assertSame([
            'address' => self::FROM,
            'blockType' => 2,
            'toAddress' => self::TO,
            'data' => base64_encode("\x00\xff\x80abc"),
        ], $param->toJson());
    }

    public function testNullToAddressIsOmitted(): void
    {
        $param = new GetRequiredPowParam(Address::parse(self::FROM), BlockType::UserSend);

        $this->assertArrayNotHasKey('toAddress', $param->toJson());
    }

    public function testFromJsonInvertsToJson(): void
    {
        $param = new GetRequiredPowParam(
            Address::parse(self::FROM),
            BlockType::UserSend,
            Address::parse(self::TO),
            "\x00\xff\x80abc"
        );

        $this->assertSame($param->toJson(), GetRequiredPowParam::fromJson($param->toJson())->toJson());
    }
}
