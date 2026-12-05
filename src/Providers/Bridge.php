<?php

namespace DigitalSloth\ZnnPhp\Providers;

use DigitalSloth\ZnnPhp\Abi\Contracts\Bridge as BridgeContract;
use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use DigitalSloth\ZnnPhp\Model\Embedded\BridgeInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\BridgeNetworkInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\BridgeNetworkInfoList;
use DigitalSloth\ZnnPhp\Model\Embedded\OrchestratorInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\SecurityInfo;
use DigitalSloth\ZnnPhp\Model\Embedded\TimeChallengesList;
use DigitalSloth\ZnnPhp\Model\Embedded\UnwrapTokenRequest;
use DigitalSloth\ZnnPhp\Model\Embedded\UnwrapTokenRequestList;
use DigitalSloth\ZnnPhp\Model\Embedded\WrapTokenRequest;
use DigitalSloth\ZnnPhp\Model\Embedded\WrapTokenRequestList;
use DigitalSloth\ZnnPhp\Model\Embedded\ZtsFeesInfo;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

class Bridge extends ProviderBase
{
    /**
     * This API call will return information about the bridge.
     *
     * @return BridgeInfo
     * @throws HttpException|ApiException
     */
    public function getBridgeInfo(): BridgeInfo
    {
        return BridgeInfo::fromJson($this->request('embedded.bridge.getBridgeInfo'));
    }

    /**
     * This API call will return information about the orchestrator.
     *
     * @return OrchestratorInfo
     * @throws HttpException|ApiException
     */
    public function getOrchestratorInfo(): OrchestratorInfo
    {
        return OrchestratorInfo::fromJson($this->request('embedded.bridge.getOrchestratorInfo'));
    }

    /**
     * This API call will return information about the bridge network with the specified class and chain id.
     *
     * @param int $networkClass
     * @param int $chainId
     * @return BridgeNetworkInfo
     * @throws HttpException|ApiException
     */
    public function getNetworkInfo(int $networkClass, int $chainId): BridgeNetworkInfo
    {
        return BridgeNetworkInfo::fromJson($this->request('embedded.bridge.getNetworkInfo', [$networkClass, $chainId]));
    }

    /**
     * This API call will return the list of all bridge networks.
     *
     * @param int $pageIndex
     * @param int $pageSize
     * @return BridgeNetworkInfoList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getAllNetworks(int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): BridgeNetworkInfoList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return BridgeNetworkInfoList::fromJson($this->request('embedded.bridge.getAllNetworks', [$pageIndex, $pageSize]));
    }

    /**
     * This API call will return the wrap token request with the specified id.
     *
     * @param Hash $id
     * @return WrapTokenRequest
     * @throws HttpException|ApiException
     */
    public function getWrapTokenRequestById(Hash $id): WrapTokenRequest
    {
        return WrapTokenRequest::fromJson($this->request('embedded.bridge.getWrapTokenRequestById', [$id->toString()]));
    }

    /**
     * This API call will return the list of all wrap token requests.
     *
     * @param int $pageIndex
     * @param int $pageSize
     * @return WrapTokenRequestList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getAllWrapTokenRequests(int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): WrapTokenRequestList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return WrapTokenRequestList::fromJson($this->request('embedded.bridge.getAllWrapTokenRequests', [$pageIndex, $pageSize]));
    }

    /**
     * This API call will return the list of all wrap token requests that are not signed yet.
     *
     * @param int $pageIndex
     * @param int $pageSize
     * @return WrapTokenRequestList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getAllUnsignedWrapTokenRequests(int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): WrapTokenRequestList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return WrapTokenRequestList::fromJson($this->request('embedded.bridge.getAllUnsignedWrapTokenRequests', [$pageIndex, $pageSize]));
    }

    /**
     * This API call will return the wrap token requests sent to the specified address.
     *
     * @param string $toAddress
     * @param int $pageIndex
     * @param int $pageSize
     * @return WrapTokenRequestList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getAllWrapTokenRequestsByToAddress(string $toAddress, int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): WrapTokenRequestList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return WrapTokenRequestList::fromJson($this->request('embedded.bridge.getAllWrapTokenRequestsByToAddress', [$toAddress, $pageIndex, $pageSize]));
    }

    /**
     * This API call will return the wrap token requests sent to the specified address on the specified network.
     *
     * @param string $toAddress
     * @param int $networkClass
     * @param int $chainId
     * @param int $pageIndex
     * @param int $pageSize
     * @return WrapTokenRequestList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getAllWrapTokenRequestsByToAddressNetworkClassAndChainId(string $toAddress, int $networkClass, int $chainId, int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): WrapTokenRequestList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return WrapTokenRequestList::fromJson($this->request('embedded.bridge.getAllWrapTokenRequestsByToAddressNetworkClassAndChainId', [$toAddress, $networkClass, $chainId, $pageIndex, $pageSize]));
    }

    /**
     * This API call will return the unwrap token request with the specified transaction hash and log index.
     *
     * @param Hash $txHash
     * @param int $logIndex
     * @return UnwrapTokenRequest
     * @throws HttpException|ApiException
     */
    public function getUnwrapTokenRequestByHashAndLog(Hash $txHash, int $logIndex): UnwrapTokenRequest
    {
        return UnwrapTokenRequest::fromJson($this->request('embedded.bridge.getUnwrapTokenRequestByHashAndLog', [$txHash->toString(), $logIndex]));
    }

