<?php

declare(strict_types=1);

namespace Orkosi;

/**
 * No answer arrived: the network failed or the request ran past its timeout. The status is 0 and getPrevious()
 * is what the transport raised.
 */
class OrkosiConnectionError extends OrkosiError
{
    public function __construct(string $message, ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, 'CONNECTION_ERROR', null, null, $previous);
    }
}
