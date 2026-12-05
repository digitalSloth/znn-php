<?php

namespace DigitalSloth\ZnnPhp\Providers;

use DigitalSloth\ZnnPhp\Abi\Contracts\Spork as SporkContract;
use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use DigitalSloth\ZnnPhp\Model\Embedded\SporkList;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

class Spork extends ProviderBase
{
    /**
     * This API call will return the list of sporks.
     *
     * @param int $pageIndex
     * @param int $pageSize
     * @return SporkList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getAll(int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): SporkList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return SporkList::fromJson($this->request('embedded.spork.getAll', [$pageIndex, $pageSize]));
    }

    /**
     * Builds the call that creates a spork.
     *
     * @param string $name
     * @param string $description
     * @return AccountBlockTemplate
     */
    public function createSpork(string $name, string $description): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::SPORK),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new SporkContract())->encode('CreateSpork', [$name, $description]),
        );
    }

    /**
     * Builds the call that activates a spork.
     *
     * @param Hash $id
     * @return AccountBlockTemplate
     */
    public function activateSpork(Hash $id): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::SPORK),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new SporkContract())->encode('ActivateSpork', ['0x' . $id->toString()]),
        );
    }
}
