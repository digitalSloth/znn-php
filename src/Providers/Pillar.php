<?php

namespace DigitalSloth\ZnnPhp\Providers;

use DigitalSloth\ZnnPhp\Abi\Contracts\Pillar as PillarContract;
use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use DigitalSloth\ZnnPhp\Model\Embedded\DelegationInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\PillarEpochHistoryList;
use DigitalSloth\ZnnPhp\Model\Embedded\PillarInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\PillarInfoList;
use DigitalSloth\ZnnPhp\Model\Embedded\RewardHistoryList;
use DigitalSloth\ZnnPhp\Model\Embedded\UncollectedReward;
use DigitalSloth\ZnnPhp\Model\Model;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

class Pillar extends ProviderBase
{
    public const REGISTER_ZNN_AMOUNT = '1500000000000';

    /**
     * This API call will return the current QSR cost for registering a new Pillar.
     *
     * @return BigInteger
     * @throws HttpException|ApiException
     */
    public function getQsrRegistrationCost(): BigInteger
    {
        return Model::parseAmount($this->request('embedded.pillar.getQsrRegistrationCost'));
    }

    /**
     * This API call will return the list of Pillars in the network with additional information.
     *
     * @param int $pageIndex
     * @param int $pageSize
     * @return PillarInfoList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getAll(int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): PillarInfoList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return PillarInfoList::fromJson($this->request('embedded.pillar.getAll', [$pageIndex, $pageSize]));
    }

    /**
     * This API call will return all the Pillars registered by an address.
     *
     * @param Address $address
     * @return array<int, PillarInfo>
     * @throws HttpException|ApiException
     */
    public function getByOwner(Address $address): array
    {
        return array_map(PillarInfo::fromJson(...), $this->request('embedded.pillar.getByOwner', [$address->toString()]));
    }

    /**
     * This API call will return information about the Pillar with the specified name.
     *
     * @param string $name
     * @return PillarInfo|null
     * @throws HttpException|ApiException
     */
    public function getByName(string $name): ?PillarInfo
    {
        $result = $this->request('embedded.pillar.getByName', [$name]);

        return $result === null ? null : PillarInfo::fromJson($result);
    }

    /**
     * This API call will return information about the availability of a name for a Pillar.
     *
     * @param string $name
     * @return bool
     * @throws HttpException|ApiException
     */
    public function checkNameAvailability(string $name): bool
    {
        return (bool) $this->request('embedded.pillar.checkNameAvailability', [$name]);
    }

    /**
     * This API call will return the Pillar an address delegates to.
     *
     * @param Address $address
     * @return DelegationInfo|null
     * @throws HttpException|ApiException
     */
    public function getDelegatedPillar(Address $address): ?DelegationInfo
    {
        $result = $this->request('embedded.pillar.getDelegatedPillar', [$address->toString()]);

        return $result === null ? null : DelegationInfo::fromJson($result);
    }

    /**
     * This API call will return the epoch history of the Pillar with the specified name.
     *
     * @param string $name
     * @param int $pageIndex
     * @param int $pageSize
     * @return PillarEpochHistoryList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getPillarEpochHistory(string $name, int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): PillarEpochHistoryList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return PillarEpochHistoryList::fromJson($this->request('embedded.pillar.getPillarEpochHistory', [$name, $pageIndex, $pageSize]));
    }

    /**
     * This API call will return the history of all Pillars for the specified epoch.
     *
     * @param int $epoch
     * @param int $pageIndex
     * @param int $pageSize
     * @return PillarEpochHistoryList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getPillarsHistoryByEpoch(int $epoch, int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): PillarEpochHistoryList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return PillarEpochHistoryList::fromJson($this->request('embedded.pillar.getPillarsHistoryByEpoch', [$epoch, $pageIndex, $pageSize]));
    }

    /**
     * This API call will return the amount of QSR deposited that can be used to create a Pillar.
     *
     * @param Address $address
     * @return BigInteger
     * @throws HttpException|ApiException
     */
    public function getDepositedQsr(Address $address): BigInteger
    {
        return Model::parseAmount($this->request('embedded.pillar.getDepositedQsr', [$address->toString()]));
    }

