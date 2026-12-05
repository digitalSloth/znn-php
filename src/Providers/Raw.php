<?php

namespace DigitalSloth\ZnnPhp\Providers;

/**
 * Sends any JSON-RPC method through the shared request path.
 */
final class Raw extends ProviderBase
{
    public function call(string $method, array $params = [], bool $associative = true): mixed
    {
        return $this->request($method, $params, $associative);
    }
}
