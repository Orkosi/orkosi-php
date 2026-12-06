<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi\Resources;

use Orkosi\Orkosi;

/**
 * Sign up and identity
 */
final class Account
{
    public function __construct(private readonly Orkosi $client)
    {
    }

    /**
     * Create an account and get an API key
     *
     * POST /signup
     */
    public function signup(array $body): ?array
    {
        return $this->client->request('POST', '/signup', body: $body, auth: false);
    }

    /**
     * Who am I: workspace, plan, scopes and credit balance
     *
     * GET /me
     */
    public function me(): ?array
    {
        return $this->client->request('GET', '/me');
    }
}
