<?php

namespace DigitalSloth\ZnnPhp\Providers;

use DigitalSloth\ZnnPhp\Abi\Contracts\Stake as StakeContract;
use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use DigitalSloth\ZnnPhp\Model\Embedded\RewardHistoryList;
use DigitalSloth\ZnnPhp\Model\Embedded\StakeList;
use DigitalSloth\ZnnPhp\Model\Embedded\UncollectedReward;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

class Stake extends ProviderBase
{
    /**
     * This API call will return staking information for a particular address.
     *
     * @param Address $address
     * @param int $pageIndex
     * @param int $pageSize
     * @return StakeList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getEntriesByAddress(Address $address, int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): StakeList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return StakeList::fromJson($this->request('embedded.stake.getEntriesByAddress', [$address->toString(), $pageIndex, $pageSize]));
    }

    /**
     * This API call will return the uncollected reward(s) for the specified stake.
     *
     * @param Address $address
     * @return UncollectedReward
     * @throws HttpException|ApiException
     */
    public function getUncollectedReward(Address $address): UncollectedReward
    {
        return UncollectedReward::fromJson($this->request('embedded.stake.getUncollectedReward', [$address->toString()]));
    }

    /**
     * This API call will return reward information the specified stake for a specified range of pages.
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

        return RewardHistoryList::fromJson($this->request('embedded.stake.getFrontierRewardByPage', [$address->toString(), $pageIndex, $pageSize]));
    }

    /**
     * Builds the call that stakes ZNN for the given duration.
     *
     * @param int $durationInSec
     * @param BigInteger $amount
     * @return AccountBlockTemplate
     */
    public function stake(int $durationInSec, BigInteger $amount): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::STAKE),
            TokenStandard::parse(TokenStandard::ZNN),
            $amount,
            (new StakeContract())->encode('Stake', [$durationInSec]),
        );
    }

    /**
     * Builds the call that cancels a stake entry.
     *
     * @param Hash $id
     * @return AccountBlockTemplate
     */
    public function cancel(Hash $id): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::STAKE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new StakeContract())->encode('Cancel', ['0x' . $id->toString()]),
        );
    }

    /**
     * Builds the call that collects staking rewards.
     *
     * @return AccountBlockTemplate
     */
    public function collectReward(): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::STAKE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new StakeContract())->encode('CollectReward', []),
        );
    }
}
