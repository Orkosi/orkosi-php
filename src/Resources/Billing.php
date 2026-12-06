<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi\Resources;

use Orkosi\Orkosi;

/**
 * The billing area of the API
 */
final class Billing
{
    public function __construct(private readonly Orkosi $client)
    {
    }

    /**
     * Spend summary of the workspace
     *
     * GET /costs
     */
    public function costs(): ?array
    {
        return $this->client->request('GET', '/costs');
    }

    /**
     * Credit balance of the workspace
     *
     * GET /credits
     */
    public function getCredits(): ?array
    {
        return $this->client->request('GET', '/credits');
    }

    /**
     * Credit charges of the last days, per task
     *
     * GET /credits/ledger
     * Query: days, limit
     */
    public function getCreditsLedger(array $query = []): ?array
    {
        return $this->client->request('GET', '/credits/ledger', query: $query);
    }

    /**
     * A payment link for the person: the plan, or a credit pack
     *
     * POST /billing/payment-link
     */
    public function createPaymentLink(?array $body = null): ?array
    {
        return $this->client->request('POST', '/billing/payment-link', body: $body);
    }
}
