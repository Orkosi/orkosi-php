<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi\Resources;

use Orkosi\Orkosi;

/**
 * The runs area of the API
 */
final class Runs
{
    public function __construct(private readonly Orkosi $client)
    {
    }

    /**
     * List agent runs
     *
     * GET /runs
     * Query: limit, offset
     */
    public function listRuns(array $query = []): ?array
    {
        return $this->client->request('GET', '/runs', query: $query);
    }

    /**
     * Get an agent run
     *
     * GET /runs/{id}
     */
    public function getRun(string|int $id): ?array
    {
        return $this->client->request('GET', '/runs/' . rawurlencode((string) $id));
    }
}
