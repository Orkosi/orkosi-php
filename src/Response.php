<?php

declare(strict_types=1);

namespace Orkosi;

/**
 * One answer of the server, as a transport hands it to the client.
 */
final class Response
{
    /**
     * The headers of the answer, their names in lower case.
     *
     * @var array<string, string>
     */
    public readonly array $headers;

    /**
     * @param int $status the HTTP status
     * @param array<string, string> $headers the headers, their names in any case
     * @param string $body the text of the answer, before any decoding
     */
    public function __construct(
        public readonly int $status,
        array $headers = [],
        public readonly string $body = '',
    ) {
        $this->headers = array_change_key_case($headers, CASE_LOWER);
    }

    /**
     * The value of one header, or null when the answer does not carry it.
     */
    public function header(string $name): ?string
    {
        return $this->headers[strtolower($name)] ?? null;
    }
}
