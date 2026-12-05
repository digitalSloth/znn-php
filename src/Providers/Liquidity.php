<?php

namespace DigitalSloth\ZnnPhp\Providers;

use DigitalSloth\ZnnPhp\Abi\Contracts\Liquidity as LiquidityContract;
use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use DigitalSloth\ZnnPhp\Model\Embedded\LiquidityInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\LiquidityStakeList;
use DigitalSloth\ZnnPhp\Model\Embedded\RewardDeposit;
use DigitalSloth\ZnnPhp\Model\Embedded\RewardHistoryList;
use DigitalSloth\ZnnPhp\Model\Embedded\SecurityInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\TimeChallengesList;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

class Liquidity extends ProviderBase
{
    /**
     * This API call will return information about the liquidity program.
     *
     * @return LiquidityInfo
     * @throws HttpException|ApiException
     */
    public function getLiquidityInfo(): LiquidityInfo
    {
        return LiquidityInfo::fromJson($this->request('embedded.liquidity.getLiquidityInfo'));
    }

    /**
     * This API call will return the liquidity stake entries of the specified address.
     *
     * @param Address $address
     * @param int $pageIndex
     * @param int $pageSize
     * @return LiquidityStakeList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getLiquidityStakeEntriesByAddress(Address $address, int $pageIndex = 0, int $pageSize = self::MEMORY_POOL_PAGE_SIZE): LiquidityStakeList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::MEMORY_POOL_PAGE_SIZE, 'pageSize');

        return LiquidityStakeList::fromJson($this->request('embedded.liquidity.getLiquidityStakeEntriesByAddress', [$address->toString(), $pageIndex, $pageSize]));
    }

    /**
     * This API call will return the uncollected liquidity reward of the specified address.
     *
     * @param Address $address
     * @return RewardDeposit
     * @throws HttpException|ApiException
     */
    public function getUncollectedReward(Address $address): RewardDeposit
    {
        return RewardDeposit::fromJson($this->request('embedded.liquidity.getUncollectedReward', [$address->toString()]));
    }

    /**
     * This API call will return the liquidity reward history of the specified address for a specified range of pages.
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

        return RewardHistoryList::fromJson($this->request('embedded.liquidity.getFrontierRewardByPage', [$address->toString(), $pageIndex, $pageSize]));
    }

    /**
     * This API call will return the security information of the liquidity program.
     *
     * @return SecurityInfo
     * @throws HttpException|ApiException
     */
    public function getSecurityInfo(): SecurityInfo
    {
        return SecurityInfo::fromJson($this->request('embedded.liquidity.getSecurityInfo'));
    }

    /**
     * This API call will return the time challenges of the liquidity program.
     *
     * @return TimeChallengesList
     * @throws HttpException|ApiException
     */
    public function getTimeChallengesInfo(): TimeChallengesList
    {
        return TimeChallengesList::fromJson($this->request('embedded.liquidity.getTimeChallengesInfo'));
    }

    /**
     * Builds the call that stakes a liquidity token for the given duration.
     *
     * @param int $durationInSec
     * @param BigInteger $amount
     * @param TokenStandard $zts
     * @return AccountBlockTemplate
     */
    public function liquidityStake(int $durationInSec, BigInteger $amount, TokenStandard $zts): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::LIQUIDITY),
            $zts,
            $amount,
            (new LiquidityContract())->encode('LiquidityStake', [$durationInSec]),
        );
    }

    /**
     * Builds the call that cancels a liquidity stake entry.
     *
     * @param Hash $id
     * @return AccountBlockTemplate
     */
    public function cancelLiquidityStake(Hash $id): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::LIQUIDITY),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new LiquidityContract())->encode('CancelLiquidityStake', ['0x' . $id->toString()]),
        );
    }

    /**
     * Builds the call that unlocks expired liquidity stake entries.
     *
     * @param TokenStandard $zts
     * @return AccountBlockTemplate
     */
    public function unlockLiquidityStakeEntries(TokenStandard $zts): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::LIQUIDITY),
            $zts,
            new BigInteger(0),
            (new LiquidityContract())->encode('UnlockLiquidityStakeEntries', []),
        );
    }

    /**
     * Builds the call that sets the liquidity token tuples.
     *
     * @param list<string> $tokenStandards
     * @param list<int> $znnPercentages
     * @param list<int> $qsrPercentages
     * @param list<BigInteger> $minAmounts
     * @return AccountBlockTemplate
     */
    public function setTokenTuple(array $tokenStandards, array $znnPercentages, array $qsrPercentages, array $minAmounts): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::LIQUIDITY),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new LiquidityContract())->encode('SetTokenTuple', [$tokenStandards, $znnPercentages, $qsrPercentages, array_map(fn (BigInteger $b) => $b->toString(), $minAmounts)]),
        );
    }

    /**
     * Builds the call that nominates guardians.
     *
     * @param list<Address> $guardians
     * @return AccountBlockTemplate
     */
    public function nominateGuardians(array $guardians): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::LIQUIDITY),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new LiquidityContract())->encode('NominateGuardians', [array_map(fn (Address $a) => $a->toString(), $guardians)]),
        );
    }

    /**
     * Builds the call that proposes a new administrator.
     *
     * @param Address $address
     * @return AccountBlockTemplate
     */
    public function proposeAdministrator(Address $address): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::LIQUIDITY),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new LiquidityContract())->encode('ProposeAdministrator', [$address->toString()]),
        );
    }

    /**
     * Builds the call that halts or resumes the contract.
     *
     * @param bool $isHalted
     * @return AccountBlockTemplate
     */
    public function setIsHalted(bool $isHalted): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::LIQUIDITY),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new LiquidityContract())->encode('SetIsHalted', [$isHalted]),
        );
    }

    /**
     * Builds the call that sets the additional rewards.
     *
     * @param BigInteger $znnReward
     * @param BigInteger $qsrReward
     * @return AccountBlockTemplate
     */
    public function setAdditionalReward(BigInteger $znnReward, BigInteger $qsrReward): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::LIQUIDITY),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new LiquidityContract())->encode('SetAdditionalReward', [$znnReward->toString(), $qsrReward->toString()]),
        );
    }

    /**
     * Builds the call that changes the administrator.
     *
     * @param Address $administrator
     * @return AccountBlockTemplate
     */
    public function changeAdministrator(Address $administrator): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::LIQUIDITY),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new LiquidityContract())->encode('ChangeAdministrator', [$administrator->toString()]),
        );
    }

    /**
     * Builds the call that collects liquidity rewards.
     *
     * @return AccountBlockTemplate
     */
    public function collectReward(): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::LIQUIDITY),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new LiquidityContract())->encode('CollectReward', []),
        );
    }

    /**
     * Builds the call that activates emergency mode.
     *
     * @return AccountBlockTemplate
     */
    public function emergency(): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::LIQUIDITY),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new LiquidityContract())->encode('Emergency', []),
        );
    }
}
