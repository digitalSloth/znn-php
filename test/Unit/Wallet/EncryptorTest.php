<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Wallet;

use DigitalSloth\ZnnPhp\Wallet\Encryptor;
use PHPUnit\Framework\TestCase;

class EncryptorTest extends TestCase
{
    /**
     * Test encryptor instance creation with setKey
     */
    public function testSetKey()
    {
        $key = random_bytes(32);
        $encryptor = Encryptor::setKey($key);

        $this->assertInstanceOf(Encryptor::class, $encryptor);
    }

    /**
     * Test encryptor with custom cipher
     */
    public function testSetKeyWithCustomCipher()
    {
        $key = random_bytes(32);
        $encryptor = Encryptor::setKey($key, 'aes-256-gcm');

        $this->assertInstanceOf(Encryptor::class, $encryptor);
    }

    /**
     * Test encryption produces expected format
     */
    public function testEncrypt()
    {
        $key = random_bytes(32);
        $plaintext = 'Test plaintext data';

        $encryptor = Encryptor::setKey($key);
        $result = $encryptor->encrypt($plaintext);

        $this->assertArrayHasKey('data', $result);
        $this->assertArrayHasKey('nonce', $result);
        $this->assertArrayHasKey('tag', $result);

        // Verify hex strings
        $this->assertTrue(ctype_xdigit($result['data']));
        $this->assertTrue(ctype_xdigit($result['nonce']));
        $this->assertTrue(ctype_xdigit($result['tag']));

        // Nonce should be exactly 24 hex chars (12 bytes)
        $this->assertEquals(24, strlen($result['nonce']));

        // Tag should be exactly 32 hex chars (16 bytes)
        $this->assertEquals(32, strlen($result['tag']));
    }

    /**
     * Test encryption and decryption roundtrip
     */
    public function testEncryptDecryptRoundtrip()
    {
        $key = random_bytes(32);
        $plaintext = 'Test plaintext data';

        $encryptor = Encryptor::setKey($key);
        $encrypted = $encryptor->encrypt($plaintext);

        $decrypted = $encryptor->decrypt(
            $encrypted['data'],
            $encrypted['nonce'],
            $encrypted['tag']
        );

        $this->assertEquals($plaintext, $decrypted);
    }

    /**
     * Test decryption with invalid tag throws exception
     */
    public function testDecryptWithInvalidTagThrowsException()
    {
        $this->expectException(\RuntimeException::class);

        $key = random_bytes(32);
        $plaintext = 'Test plaintext data';

        $encryptor = Encryptor::setKey($key);
        $encrypted = $encryptor->encrypt($plaintext);

        // Corrupt the tag
        $invalidTag = str_repeat('00', 16);

        $encryptor->decrypt(
            $encrypted['data'],
            $encrypted['nonce'],
            $invalidTag
        );
    }

    /**
     * Test decryption with invalid key throws exception
     */
    public function testDecryptWithInvalidKeyThrowsException()
    {
        $this->expectException(\RuntimeException::class);

        $key1 = random_bytes(32);
        $key2 = random_bytes(32);
        $plaintext = 'Test plaintext data';

        $encryptor1 = Encryptor::setKey($key1);
        $encrypted = $encryptor1->encrypt($plaintext);

        // Try to decrypt with a different key
        $encryptor2 = Encryptor::setKey($key2);

        $encryptor2->decrypt(
            $encrypted['data'],
            $encrypted['nonce'],
            $encrypted['tag']
        );
    }
}
