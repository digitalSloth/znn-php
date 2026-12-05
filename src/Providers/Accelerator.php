<?php

namespace DigitalSloth\ZnnPhp\Providers;

use DigitalSloth\ZnnPhp\Abi\Contracts\Accelerator as AcceleratorContract;
use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use DigitalSloth\ZnnPhp\Model\Embedded\Phase;
use DigitalSloth\ZnnPhp\Model\Embedded\PillarVote;
use DigitalSloth\ZnnPhp\Model\Embedded\Project;
use DigitalSloth\ZnnPhp\Model\Embedded\ProjectList;
use DigitalSloth\ZnnPhp\Model\Embedded\VoteBreakdown;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

class Accelerator extends ProviderBase
{
    public const PROJECT_CREATION_FEE = '100000000';

    /**
     * This API call will return the list of all projects.
     *
     * @param int $pageIndex
     * @param int $pageSize
     * @return ProjectList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getAll(int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): ProjectList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return ProjectList::fromJson($this->request('embedded.accelerator.getAll', [$pageIndex, $pageSize]));
    }

    /**
     * This API call will return the project with the specified id.
     *
     * @param Hash $id
     * @return Project
     * @throws HttpException|ApiException
     */
    public function getProjectById(Hash $id): Project
    {
        return Project::fromJson($this->request('embedded.accelerator.getProjectById', [$id->toString()]));
    }

    /**
     * This API call will return the phase with the specified id.
     *
     * @param Hash $id
     * @return Phase
     * @throws HttpException|ApiException
     */
    public function getPhaseById(Hash $id): Phase
    {
        return Phase::fromJson($this->request('embedded.accelerator.getPhaseById', [$id->toString()]));
    }

    /**
     * This API call will return the votes of a pillar on the specified projects and phases, with null for each hash without a vote.
     *
     * @param string $name
     * @param list<Hash> $hashes
     * @return array<int, PillarVote|null>
     * @throws HttpException|ApiException
     */
    public function getPillarVotes(string $name, array $hashes): array
    {
        $result = $this->request('embedded.accelerator.getPillarVotes', [$name, array_map(fn (Hash $hash) => $hash->toString(), $hashes)]);

        return array_map(fn (?array $entry) => $entry === null ? null : PillarVote::fromJson($entry), $result);
    }

    /**
     * This API call will return the vote breakdown of the project with the specified id.
     *
     * @param Hash $id
     * @return VoteBreakdown
     * @throws HttpException|ApiException
     */
    public function getVoteBreakdown(Hash $id): VoteBreakdown
    {
        return VoteBreakdown::fromJson($this->request('embedded.accelerator.getVoteBreakdown', [$id->toString()]));
    }

    /**
     * Builds the call that creates a project and pays the creation fee.
     *
     * @param string $name
     * @param string $description
     * @param string $url
     * @param BigInteger $znnFundsNeeded
     * @param BigInteger $qsrFundsNeeded
     * @return AccountBlockTemplate
     */
    public function createProject(string $name, string $description, string $url, BigInteger $znnFundsNeeded, BigInteger $qsrFundsNeeded): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::ACCELERATOR),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(self::PROJECT_CREATION_FEE),
            (new AcceleratorContract())->encode('CreateProject', [$name, $description, $url, $znnFundsNeeded->toString(), $qsrFundsNeeded->toString()]),
        );
    }

    /**
     * Builds the call that adds a phase to a project.
     *
     * @param Hash $id
     * @param string $name
     * @param string $description
     * @param string $url
     * @param BigInteger $znnFundsNeeded
     * @param BigInteger $qsrFundsNeeded
     * @return AccountBlockTemplate
     */
    public function addPhase(Hash $id, string $name, string $description, string $url, BigInteger $znnFundsNeeded, BigInteger $qsrFundsNeeded): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::ACCELERATOR),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new AcceleratorContract())->encode('AddPhase', ['0x' . $id->toString(), $name, $description, $url, $znnFundsNeeded->toString(), $qsrFundsNeeded->toString()]),
        );
    }

    /**
     * Builds the call that updates a phase of a project.
     *
     * @param Hash $id
     * @param string $name
     * @param string $description
     * @param string $url
     * @param BigInteger $znnFundsNeeded
     * @param BigInteger $qsrFundsNeeded
     * @return AccountBlockTemplate
     */
    public function updatePhase(Hash $id, string $name, string $description, string $url, BigInteger $znnFundsNeeded, BigInteger $qsrFundsNeeded): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::ACCELERATOR),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new AcceleratorContract())->encode('UpdatePhase', ['0x' . $id->toString(), $name, $description, $url, $znnFundsNeeded->toString(), $qsrFundsNeeded->toString()]),
        );
    }

    /**
     * Builds the call that donates to the accelerator.
     *
     * @param BigInteger $amount
     * @param TokenStandard $zts
     * @return AccountBlockTemplate
     */
    public function donate(BigInteger $amount, TokenStandard $zts): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::ACCELERATOR),
            $zts,
            $amount,
            (new AcceleratorContract())->encode('Donate', []),
        );
    }

    /**
     * Builds the call that votes on a project or phase by pillar name.
     *
     * @param Hash $id
     * @param string $pillarName
     * @param int $vote
     * @return AccountBlockTemplate
     */
    public function voteByName(Hash $id, string $pillarName, int $vote): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::ACCELERATOR),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new AcceleratorContract())->encode('VoteByName', ['0x' . $id->toString(), $pillarName, $vote]),
        );
    }

    /**
     * Builds the call that votes on a project or phase by producer address.
     *
     * @param Hash $id
     * @param int $vote
     * @return AccountBlockTemplate
     */
    public function voteByProdAddress(Hash $id, int $vote): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::ACCELERATOR),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new AcceleratorContract())->encode('VoteByProdAddress', ['0x' . $id->toString(), $vote]),
        );
    }
}
