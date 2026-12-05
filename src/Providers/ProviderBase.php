<?php

namespace DigitalSloth\ZnnPhp\Providers;

use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;

abstract class ProviderBase
{
    public const RPC_MAX_PAGE_SIZE = 1024;
    public const MEMORY_POOL_PAGE_SIZE = 50;

    public function __construct(protected ClientInterface $client) {}

    /**
     * Sends one JSON-RPC call and returns its decoded result.
     *
     * @param string $method
     * @param array $params
     * @param bool $associative false decodes JSON objects as stdClass, so an empty object stays distinct from an empty array
     * @return mixed
     * @throws HttpException|ApiException
     */
    protected function request(string $method, array $params = [], bool $associative = true): mixed
    {
        try {
            $response = $this->client->request('POST', '', [
                'json' => [
                    'jsonrpc' => '2.0',
                    'id' => 0,
                    'method' => $method,
                    'params' => $params,
                ],
            ]);
        } catch (GuzzleException $e) {
            $response = $e instanceof RequestException ? $e->getResponse() : null;

            throw new HttpException(
                $e->getMessage(),
                $response?->getStatusCode() ?? 0,
                $method,
                $params,
                $response === null ? null : (string) $response->getBody(),
                $e,
            );
        }

        $status = $response->getStatusCode();
        $body = (string) $response->getBody();

        if ($status !== 200) {
            throw new HttpException("unexpected HTTP status $status from node", $status, $method, $params, $body);
        }

        try {
            $decoded = json_decode($body, $associative, 512, JSON_BIGINT_AS_STRING | JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new HttpException('invalid JSON response from node', $status, $method, $params, $body, $e);
        }

        if (! $associative && is_object($decoded)) {
            $decoded = get_object_vars($decoded);
        }

        if (! is_array($decoded) || (! array_key_exists('error', $decoded) && ! array_key_exists('result', $decoded))) {
            throw new HttpException('invalid JSON-RPC response', $status, $method, $params, $body);
        }

        $error = $decoded['error'] ?? null;

        if ($error !== null) {
            if (is_object($error)) {
                $error = get_object_vars($error);
            }

            if (is_array($error)) {
                throw new ApiException(
                    (string) ($error['message'] ?? 'unknown JSON-RPC error'),
                    (int) ($error['code'] ?? 0),
                    $method,
                    $params,
                    $error['data'] ?? null,
                );
            }

            throw new ApiException('unknown JSON-RPC error', 0, $method, $params, $error);
        }

        return $decoded['result'] ?? null;
    }

    protected function validateMin(int $value, int $min, string $name): void
    {
        if ($value < $min) {
            throw new \InvalidArgumentException("invalid $name, must be $min or greater");
        }
    }

    protected function validateMax(int $value, int $max, string $name): void
    {
        if ($value > $max) {
            throw new \InvalidArgumentException("invalid $name, must be $max or less");
        }
    }
}
