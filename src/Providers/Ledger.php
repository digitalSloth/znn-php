<?php

namespace DigitalSloth\ZnnPhp\Providers;

use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlock;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockList;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Nom\AccountInfo;
use DigitalSloth\ZnnPhp\Model\Nom\DetailedMomentumList;
use DigitalSloth\ZnnPhp\Model\Nom\Momentum;
use DigitalSloth\ZnnPhp\Model\Nom\MomentumList;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;

class Ledger extends ProviderBase
{
    /**
     * This API call will publish a signed account block to the node.
     *
     * @param AccountBlockTemplate $block
     * @return AccountBlockTemplate
     * @throws HttpException|ApiException
     */
    public function publishRawTransaction(AccountBlockTemplate $block): AccountBlockTemplate
    {
        $method = 'ledger.publishRawTransaction';
        $params = [$block->toJson()];
        $result = $this->request($method, $params);

        if ($result !== null) {
            throw new ApiException('error publishing transaction: ' . json_encode($result), 0, $method, $params, $result);
        }

        return $block;
    }

    /**
     * This API call will return a list of all account blocks sent to this address that have not been included into a momentum so far.
     *
     * @param Address $address
     * @param int $pageIndex
     * @param int $pageSize
     * @return AccountBlockList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getUnconfirmedBlocksByAddress(Address $address, int $pageIndex = 0, int $pageSize = self::MEMORY_POOL_PAGE_SIZE): AccountBlockList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::MEMORY_POOL_PAGE_SIZE, 'pageSize');

        return AccountBlockList::fromJson(
            $this->request('ledger.getUnconfirmedBlocksByAddress', [$address->toString(), $pageIndex, $pageSize])
        );
    }

    /**
     * This API call will return a list of all account blocks sent to this address that currently don't have a corresponding receive account block
     *
     * @param Address $address
     * @param int $pageIndex
     * @param int $pageSize
     * @return AccountBlockList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getUnreceivedBlocksByAddress(Address $address, int $pageIndex = 0, int $pageSize = self::MEMORY_POOL_PAGE_SIZE): AccountBlockList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::MEMORY_POOL_PAGE_SIZE, 'pageSize');

        return AccountBlockList::fromJson(
            $this->request('ledger.getUnreceivedBlocksByAddress', [$address->toString(), $pageIndex, $pageSize])
        );
    }

    /**
     * This API call will return the latest account block of the account-chain with the specified address.
     *
     * @param Address $address
     * @return AccountBlock|null
     * @throws HttpException|ApiException
     */
    public function getFrontierAccountBlock(Address $address): ?AccountBlock
    {
        $result = $this->request('ledger.getFrontierAccountBlock', [$address->toString()]);

        return $result === null ? null : AccountBlock::fromJson($result);
    }

    /**
     * This API call will return information about the account block with the specified hash.
     *
     * @param Hash $hash
     * @return AccountBlock|null
     * @throws HttpException|ApiException
     */
    public function getAccountBlockByHash(Hash $hash): ?AccountBlock
    {
        $result = $this->request('ledger.getAccountBlockByHash', [$hash->toString()]);

        return $result === null ? null : AccountBlock::fromJson($result);
    }

    /**
     * This API call will return a list of account blocks for the account-chain with the specified address.
     *
     * @param Address $address
     * @param int $height
     * @param int $count
     * @return AccountBlockList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getAccountBlocksByHeight(Address $address, int $height = 1, int $count = self::RPC_MAX_PAGE_SIZE): AccountBlockList
    {
        $this->validateMin($height, 1, 'height');
        $this->validateMax($count, self::RPC_MAX_PAGE_SIZE, 'count');

        return AccountBlockList::fromJson(
            $this->request('ledger.getAccountBlocksByHeight', [$address->toString(), $height, $count])
        );
    }

    /**
     * This API call will return a list of account blocks for the account-chain with the specified address for a specified range of pages.
     *
     * @param Address $address
     * @param int $pageIndex
     * @param int $pageSize
     * @return AccountBlockList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getAccountBlocksByPage(Address $address, int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): AccountBlockList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return AccountBlockList::fromJson(
            $this->request('ledger.getAccountBlocksByPage', [$address->toString(), $pageIndex, $pageSize])
        );
    }

    /**
     * This API call will return information about the account-chain of the specified address.
     *
     * @param Address $address
     * @return AccountInfo|null
     * @throws HttpException|ApiException
     */
    public function getAccountInfoByAddress(Address $address): ?AccountInfo
    {
        $result = $this->request('ledger.getAccountInfoByAddress', [$address->toString()]);

        return $result === null ? null : AccountInfo::fromJson($result);
    }

    /**
     * This API call will return the latest momentum.
     *
     * @return Momentum
     * @throws HttpException|ApiException
     */
    public function getFrontierMomentum(): Momentum
    {
        return Momentum::fromJson($this->request('ledger.getFrontierMomentum'));
    }

    /**
     * This API call will return the momentum for the period before the specified time.
     *
     * @param int $time
     * @return Momentum|null
     * @throws HttpException|ApiException
     */
    public function getMomentumBeforeTime(int $time): ?Momentum
    {
        $result = $this->request('ledger.getMomentumBeforeTime', [$time]);

        return $result === null ? null : Momentum::fromJson($result);
    }

    /**
     * This API call will return the momentum with the specified hash.
     *
     * @param Hash $hash
     * @return Momentum|null
     * @throws HttpException|ApiException
     */
    public function getMomentumByHash(Hash $hash): ?Momentum
    {
        $result = $this->request('ledger.getMomentumByHash', [$hash->toString()]);

        return $result === null ? null : Momentum::fromJson($result);
    }

    /**
     * This API call will return a list of momentums from height to height + count.
     *
     * @param int $height
     * @param int $count
     * @return MomentumList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getMomentumsByHeight(int $height, int $count = self::RPC_MAX_PAGE_SIZE): MomentumList
    {
        $this->validateMin($height, 1, 'height');
        $this->validateMax($count, self::RPC_MAX_PAGE_SIZE, 'count');

        return MomentumList::fromJson($this->request('ledger.getMomentumsByHeight', [$height, $count]));
    }

    /**
     * This API call will return momentums by page.
     *
     * @param int $pageIndex
     * @param int $pageSize
     * @return MomentumList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getMomentumsByPage(int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): MomentumList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return MomentumList::fromJson($this->request('ledger.getMomentumsByPage', [$pageIndex, $pageSize]));
    }

    /**
     * This API call will return a list of momentums from height to height + count with information about the account blocks they contain.
     *
     * @param int $height
     * @param int $count
     * @return DetailedMomentumList|null
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getDetailedMomentumsByHeight(int $height = 1, int $count = self::RPC_MAX_PAGE_SIZE): ?DetailedMomentumList
    {
        $this->validateMin($height, 1, 'height');
        $this->validateMax($count, self::RPC_MAX_PAGE_SIZE, 'count');

        $result = $this->request('ledger.getDetailedMomentumsByHeight', [$height, $count]);

        return $result === null ? null : DetailedMomentumList::fromJson($result);
    }
}