    /**
     * This API call will return the list of all unwrap token requests.
     *
     * @param int $pageIndex
     * @param int $pageSize
     * @return UnwrapTokenRequestList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getAllUnwrapTokenRequests(int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): UnwrapTokenRequestList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return UnwrapTokenRequestList::fromJson($this->request('embedded.bridge.getAllUnwrapTokenRequests', [$pageIndex, $pageSize]));
    }

    /**
     * This API call will return the unwrap token requests sent to the specified address.
     *
     * @param string $toAddress
     * @param int $pageIndex
     * @param int $pageSize
     * @return UnwrapTokenRequestList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getAllUnwrapTokenRequestsByToAddress(string $toAddress, int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): UnwrapTokenRequestList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return UnwrapTokenRequestList::fromJson($this->request('embedded.bridge.getAllUnwrapTokenRequestsByToAddress', [$toAddress, $pageIndex, $pageSize]));
    }

    /**
     * This API call will return the fee information of the specified token.
     *
     * @param TokenStandard $zts
     * @return ZtsFeesInfo
     * @throws HttpException|ApiException
     */
    public function getFeeTokenPair(TokenStandard $zts): ZtsFeesInfo
    {
        return ZtsFeesInfo::fromJson($this->request('embedded.bridge.getFeeTokenPair', [$zts->toString()]));
    }

    /**
     * This API call will return the security information of the bridge.
     *
     * @return SecurityInfo
     * @throws HttpException|ApiException
     */
    public function getSecurityInfo(): SecurityInfo
    {
        return SecurityInfo::fromJson($this->request('embedded.bridge.getSecurityInfo'));
    }

    /**
     * This API call will return the time challenges of the bridge.
     *
     * @return TimeChallengesList
     * @throws HttpException|ApiException
     */
    public function getTimeChallengesInfo(): TimeChallengesList
    {
        return TimeChallengesList::fromJson($this->request('embedded.bridge.getTimeChallengesInfo'));
    }

