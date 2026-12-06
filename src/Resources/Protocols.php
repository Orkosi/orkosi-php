<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi\Resources;

use Orkosi\Orkosi;

/**
 * The protocols area of the API
 */
final class Protocols
{
    public function __construct(private readonly Orkosi $client)
    {
    }

    /**
     * List protocols
     *
     * GET /protocols
     * Query: limit, offset
     */
    public function listProtocols(array $query = []): ?array
    {
        return $this->client->request('GET', '/protocols', query: $query);
    }

    /**
     * Create a protocol
     *
     * POST /protocols
     */
    public function createProtocol(array $body): ?array
    {
        return $this->client->request('POST', '/protocols', body: $body);
    }

    /**
     * Get a protocol
     *
     * GET /protocols/{id}
     */
    public function getProtocol(string|int $id): ?array
    {
        return $this->client->request('GET', '/protocols/' . rawurlencode((string) $id));
    }

    /**
     * Run a protocol
     *
     * POST /protocols/{id}/run
     */
    public function runProtocol(string|int $id, ?array $body = null): ?array
    {
        return $this->client->request('POST', '/protocols/' . rawurlencode((string) $id) . '/run', body: $body);
    }
}
