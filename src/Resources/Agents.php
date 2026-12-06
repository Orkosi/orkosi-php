<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi\Resources;

use Orkosi\Orkosi;

/**
 * The agents area of the API
 */
final class Agents
{
    public function __construct(private readonly Orkosi $client)
    {
    }

    /**
     * List agents
     *
     * GET /agents
     * Query: limit, offset
     */
    public function listAgents(array $query = []): ?array
    {
        return $this->client->request('GET', '/agents', query: $query);
    }

    /**
     * Create a agent
     *
     * POST /agents
     */
    public function createAgent(array $body): ?array
    {
        return $this->client->request('POST', '/agents', body: $body);
    }

    /**
     * Get a agent
     *
     * GET /agents/{id}
     */
    public function getAgent(string|int $id): ?array
    {
        return $this->client->request('GET', '/agents/' . rawurlencode((string) $id));
    }

    /**
     * Update a agent
     *
     * PATCH /agents/{id}
     */
    public function updateAgent(string|int $id, array $body): ?array
    {
        return $this->client->request('PATCH', '/agents/' . rawurlencode((string) $id), body: $body);
    }

    /**
     * Archive a agent
     *
     * DELETE /agents/{id}
     */
    public function deleteAgent(string|int $id): ?array
    {
        return $this->client->request('DELETE', '/agents/' . rawurlencode((string) $id));
    }
}