    /**
     * Builds the call that wraps a token to another network.
     *
     * @param int $networkClass
     * @param int $chainId
     * @param string $toAddress
     * @param BigInteger $amount
     * @param TokenStandard $tokenStandard
     * @return AccountBlockTemplate
     */
    public function wrapToken(int $networkClass, int $chainId, string $toAddress, BigInteger $amount, TokenStandard $tokenStandard): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::BRIDGE),
            $tokenStandard,
            $amount,
            (new BridgeContract())->encode('WrapToken', [$networkClass, $chainId, $toAddress]),
        );
    }

    /**
     * Builds the call that attaches a signature to a wrap request.
     *
     * @param Hash $id
     * @param string $signature
     * @return AccountBlockTemplate
     */
    public function updateWrapRequest(Hash $id, string $signature): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('UpdateWrapRequest', ['0x' . $id->toString(), $signature]),
        );
    }

    /**
     * Builds the call that halts the bridge.
     *
     * @param string $signature
     * @return AccountBlockTemplate
     */
    public function halt(string $signature): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('Halt', [$signature]),
        );
    }

    /**
     * Builds the call that changes the TSS ECDSA public key.
     *
     * @param string $pubKey
     * @param string $oldPubKeySignature
     * @param string $newPubKeySignature
     * @return AccountBlockTemplate
     */
    public function changeTssECDSAPubKey(string $pubKey, string $oldPubKeySignature, string $newPubKeySignature): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('ChangeTssECDSAPubKey', [$pubKey, $oldPubKeySignature, $newPubKeySignature]),
        );
    }

    /**
     * Builds the call that redeems an unwrap request.
     *
     * @param Hash $transactionHash
     * @param int $logIndex
     * @return AccountBlockTemplate
     */
    public function redeem(Hash $transactionHash, int $logIndex): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('Redeem', ['0x' . $transactionHash->toString(), $logIndex]),
        );
    }

    /**
     * Builds the call that registers an unwrap request.
     *
     * @param int $networkClass
     * @param int $chainId
     * @param Hash $transactionHash
     * @param int $logIndex
     * @param Address $toAddress
     * @param string $tokenAddress
     * @param BigInteger $amount
     * @param string $signature
     * @return AccountBlockTemplate
     */
    public function unwrapToken(int $networkClass, int $chainId, Hash $transactionHash, int $logIndex, Address $toAddress, string $tokenAddress, BigInteger $amount, string $signature): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('UnwrapToken', [$networkClass, $chainId, '0x' . $transactionHash->toString(), $logIndex, $toAddress->toString(), $tokenAddress, $amount->toString(), $signature]),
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
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('ProposeAdministrator', [$address->toString()]),
        );
    }

    /**
     * Builds the call that sets a network.
     *
     * @param int $networkClass
     * @param int $chainId
     * @param string $name
     * @param string $contractAddress
     * @param string $metadata
     * @return AccountBlockTemplate
     */
    public function setNetwork(int $networkClass, int $chainId, string $name, string $contractAddress, string $metadata): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('SetNetwork', [$networkClass, $chainId, $name, $contractAddress, $metadata]),
        );
    }

    /**
     * Builds the call that removes a network.
     *
     * @param int $networkClass
     * @param int $chainId
     * @return AccountBlockTemplate
     */
    public function removeNetwork(int $networkClass, int $chainId): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('RemoveNetwork', [$networkClass, $chainId]),
        );
    }

    /**
     * Builds the call that sets a token pair.
     *
     * @param int $networkClass
     * @param int $chainId
     * @param TokenStandard $tokenStandard
     * @param string $tokenAddress
     * @param bool $bridgeable
     * @param bool $redeemable
     * @param bool $owned
     * @param BigInteger $minAmount
     * @param int $feePercentage
     * @param int $redeemDelay
     * @param string $metadata
     * @return AccountBlockTemplate
     */
    public function setTokenPair(int $networkClass, int $chainId, TokenStandard $tokenStandard, string $tokenAddress, bool $bridgeable, bool $redeemable, bool $owned, BigInteger $minAmount, int $feePercentage, int $redeemDelay, string $metadata): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('SetTokenPair', [$networkClass, $chainId, $tokenStandard->toString(), $tokenAddress, $bridgeable, $redeemable, $owned, $minAmount->toString(), $feePercentage, $redeemDelay, $metadata]),
        );
    }

    /**
     * Builds the call that sets the metadata of a network.
     *
     * @param int $networkClass
     * @param int $chainId
     * @param string $metadata
     * @return AccountBlockTemplate
     */
    public function setNetworkMetadata(int $networkClass, int $chainId, string $metadata): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('SetNetworkMetadata', [$networkClass, $chainId, $metadata]),
        );
    }

    /**
     * Builds the call that removes a token pair.
     *
     * @param int $networkClass
     * @param int $chainId
     * @param TokenStandard $tokenStandard
     * @param string $tokenAddress
     * @return AccountBlockTemplate
     */
    public function removeTokenPair(int $networkClass, int $chainId, TokenStandard $tokenStandard, string $tokenAddress): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('RemoveTokenPair', [$networkClass, $chainId, $tokenStandard->toString(), $tokenAddress]),
        );
    }

    /**
     * Builds the call that resumes the bridge.
     *
     * @return AccountBlockTemplate
     */
    public function unhalt(): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('Unhalt', []),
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
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('Emergency', []),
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
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('ChangeAdministrator', [$administrator->toString()]),
        );
    }

    /**
     * Builds the call that allows or blocks key generation.
     *
     * @param bool $allowKeyGen
     * @return AccountBlockTemplate
     */
    public function setAllowKeyGen(bool $allowKeyGen): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('SetAllowKeyGen', [$allowKeyGen]),
        );
    }

    /**
     * Builds the call that sets the bridge metadata.
     *
     * @param string $metadata
     * @return AccountBlockTemplate
     */
    public function setBridgeMetadata(string $metadata): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('SetBridgeMetadata', [$metadata]),
        );
    }

    /**
     * Builds the call that revokes an unwrap request.
     *
     * @param Hash $transactionHash
     * @param int $logIndex
     * @return AccountBlockTemplate
     */
    public function revokeUnwrapRequest(Hash $transactionHash, int $logIndex): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('RevokeUnwrapRequest', ['0x' . $transactionHash->toString(), $logIndex]),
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
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('NominateGuardians', [array_map(fn (Address $a) => $a->toString(), $guardians)]),
        );
    }

    /**
     * Builds the call that sets the orchestrator parameters.
     *
     * @param int $windowSize
     * @param int $keyGenThreshold
     * @param int $confirmationsToFinality
     * @param int $estimatedMomentumTime
     * @return AccountBlockTemplate
     */
    public function setOrchestratorInfo(int $windowSize, int $keyGenThreshold, int $confirmationsToFinality, int $estimatedMomentumTime): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::BRIDGE),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new BridgeContract())->encode('SetOrchestratorInfo', [$windowSize, $keyGenThreshold, $confirmationsToFinality, $estimatedMomentumTime]),
        );
    }
}
