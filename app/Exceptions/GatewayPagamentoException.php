<?php

namespace App\Exceptions;

use RuntimeException;

class GatewayPagamentoException extends RuntimeException
{
    public function __construct(string $message, public readonly ?int $codigoHttp = null, ?\Throwable $anterior = null)
    {
        parent::__construct($message, $codigoHttp ?? 0, $anterior);
    }
}
