<?php

namespace DigitalSloth\ZnnPhp\Providers;

use DigitalSloth\ZnnPhp\Abi\Contracts\Sentinel as SentinelContract;
use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use DigitalSloth\ZnnPhp\Model\Embedded\RewardHistoryList;
use DigitalSloth\ZnnPhp\Model\Embedded\SentinelInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\SentinelInfoList;
use DigitalSloth\ZnnPhp\Model\Embedded\UncollectedReward;
use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

class Sentinel extends ProviderBase
{
    public const REGISTER_ZNN_AMOUNT = '500000000000';

    /**
     * This API call will return a list of all registered Sentinels.
     *
     * @param int $pageIndex
     * @param int $pageSize
     * @return SentinelInfoList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getAllActive(int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): SentinelInfoList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return SentinelInfoList::fromJson($this->request('embedded.sentinel.getAllActive', [$pageIndex, $pageSize]));
    }

    /**
     * This API call will return the Sentinel registered by an address.
     *
     * @param Address $owner
     * @return SentinelInfo|null
     * @throws HttpException|ApiException
     */
    public function getByOwner(Address $owner): ?SentinelInfo
    {
        $result = $this->request('embedded.sentinel.getByOwner', [$owner->toString()]);

        return $result === null ? null : SentinelInfo::fromJson($result);
    }

    /**
     * This API call will return the amount of QSR the address has deposited in order to create a Sentinel.
     *
     * @param Address $address
     * @return BigInteger
     * @throws HttpException|ApiException
     */
    public function getDepositedQsr(Address $address): BigInteger
    {
        return Model::parseAmount($this->request('embedded.sentinel.getDepositedQsr', [$address->toString()]));
    }

    /**
     * This API call will return the uncollected reward for the specified sentinel.
     *
     * @param Address $address
     * @return UncollectedReward
     * @throws HttpException|ApiException
     */
    public function getUncollectedReward(Address $address): UncollectedReward
    {
        return UncollectedReward::fromJson($this->request('embedded.sentinel.getUncollectedReward', [$address->toString()]));
    }

    /**
     * This API call will return reward information the specified sentinel for a specified range of pages.
     *
     * @param Address $address
     * @param int $pageIndex
     * @param int $pageSize
     * @return RewardHistoryList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getFrontierRewardByPage(Address $address, int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): RewardHistoryList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return RewardHistoryList::fromJson($this->request('embedded.sentinel.getFrontierRewardByPage', [$address->toString(), $pageIndex, $pageSize]));
    }

    /**
     * Builds the call that registers a sentinel.
     *
     * @return AccountBlockTemplate
     */
    public function register(): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::SENTINEL),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(self::REGISTER_ZNN_AMOUNT),
            (new SentinelContract())->encode('Register', []),
        );
    }

    /**
     * Builds the call that revokes a sentinel.
     *
     * @return AccountBlockTemplate
     */
    public function revoke(): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::SENTINEL),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new SentinelContract())->encode('Revoke', []),
        );
    }

    /**
     * Builds the call that collects sentinel rewards.
     *
     * @return AccountBlockTemplate
     */
    public function collectRewards(): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::SENTINEL),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new SentinelContract())->encode('CollectReward', []),
        );
    }

    /**
     * Builds the call that deposits QSR for sentinel registration.
     *
     * @param BigInteger $amount
     * @return AccountBlockTemplate
     */
    public function depositQsr(BigInteger $amount): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::SENTINEL),
            TokenStandard::parse(TokenStandard::QSR),
            $amount,
            (new SentinelContract())->encode('DepositQsr', []),
        );
    }

    /**
     * Builds the call that withdraws deposited QSR.
     *
     * @return AccountBlockTemplate
     */
    public function withdrawQsr(): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::SENTINEL),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new SentinelContract())->encode('WithdrawQsr', []),
        );
    }
}
