<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Wallet;

use DigitalSloth\ZnnPhp\Exceptions\Exception;
use DigitalSloth\ZnnPhp\Exceptions\KeyFileDecryptException;
use DigitalSloth\ZnnPhp\Test\TestCase;
use DigitalSloth\ZnnPhp\Wallet\KeyFile;
use DigitalSloth\ZnnPhp\Wallet\KeyStore;
use PHPUnit\Framework\Attributes\DataProvider;

class KeyFileTest extends TestCase
{
    private const ENTROPY_24 = '00e089c2d43064b3462ce24fc09099fe9fd2cf3657b6335462972baa911d31fc';
    private const ADDRESS_24 = 'z1qq9n7fpaqd8lpcljandzmx4xtku9w4ftwyg0mq';
    private const ENTROPY_12 = 'bbefd88e1ff3f673d24da98b51f04ee7';
    private const ADDRESS_12 = 'z1qrf825tea0hha086vjnn4dhpl5wsdcesktxh5x';

    public static function tsKeyfileProvider(): array
    {
        return [
            '24 word' => ['keyfile/ts-p1-24word.json', self::ENTROPY_24, self::ADDRESS_24],
            '12 word' => ['keyfile/ts-p1-12word.json', self::ENTROPY_12, self::ADDRESS_12],
        ];
    }

    public static function entropyProvider(): array
    {
        return [
            '24 word' => [self::ENTROPY_24, self::ADDRESS_24],
            '12 word' => [self::ENTROPY_12, self::ADDRESS_12],
        ];
    }

    public static function unsupportedParamsProvider(): array
    {
        return [
            'salt length' => [['salt' => '0x' . str_repeat('ab', 15)], 'salt length 15'],
            'hash length' => [['hashLength' => 64], 'hashLength 64'],
            'parallelism' => [['parallelism' => 2], 'parallelism 2'],
            'time cost high' => [['timeCost' => 17], 'timeCost 17'],
            'time cost zero' => [['timeCost' => 0], 'timeCost 0'],
            'memory cost high' => [['memoryCost' => 262145], 'memoryCost 262145'],
            'memory cost low' => [['memoryCost' => 7], 'memoryCost 7'],
            'time cost string' => [['timeCost' => '16'], 'timeCost must be an integer'],
        ];
    }

    #[DataProvider('tsKeyfileProvider')]
    public function testDecryptsTsKeyfile(string $path, string $entropy, string $address): void
    {
        $store = KeyFile::decrypt(json_encode($this->fixture($path)), 'password');

        $this->assertSame($entropy, $store->getEntropy());
        $this->assertSame($address, $store->baseAddress->toString());
    }

    #[DataProvider('entropyProvider')]
    public function testEncryptDecryptRoundTrip(string $entropy, string $address): void
    {
        $file = KeyFile::encrypt(KeyStore::fromEntropy($entropy), 'password');

        $store = KeyFile::decrypt(json_encode($file), 'password');

        $this->assertSame($entropy, $store->getEntropy());
        $this->assertSame($address, $store->baseAddress->toString());
    }

    public function testEncryptWritesTsFormat(): void
    {
        $file = KeyFile::encrypt(KeyStore::fromEntropy(self::ENTROPY_24), 'password');
        $params = $file['crypto']['argon2Params'];

        $this->assertSame(['salt', 'timeCost', 'memoryCost', 'hashLength', 'parallelism'], array_keys($params));
        $this->assertSame([1, 65536, 32, 1], [
            $params['timeCost'],
            $params['memoryCost'],
            $params['hashLength'],
            $params['parallelism'],
        ]);
        $this->assertMatchesRegularExpression('/\A0x[0-9a-f]{32}\z/', $params['salt']);
        $this->assertMatchesRegularExpression('/\A0x[0-9a-f]{24}\z/', $file['crypto']['nonce']);
        $this->assertMatchesRegularExpression('/\A0x[0-9a-f]{96}\z/', $file['crypto']['cipherData']);
        $this->assertSame('argon2.IDKey', $file['crypto']['kdf']);
        $this->assertSame('aes-256-gcm', $file['crypto']['cipherName']);
        $this->assertSame(1, $file['version']);
        $this->assertSame(self::ADDRESS_24, $file['baseAddress']);
    }

    public function testRejectsLegacyKeyfile(): void
    {
        $this->expectException(KeyFileDecryptException::class);
        $this->expectExceptionMessage('parallelism 4');

        KeyFile::decrypt(json_encode($this->fixture('keyfile/ts-legacy-24word.json')), 'password');
    }

    public function testWrongPasswordThrows(): void
    {
        $this->expectException(KeyFileDecryptException::class);
        $this->expectExceptionMessage('Wrong password or corrupt keyfile');

        KeyFile::decrypt(json_encode($this->fixture('keyfile/ts-p1-24word.json')), 'wrong-password');
    }

    public function testBaseAddressMismatchThrows(): void
    {
        $data = $this->fixture('keyfile/ts-p1-24word.json');
        $data['baseAddress'] = self::ADDRESS_12;

        $this->expectException(KeyFileDecryptException::class);
        $this->expectExceptionMessage('Invalid base address');

        KeyFile::decrypt(json_encode($data), 'password');
    }

