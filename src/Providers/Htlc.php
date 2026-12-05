<?php

namespace DigitalSloth\ZnnPhp\Providers;

use DigitalSloth\ZnnPhp\Abi\Contracts\Htlc as HtlcContract;
use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use DigitalSloth\ZnnPhp\Model\Embedded\HtlcInfo;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

class Htlc extends ProviderBase
{
    /**
     * This API call will return the HTLC with the specified id.
     *
     * @param Hash $id
     * @return HtlcInfo
     * @throws HttpException|ApiException
     */
    public function getById(Hash $id): HtlcInfo
    {
        return HtlcInfo::fromJson($this->request('embedded.htlc.getById', [$id->toString()]));
    }

    /**
     * This API call will return whether the address allows proxy unlocking of its HTLCs.
     *
     * @param Address $address
     * @return bool
     * @throws HttpException|ApiException
     */
    public function getProxyUnlockStatus(Address $address): bool
    {
        return (bool) $this->request('embedded.htlc.getProxyUnlockStatus', [$address->toString()]);
    }

    /**
     * Builds the call that creates a hash time lock. The hash lock is raw bytes.
     *
     * @param TokenStandard $token
     * @param BigInteger $amount
     * @param Address $hashLocked
     * @param int $expirationTime
     * @param int $hashType
     * @param int $keyMaxSize
     * @param string $hashLock
     * @return AccountBlockTemplate
     */
    public function create(TokenStandard $token, BigInteger $amount, Address $hashLocked, int $expirationTime, int $hashType, int $keyMaxSize, string $hashLock): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::HTLC),
            $token,
            $amount,
            (new HtlcContract())->encode('Create', [$hashLocked->toString(), $expirationTime, $hashType, $keyMaxSize, bin2hex($hashLock)]),
        );
    }

    /**
     * Builds the call that reclaims an expired hash time lock.
     *
     * @param Hash $id
     * @return AccountBlockTemplate
     */
    public function reclaim(Hash $id): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::HTLC),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new HtlcContract())->encode('Reclaim', ['0x' . $id->toString()]),
        );
    }

    /**
     * Builds the call that unlocks a hash time lock. The preimage is raw bytes.
     *
     * @param Hash $id
     * @param string $preimage
     * @return AccountBlockTemplate
     */
    public function unlock(Hash $id, string $preimage): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::HTLC),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new HtlcContract())->encode('Unlock', ['0x' . $id->toString(), bin2hex($preimage)]),
        );
    }

    /**
     * Builds the call that denies unlocks by other addresses.
     *
     * @return AccountBlockTemplate
     */
    public function denyProxyUnlock(): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::HTLC),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new HtlcContract())->encode('DenyProxyUnlock', []),
        );
    }

    /**
     * Builds the call that allows unlocks by other addresses.
     *
     * @return AccountBlockTemplate
     */
    public function allowProxyUnlock(): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::HTLC),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new HtlcContract())->encode('AllowProxyUnlock', []),
        );
    }
}
