<?php

namespace DigitalSloth\ZnnPhp\Exceptions;

class HttpException extends Exception
{
    public function __construct(
        string $message,
        int $code,
        public readonly string $rpcMethod,
        public readonly array $params,
        public readonly mixed $data = null,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }
}
