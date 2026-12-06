<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi\Resources;

use Orkosi\Orkosi;

/**
 * The actions of the Orkosi assistant, for an assistant you bring
 */
final class Workspace
{
    public function __construct(private readonly Orkosi $client)
    {
    }

    /**
     * The actions of the Orkosi assistant this key can run
     *
     * GET /actions
     */
    public function listActions(): ?array
    {
        return $this->client->request('GET', '/actions');
    }

    /**
     * Run one action of the Orkosi assistant for the workspace
     *
     * POST /actions/{name}
     */
    public function runAction(string|int $name, ?array $body = null): ?array
    {
        return $this->client->request('POST', '/actions/' . rawurlencode((string) $name), body: $body);
    }

    /**
     * Send the answer of the person to a proposed change
     *
     * POST /confirmations/{id}
     */
    public function decideConfirmation(string|int $id, ?array $body = null): ?array
    {
        return $this->client->request('POST', '/confirmations/' . rawurlencode((string) $id), body: $body);
    }
}
