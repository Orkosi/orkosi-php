<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi\Resources;

use Orkosi\Orkosi;

/**
 * The meta area of the API
 */
final class Meta
{
    public function __construct(private readonly Orkosi $client)
    {
    }

    /**
     * This document
     *
     * GET /openapi.json
     */
    public function openapi(): ?array
    {
        return $this->client->request('GET', '/openapi.json', auth: false);
    }

    /**
     * API health
     *
     * GET /health
     */
    public function health(): ?array
    {
        return $this->client->request('GET', '/health', auth: false);
    }
}
