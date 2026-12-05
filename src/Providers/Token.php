<?php

namespace DigitalSloth\ZnnPhp\Providers;

use DigitalSloth\ZnnPhp\Abi\Contracts\Token as TokenContract;
use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Nom\Token as TokenModel;
use DigitalSloth\ZnnPhp\Model\Nom\TokenList;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

class Token extends ProviderBase
{
    public const ISSUE_FEE = '100000000';

    /**
     * This API call will return a list of all ZTS tokens.
     *
     * @param int $pageIndex
     * @param int $pageSize
     * @return TokenList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getAll(int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): TokenList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return TokenList::fromJson($this->request('embedded.token.getAll', [$pageIndex, $pageSize]));
    }

    /**
     * This API call will return the list of ZTS issued by an address.
     *
     * @param Address $address
     * @param int $pageIndex
     * @param int $pageSize
     * @return TokenList
     * @throws HttpException|ApiException|\InvalidArgumentException
     */
    public function getByOwner(Address $address, int $pageIndex = 0, int $pageSize = self::RPC_MAX_PAGE_SIZE): TokenList
    {
        $this->validateMin($pageIndex, 0, 'pageIndex');
        $this->validateMax($pageSize, self::RPC_MAX_PAGE_SIZE, 'pageSize');

        return TokenList::fromJson($this->request('embedded.token.getByOwner', [$address->toString(), $pageIndex, $pageSize]));
    }

    /**
     * This API call will return the ZTS with the specified unique identifier
     *
     * @param TokenStandard $tokenStandard
     * @return TokenModel|null
     * @throws HttpException|ApiException
     */
    public function getByZts(TokenStandard $tokenStandard): ?TokenModel
    {
        $result = $this->request('embedded.token.getByZts', [$tokenStandard->toString()]);

        return $result === null ? null : TokenModel::fromJson($result);
    }

    /**
     * Builds the call that issues a token and pays the issue fee.
     *
     * @param string $tokenName
     * @param string $tokenSymbol
     * @param string $tokenDomain
     * @param BigInteger $totalSupply
     * @param BigInteger $maxSupply
     * @param int $decimals
     * @param bool $mintable
     * @param bool $burnable
     * @param bool $utility
     * @return AccountBlockTemplate
     */
    public function issueToken(string $tokenName, string $tokenSymbol, string $tokenDomain, BigInteger $totalSupply, BigInteger $maxSupply, int $decimals, bool $mintable, bool $burnable, bool $utility): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::TOKEN),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(self::ISSUE_FEE),
            (new TokenContract())->encode('IssueToken', [$tokenName, $tokenSymbol, $tokenDomain, $totalSupply->toString(), $maxSupply->toString(), $decimals, $mintable, $burnable, $utility]),
        );
    }

    /**
     * Builds the call that mints tokens to the receive address.
     *
     * @param TokenStandard $tokenStandard
     * @param BigInteger $amount
     * @param Address $receiveAddress
     * @return AccountBlockTemplate
     */
    public function mint(TokenStandard $tokenStandard, BigInteger $amount, Address $receiveAddress): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::TOKEN),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new TokenContract())->encode('Mint', [$tokenStandard->toString(), $amount->toString(), $receiveAddress->toString()]),
        );
    }

    /**
     * Builds the call that burns tokens.
     *
     * @param TokenStandard $tokenStandard
     * @param BigInteger $amount
     * @return AccountBlockTemplate
     */
    public function burnToken(TokenStandard $tokenStandard, BigInteger $amount): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::TOKEN),
            $tokenStandard,
            $amount,
            (new TokenContract())->encode('Burn', []),
        );
    }

    /**
     * Builds the call that updates token ownership and flags.
     *
     * @param TokenStandard $tokenStandard
     * @param Address $owner
     * @param bool $isMintable
     * @param bool $isBurnable
     * @return AccountBlockTemplate
     */
    public function updateToken(TokenStandard $tokenStandard, Address $owner, bool $isMintable, bool $isBurnable): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::TOKEN),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new TokenContract())->encode('UpdateToken', [$tokenStandard->toString(), $owner->toString(), $isMintable, $isBurnable]),
        );
    }
}
