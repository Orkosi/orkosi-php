<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi\Resources;

use Orkosi\Orkosi;

/**
 * Model Context Protocol transport
 */
final class Mcp
{
    public function __construct(private readonly Orkosi $client)
    {
    }

    /**
     * Transport note: this server answers POST only (no server-sent events)
     *
     * GET /mcp
     */
    public function mcpInfo(): ?array
    {
        return $this->client->request('GET', '/mcp', auth: false);
    }

    /**
     * Model Context Protocol endpoint (Streamable HTTP, stateless)
     *
     * POST /mcp
     */
    public function mcp(array $body): ?array
    {
        return $this->client->request('POST', '/mcp', body: $body);
    }
}
