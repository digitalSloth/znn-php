<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Model;

use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Nom\BlockType;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\HashHeight;
use DigitalSloth\ZnnPhp\Test\TestCase;
use phpseclib3\Math\BigInteger;

class ModelTest extends TestCase
{
    public function testToJsonSerialisesEachValueKind(): void
    {
        $inner = new class extends Model {
            public int $one = 1;
        };

        $model = new class($inner) extends Model {
            public Address $address;
            public BigInteger $amount;
            public BlockType $type = BlockType::UserSend;
            public HashHeight $hashHeight;
            public array $hashes;
            public ?string $nothing = null;
            public int $number = 7;

            public function __construct(public Model $nested)
            {
                $this->address = Address::parse(Address::PILLAR);
                $this->amount = new BigInteger('12345678901234567890');
                $this->hashHeight = new HashHeight(Hash::empty(), 3);
                $this->hashes = [Hash::empty(), Hash::digest('x')];
            }
        };

        $this->assertSame([
            'address' => Address::PILLAR,
            'amount' => '12345678901234567890',
            'type' => 2,
            'hashHeight' => ['hash' => Hash::empty()->toString(), 'height' => 3],
            'hashes' => [Hash::empty()->toString(), Hash::digest('x')->toString()],
            'nothing' => null,
            'number' => 7,
            'nested' => ['one' => 1],
        ], $model->toJson());
    }
}
