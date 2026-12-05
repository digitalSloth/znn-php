<?php

namespace DigitalSloth\ZnnPhp\Providers;

use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use DigitalSloth\ZnnPhp\Model\Stats\ExtraData;
use DigitalSloth\ZnnPhp\Model\Stats\NetworkInfo;
use DigitalSloth\ZnnPhp\Model\Stats\OsInfo;
use DigitalSloth\ZnnPhp\Model\Stats\ProcessInfo;
use DigitalSloth\ZnnPhp\Model\Stats\SyncInfo;

class Stats extends ProviderBase
{
    /**
     * This API call will return information about the os.
     *
     * @return OsInfo
     * @throws HttpException|ApiException
     */
    public function osInfo(): OsInfo
    {
        return OsInfo::fromJson($this->request('stats.osInfo'));
    }

    /**
     * This API call will return information about the process.
     *
     * @return ProcessInfo
     * @throws HttpException|ApiException
     */
    public function processInfo(): ProcessInfo
    {
        return ProcessInfo::fromJson($this->request('stats.processInfo'));
    }

    /**
     * This API call will return information about the network.
     *
     * @return NetworkInfo
     * @throws HttpException|ApiException
     */
    public function networkInfo(): NetworkInfo
    {
        return NetworkInfo::fromJson($this->request('stats.networkInfo'));
    }

    /**
     * This API call will return information about the sync status.
     *
     * @return SyncInfo
     * @throws HttpException|ApiException
     */
    public function syncInfo(): SyncInfo
    {
        return SyncInfo::fromJson($this->request('stats.syncInfo'));
    }

    /**
     * This API call will return the extra data configured on the node.
     *
     * @return ExtraData
     * @throws HttpException|ApiException
     */
    public function extraData(): ExtraData
    {
        $method = 'stats.extraData';
        $result = $this->request($method);

        try {
            if (! is_string($result)) {
                throw new \JsonException('result is not a string');
            }

            $decoded = json_decode($result, true, 512, JSON_BIGINT_AS_STRING | JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw new ApiException('invalid extraData result', 0, $method, [], $result);
        }

        if (! is_array($decoded)) {
            throw new ApiException('invalid extraData result', 0, $method, [], $result);
        }

        return ExtraData::fromJson($decoded);
    }
}
