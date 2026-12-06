<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi\Resources;

use Orkosi\Orkosi;

/**
 * The templates area of the API
 */
final class Templates
{
    public function __construct(private readonly Orkosi $client)
    {
    }

    /**
     * List templates
     *
     * GET /templates
     * Query: limit, offset
     */
    public function listTemplates(array $query = []): ?array
    {
        return $this->client->request('GET', '/templates', query: $query);
    }

    /**
     * Create a template
     *
     * POST /templates
     */
    public function createTemplate(array $body): ?array
    {
        return $this->client->request('POST', '/templates', body: $body);
    }

    /**
     * Get a template
     *
     * GET /templates/{id}
     */
    public function getTemplate(string|int $id): ?array
    {
        return $this->client->request('GET', '/templates/' . rawurlencode((string) $id));
    }

    /**
     * Update a template
     *
     * PATCH /templates/{id}
     */
    public function updateTemplate(string|int $id, array $body): ?array
    {
        return $this->client->request('PATCH', '/templates/' . rawurlencode((string) $id), body: $body);
    }

    /**
     * Archive a template
     *
     * DELETE /templates/{id}
     */
    public function deleteTemplate(string|int $id): ?array
    {
        return $this->client->request('DELETE', '/templates/' . rawurlencode((string) $id));
    }
}