    /**
     * This API call will return the uncollected reward for the specified pillar.
     *
     * @param Address $address
     * @return UncollectedReward
     * @throws HttpException|ApiException
     */
    public function getUncollectedReward(Address $address): UncollectedReward
    {
        return UncollectedReward::fromJson($this->request('embedded.pillar.getUncollectedReward', [$address->toString()]));
    }

    /**
     * This API call will return reward information about the specified pillar for a specified range of pages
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

        return RewardHistoryList::fromJson($this->request('embedded.pillar.getFrontierRewardByPage', [$address->toString(), $pageIndex, $pageSize]));
    }

    /**
     * Builds the call that registers a pillar.
     *
     * @param string $name
     * @param Address $producerAddress
     * @param Address $rewardAddress
     * @param int $giveBlockRewardPercentage
     * @param int $giveDelegateRewardPercentage
     * @return AccountBlockTemplate
     */
    public function register(string $name, Address $producerAddress, Address $rewardAddress, int $giveBlockRewardPercentage = 0, int $giveDelegateRewardPercentage = 100): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::PILLAR),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(self::REGISTER_ZNN_AMOUNT),
            (new PillarContract())->encode('Register', [$name, $producerAddress->toString(), $rewardAddress->toString(), $giveBlockRewardPercentage, $giveDelegateRewardPercentage]),
        );
    }

    /**
     * Builds the call that registers a pillar with a legacy key.
     *
     * @param string $name
     * @param Address $producerAddress
     * @param Address $rewardAddress
     * @param string $publicKey
     * @param string $signature
     * @param int $giveBlockRewardPercentage
     * @param int $giveDelegateRewardPercentage
     * @return AccountBlockTemplate
     */
    public function registerLegacy(string $name, Address $producerAddress, Address $rewardAddress, string $publicKey, string $signature, int $giveBlockRewardPercentage = 0, int $giveDelegateRewardPercentage = 100): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::PILLAR),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(self::REGISTER_ZNN_AMOUNT),
            (new PillarContract())->encode('RegisterLegacy', [$name, $producerAddress->toString(), $rewardAddress->toString(), $giveBlockRewardPercentage, $giveDelegateRewardPercentage, $publicKey, $signature]),
        );
    }

    /**
     * Builds the call that updates a pillar.
     *
     * @param string $name
     * @param Address $producerAddress
     * @param Address $rewardAddress
     * @param int $giveBlockRewardPercentage
     * @param int $giveDelegateRewardPercentage
     * @return AccountBlockTemplate
     */
    public function updatePillar(string $name, Address $producerAddress, Address $rewardAddress, int $giveBlockRewardPercentage = 0, int $giveDelegateRewardPercentage = 100): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::PILLAR),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new PillarContract())->encode('UpdatePillar', [$name, $producerAddress->toString(), $rewardAddress->toString(), $giveBlockRewardPercentage, $giveDelegateRewardPercentage]),
        );
    }

    /**
     * Builds the call that revokes a pillar.
     *
     * @param string $name
     * @return AccountBlockTemplate
     */
    public function revoke(string $name): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::PILLAR),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new PillarContract())->encode('Revoke', [$name]),
        );
    }

    /**
     * Builds the call that delegates to a pillar.
     *
     * @param string $name
     * @return AccountBlockTemplate
     */
    public function delegate(string $name): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::PILLAR),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new PillarContract())->encode('Delegate', [$name]),
        );
    }

    /**
     * Builds the call that removes the current delegation.
     *
     * @return AccountBlockTemplate
     */
    public function undelegate(): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::PILLAR),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new PillarContract())->encode('Undelegate', []),
        );
    }

    /**
     * Builds the call that collects pillar rewards.
     *
     * @return AccountBlockTemplate
     */
    public function collectRewards(): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::PILLAR),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new PillarContract())->encode('CollectReward', []),
        );
    }

    /**
     * Builds the call that deposits QSR for pillar registration.
     *
     * @param BigInteger $amount
     * @return AccountBlockTemplate
     */
    public function depositQsr(BigInteger $amount): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::PILLAR),
            TokenStandard::parse(TokenStandard::QSR),
            $amount,
            (new PillarContract())->encode('DepositQsr', []),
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
            Address::parse(Address::PILLAR),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new PillarContract())->encode('WithdrawQsr', []),
        );
    }
}
