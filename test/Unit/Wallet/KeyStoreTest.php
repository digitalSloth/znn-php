<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Wallet;

use DigitalSloth\ZnnPhp\Test\TestCase;
use DigitalSloth\ZnnPhp\Wallet\KeyStore;

class KeyStoreTest extends TestCase
{
    public function testCreateKeyStoreFrom24Mnemonic(): void
    {
        $mnemonic = "abstract affair idle position alien fluid board ordinary exist afraid chapter wood wood guide sun walnut crew perfect place firm poverty model side million";
        $keyStore = KeyStore::fromMnemonic($mnemonic);

        $this->assertEquals('z1qq9n7fpaqd8lpcljandzmx4xtku9w4ftwyg0mq', $keyStore->baseAddress->toString());
        $this->assertEquals('00e089c2d43064b3462ce24fc09099fe9fd2cf3657b6335462972baa911d31fc', $keyStore->getEntropy());
    }

    public function testCreateKeyStoreFrom24EntropyMnemonic(): void
    {
        $entropy = "00e089c2d43064b3462ce24fc09099fe9fd2cf3657b6335462972baa911d31fc";
        $keyStore = KeyStore::fromEntropy($entropy);

        $this->assertEquals('z1qq9n7fpaqd8lpcljandzmx4xtku9w4ftwyg0mq', $keyStore->baseAddress->toString());
        $this->assertEquals('abstract affair idle position alien fluid board ordinary exist afraid chapter wood wood guide sun walnut crew perfect place firm poverty model side million', $keyStore->getMnemonic());
    }

    public function testCreateKeyStoreFrom12Mnemonic(): void
    {
        $mnemonic = "room learn castle divide disorder delay empty release mercy moon beauty solar";
        $keyStore = KeyStore::fromMnemonic($mnemonic);

        $this->assertEquals('z1qrf825tea0hha086vjnn4dhpl5wsdcesktxh5x', $keyStore->baseAddress->toString());
        $this->assertEquals('bbefd88e1ff3f673d24da98b51f04ee7', $keyStore->getEntropy());
    }

    public function testCreateKeyStoreFrom12EntropyMnemonic(): void
    {
        $entropy = "bbefd88e1ff3f673d24da98b51f04ee7";
        $keyStore = KeyStore::fromEntropy($entropy);

        $this->assertEquals('z1qrf825tea0hha086vjnn4dhpl5wsdcesktxh5x', $keyStore->baseAddress->toString());
        $this->assertEquals('room learn castle divide disorder delay empty release mercy moon beauty solar', $keyStore->getMnemonic());
    }

    public function testDerivesIndex1Correctly(): void
    {
        $mnemonic = "abstract affair idle position alien fluid board ordinary exist afraid chapter wood wood guide sun walnut crew perfect place firm poverty model side million";
        $keyStore = KeyStore::fromMnemonic($mnemonic);

        $this->assertEquals('z1qq6eg8n43g032hanpsfp02qcdmv7zfj3y2lt5d', $keyStore->getKeyPair(1)->getAddress()->toString());
    }

    public function testDerivesIndex70000Correctly(): void
    {
        $mnemonic = "abstract affair idle position alien fluid board ordinary exist afraid chapter wood wood guide sun walnut crew perfect place firm poverty model side million";
        $keyStore = KeyStore::fromMnemonic($mnemonic);

        $this->assertEquals('z1qrcp90g99k5yal3p28w7kx90dmqsgr8n7llzv4', $keyStore->getKeyPair(70000)->getAddress()->toString());
    }
}
