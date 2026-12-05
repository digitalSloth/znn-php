<?php

namespace DigitalSloth\ZnnPhp\Providers;

use DigitalSloth\ZnnPhp\Abi\Contracts\Swap as SwapContract;
use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use DigitalSloth\ZnnPhp\Model\Embedded\SwapAssetEntry;
use DigitalSloth\ZnnPhp\Model\Embedded\SwapAssetList;
use DigitalSloth\ZnnPhp\Model\Embedded\SwapLegacyPillarList;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\TokenStandard;
use phpseclib3\Math\BigInteger;

class Swap extends ProviderBase
{
    /**
     * This API call will return the amount of ZNN and QSR that have not been swapped yet.
     *
     * @param Hash $keyIdHash
     * @return SwapAssetEntry|null
     * @throws HttpException|ApiException
     */
    public function getAssetsByKeyIdHash(Hash $keyIdHash): ?SwapAssetEntry
    {
        $result = $this->request('embedded.swap.getAssetsByKeyIdHash', [$keyIdHash->toString()]);

        return $result === null ? null : SwapAssetEntry::fromJson($keyIdHash, $result);
    }

    /**
     * This API call will return for every keyId hash the amount of znn or qsr that can be swapped.
     *
     * @return SwapAssetList
     * @throws HttpException|ApiException
     */
    public function getAssets(): SwapAssetList
    {
        return SwapAssetList::fromJson($this->request('embedded.swap.getAssets'));
    }

    /**
     * This API call will return the number of legacy Pillars not swapped yet.
     *
     * @return SwapLegacyPillarList
     * @throws HttpException|ApiException
     */
    public function getLegacyPillars(): SwapLegacyPillarList
    {
        return SwapLegacyPillarList::fromJson($this->request('embedded.swap.getLegacyPillars'));
    }

    /**
     * Builds the call that retrieves swapped legacy assets.
     *
     * @param string $pubKey
     * @param string $signature
     * @return AccountBlockTemplate
     */
    public function retrieveAssets(string $pubKey, string $signature): AccountBlockTemplate
    {
        return AccountBlockTemplate::callContract(
            Address::parse(Address::SWAP),
            TokenStandard::parse(TokenStandard::ZNN),
            new BigInteger(0),
            (new SwapContract())->encode('RetrieveAssets', [$pubKey, $signature]),
        );
    }
}
