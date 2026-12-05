<?php

namespace DigitalSloth\ZnnPhp\Providers;

use DigitalSloth\ZnnPhp\Abi\Contracts\Plasma as PlasmaContract;
use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use DigitalSloth\ZnnPhp\Model\Embedded\FusionEntryList;
use DigitalSloth\ZnnPhp\Model\Embedded\GetRequiredPowParam;
use DigitalSloth\ZnnPhp\Model\Embedded\GetRequiredPowResponse;
use DigitalSloth\ZnnPhp\Model\Embedded\PlasmaInfo;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

class Plasma extends ProviderBase
{
    /**
     * This API call will return plasma information about an address.
     *
     * @param Address $address
     * @return PlasmaInfo
     * @throws HttpException|ApiException
     */
    public function get(Address $address): PlasmaInfo
    {
        return PlasmaInfo::fromJson($this->request('embedded.plasma.get', [$address->toString()]));
    }

    /**
     * This API call will return the list of all plasma fusion entries.
     *
     * @param Address $address
     * @param int $pageIndex
     * @param int $pageSize
     * @return FusionEntryList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getEntriesByAddress(Address $address, int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): FusionEntryList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return FusionEntryList::fromJson(
            $this->request('embedded.plasma.getEntriesByAddress', [$address->toString(), $pageIndex, $pageSize])
        );
    }

    /**
     * This API call will return the plasma and difficulty required to publish an account block.
     *
     * @param GetRequiredPowParam $param
     * @return GetRequiredPowResponse
     * @throws HttpException|ApiException
     */
    public function getRequiredPoWForAccountBlock(GetRequiredPowParam $param): GetRequiredPowResponse
    {
        return GetRequiredPowResponse::fromJson(
            $this->request('embedded.plasma.getRequiredPoWForAccountBlock', [$param->toJson()])
        );
    }

    /**
     * Builds the call that fuses QSR into plasma for the beneficiary.
     *
     * @param Address $beneficiary
     * @param BigInteger $amount
     * @return AccountBlockTemplate
     */
    public function fuse(Address $beneficiary, BigInteger $amount): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::PLASMA),
            TokenStandard::parse(TokenStandard::QSR),
            $amount,
            (new PlasmaContract())->encode('Fuse', [$beneficiary->toString()]),
        );
    }

    /**
     * Builds the call that cancels a plasma fusion entry.
     *
     * @param Hash $id
     * @return AccountBlockTemplate
     */
    public function cancel(Hash $id): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::PLASMA),
            TokenStandard::parse(TokenStandard::QSR),
            new BigInteger(0),
            (new PlasmaContract())->encode('CancelFuse', ['0x' . $id->toString()]),
        );
    }
}
