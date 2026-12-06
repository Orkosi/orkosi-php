<?php

declare(strict_types=1);

namespace Orkosi;

/**
 * What sends one HTTP request for the client. The library ships CurlTransport; pass your own in the `transport`
 * option to use another HTTP client, or a fake in tests.
 */
interface Transport
{
    /**
     * Sends one request and returns the answer, whatever its status. It must not follow redirects or repeat the
     * request: the client decides what is sent again.
     *
     * @param string $method GET, POST, PATCH, PUT or DELETE
     * @param string $url the full address, query string included
     * @param array<string, string> $headers the headers to send, by name
     * @param string|null $body the JSON text to send, or null for a request without a body
     * @param float $timeout the seconds this one attempt may take
     *
     * @throws \RuntimeException when no answer arrived (the network failed or the timeout passed)
     */
    public function send(string $method, string $url, array $headers, ?string $body, float $timeout): Response;
}
