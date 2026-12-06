<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi\Resources;

use Orkosi\Orkosi;

/**
 * Free utilities that run without credits: SEO, text, data, developer, business
 */
final class Tools
{
    public function __construct(private readonly Orkosi $client)
    {
    }

    /**
     * The free tools an agent can run, with their input schema
     *
     * GET /tools
     * Query: lang
     */
    public function listFreeTools(array $query = []): ?array
    {
        return $this->client->request('GET', '/tools', query: $query, auth: false);
    }

    /**
     * Run one free tool
     *
     * POST /tools/{slug}/run
     * Query: lang
     */
    public function runFreeTool(string|int $slug, array $body, array $query = []): ?array
    {
        return $this->client->request(
            'POST',
            '/tools/' . rawurlencode((string) $slug) . '/run',
            query: $query,
            body: $body,
        );
    }
}