    #[DataProvider('unsupportedParamsProvider')]
    public function testRejectsUnsupportedParamsBeforeKdf(array $overrides, string $message): void
    {
        $data = $this->fixture('keyfile/ts-p1-24word.json');
        $data['crypto']['argon2Params'] = array_merge(
            $data['crypto']['argon2Params'],
            ['timeCost' => 16, 'memoryCost' => 262144],
            $overrides
        );

        $start = hrtime(true);
        try {
            KeyFile::decrypt(json_encode($data), 'password');
            $this->fail('Expected KeyFileDecryptException');
        } catch (KeyFileDecryptException $e) {
            $elapsed = (hrtime(true) - $start) / 1e9;
            $this->assertStringContainsString($message, $e->getMessage());
            $this->assertLessThan(1, $elapsed);
        }
    }

    public function testRejectsMalformedJson(): void
    {
        $this->expectException(KeyFileDecryptException::class);
        $this->expectExceptionMessage('Invalid keyfile JSON');

        KeyFile::decrypt('not json', 'password');
    }

    public function testRejectsMissingNonce(): void
    {
        $data = $this->fixture('keyfile/ts-p1-24word.json');
        unset($data['crypto']['nonce']);

        $this->expectException(KeyFileDecryptException::class);
        $this->expectExceptionMessage('nonce');

        KeyFile::decrypt(json_encode($data), 'password');
    }

    public static function malformedFieldProvider(): array
    {
        return [
            'salt without prefix' => [['crypto', 'argon2Params', 'salt'], 'ab', 'salt'],
            'nonce without prefix' => [['crypto', 'nonce'], 'abcdefabcdefabcdefabcdef', 'nonce'],
            'nonce odd hex' => [['crypto', 'nonce'], '0xabc', 'nonce'],
            'nonce wrong length' => [['crypto', 'nonce'], '0x' . str_repeat('ab', 8), 'nonce'],
            'cipherData tag only' => [['crypto', 'cipherData'], '0x' . str_repeat('ab', 16), 'cipherData'],
            'cipherData not string' => [['crypto', 'cipherData'], 5, 'cipherData'],
            'timeCost float' => [['crypto', 'argon2Params', 'timeCost'], 1.5, 'timeCost must be an integer'],
        ];
    }

    #[DataProvider('malformedFieldProvider')]
    public function testRejectsMalformedFields(array $path, mixed $value, string $message): void
    {
        $data = $this->fixture('keyfile/ts-p1-24word.json');
        $data[$path[0]][$path[1]] = $path[1] === 'argon2Params'
            ? array_merge($data[$path[0]][$path[1]], [$path[2] => $value])
            : $value;

        $this->expectException(KeyFileDecryptException::class);
        $this->expectExceptionMessage($message);

        KeyFile::decrypt(json_encode($data), 'password');
    }

    #[DataProvider('nonObjectProvider')]
    public function testRejectsNonObjectJson(string $json): void
    {
        $this->expectException(KeyFileDecryptException::class);
        $this->expectExceptionMessage('Missing keyfile field: argon2Params');

        KeyFile::decrypt($json, 'password');
    }

    public static function nonObjectProvider(): array
    {
        return ['number' => ['42'], 'string' => ['"x"'], 'null' => ['null']];
    }

    public function testAcceptsUppercaseHex(): void
    {
        $data = $this->fixture('keyfile/ts-p1-24word.json');
        $data['crypto']['nonce'] = '0x' . strtoupper(substr($data['crypto']['nonce'], 2));
        $data['crypto']['cipherData'] = '0x' . strtoupper(substr($data['crypto']['cipherData'], 2));
        $data['crypto']['argon2Params']['salt'] = '0x' . strtoupper(substr($data['crypto']['argon2Params']['salt'], 2));

        $store = KeyFile::decrypt(json_encode($data), 'password');

        $this->assertSame(self::ENTROPY_24, $store->getEntropy());
    }

    public function testTamperedCiphertextThrows(): void
    {
        $data = $this->fixture('keyfile/ts-p1-24word.json');
        $hex = $data['crypto']['cipherData'];
        $data['crypto']['cipherData'] = substr($hex, 0, 2) . ($hex[2] === '0' ? '1' : '0') . substr($hex, 3);

        $this->expectException(KeyFileDecryptException::class);
        $this->expectExceptionMessage('Wrong password or corrupt keyfile');

        KeyFile::decrypt(json_encode($data), 'password');
    }

    public function testNullParamUsesFallback(): void
    {
        $data = $this->fixture('keyfile/ts-p1-24word.json');
        $data['crypto']['argon2Params']['parallelism'] = null;

        $this->expectException(KeyFileDecryptException::class);
        $this->expectExceptionMessage('parallelism 4');

        KeyFile::decrypt(json_encode($data), 'password');
    }

    public function testExceptionExtendsSdkException(): void
    {
        $this->assertInstanceOf(Exception::class, new KeyFileDecryptException());
    }
}
