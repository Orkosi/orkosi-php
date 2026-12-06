<?php

declare(strict_types=1);

namespace Orkosi;

/**
 * The API answered with a status outside 2xx, or the call could not be made.
 *
 * getMessage() reads "GET /products/9: 404 Product not found"; getCode() is the HTTP status, as $status.
 */
class OrkosiError extends \Exception
{
    /**
     * @param string $message what failed, in words
     * @param int $status the HTTP status, 0 when no answer arrived
     * @param string|null $errorCode the stable machine code of the API, for example NOT_FOUND or VALIDATION_ERROR
     *     (named errorCode because PHP keeps Exception::getCode() for an integer)
     * @param mixed $body the decoded answer as the API sent it, or its text when it was not JSON
     * @param string|null $requestId the X-Request-Id of the answer, to quote when asking for support
     */
    public function __construct(
        string $message,
        public readonly int $status = 0,
        public readonly ?string $errorCode = null,
        public readonly mixed $body = null,
        public readonly ?string $requestId = null,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $status, $previous);
    }
}
