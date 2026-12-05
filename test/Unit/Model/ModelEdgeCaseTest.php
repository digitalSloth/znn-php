<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Model;

use DigitalSloth\ZnnPhp\Model\Embedded\FusionEntryList;
use DigitalSloth\ZnnPhp\Model\Embedded\PillarInfoList;
use DigitalSloth\ZnnPhp\Model\Embedded\PlasmaInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\SentinelInfoList;
use DigitalSloth\ZnnPhp\Model\Embedded\SwapAssetList;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockList;
use DigitalSloth\ZnnPhp\Model\Nom\BalanceInfoListItem;
use DigitalSloth\ZnnPhp\Model\Nom\DetailedMomentumList;
use DigitalSloth\ZnnPhp\Model\Nom\Momentum;
use DigitalSloth\ZnnPhp\Model\Nom\MomentumList;
use DigitalSloth\ZnnPhp\Model\Nom\TokenList;
use DigitalSloth\ZnnPhp\Test\TestCase;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;

class ModelEdgeCaseTest extends TestCase
{
    public static function nullListProvider(): array
    {
        return [
            'AccountBlockList' => [AccountBlockList::class, ['count' => 0, 'more' => false, 'list' => null], 'list'],
            'MomentumList' => [MomentumList::class, ['count' => 0, 'list' => null], 'list'],
            'TokenList' => [TokenList::class, ['count' => 0, 'list' => null], 'list'],
            'FusionEntryList' => [FusionEntryList::class, ['count' => 0, 'list' => null, 'qsrAmount' => '0'], 'list'],
            'PillarInfoList' => [PillarInfoList::class, ['count' => 0, 'list' => null], 'list'],
            'SentinelInfoList' => [SentinelInfoList::class, ['count' => 0, 'list' => null], 'list'],
            'DetailedMomentumList' => [DetailedMomentumList::class, ['count' => 0, 'list' => null], 'list'],
        ];
    }

    #[DataProvider('nullListProvider')]
    public function testNullListMapsToEmptyArray(string $class, array $json, string $property): void
    {
        $model = $class::fromJson($json);

        $this->assertSame([], $model->$property);
        $this->assertSame([], $model->toJson()[$property]);
    }

    public function testEmptyListRoundTrips(): void
    {
        $json = ['count' => 0, 'list' => []];

        $this->assertJsonRoundTrip($json, TokenList::fromJson($json)->toJson());
    }

    public function testEmptySwapAssetListRoundTrips(): void
    {
        $this->assertSame([], SwapAssetList::fromJson([])->toJson());
    }

    public function testMissingRequiredFieldFails(): void
    {
        $json = $this->fixture('rpc/embedded.plasma.get.json')['result'];
        unset($json['maxPlasma']);

        $this->expectException(\Throwable::class);

        // Undefined array key is a warning; PHPUnit raises it as an exception only when configured, so force it.
        set_error_handler(function (int $no, string $str): never {
            throw new \ErrorException($str, 0, $no);
        });

        try {
            PlasmaInfo::fromJson($json);
        } finally {
            restore_error_handler();
        }
    }

    public function testMalformedAddressThrows(): void
    {
        $json = $this->fixture('rpc/embedded.pillar.getByName.json')['result'];
        $json['ownerAddress'] = 'not-an-address';

        $this->expectException(InvalidArgumentException::class);

        \DigitalSloth\ZnnPhp\Model\Embedded\PillarInfo::fromJson($json);
    }

    public function testMalformedHashThrows(): void
    {
        $json = $this->fixture('rpc/ledger.getFrontierMomentum.json')['result'];
        $json['hash'] = 'zz';

        $this->expectException(InvalidArgumentException::class);

        \DigitalSloth\ZnnPhp\Model\Nom\Momentum::fromJson($json);
    }

    public function testNumericStringAndIntegerAmountsAgree(): void
    {
        $json = $this->fixture('rpc/embedded.plasma.get.json')['result'];
        $asString = PlasmaInfo::fromJson(['qsrAmount' => '12345'] + $json);
        $asInt = PlasmaInfo::fromJson(['qsrAmount' => 12345] + $json);

        $this->assertSame($asString->toJson()['qsrAmount'], $asInt->toJson()['qsrAmount']);
    }

    public static function invalidAmountProvider(): array
    {
        return [
            'non-numeric string' => ['abc'],
            'trailing garbage' => ['12abc'],
            'empty string' => [''],
            'float' => [1.0E+25],
            'exponent string' => ['1.0E+25'],
            'null' => [null],
        ];
    }

    #[DataProvider('invalidAmountProvider')]
    public function testMalformedAmountThrows(mixed $amount): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('invalid amount');

        BalanceInfoListItem::fromJson([
            'token' => [
                'name' => 'ZNN', 'symbol' => 'ZNN', 'domain' => 'zenon.network', 'totalSupply' => '1', 'decimals' => 8,
                'owner' => 'z1qqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqsggv2f', 'tokenStandard' => 'zts1znnxxxxxxxxxxxxx9z4ulx',
                'maxSupply' => '1', 'isBurnable' => true, 'isMintable' => true, 'isUtility' => true,
            ],
            'balance' => $amount,
        ]);
    }

    public function testMomentumRejectsInvalidBase64Data(): void
    {
        $json = $this->fixture('rpc/ledger.getMomentumsByHeight.genesis.json')['result']['list'][0];
        $json['data'] = 'not base64!';

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('invalid base64 for momentum data');

        Momentum::fromJson($json);
    }
}
