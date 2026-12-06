<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi\Resources;

use Orkosi\Orkosi;

/**
 * Ads: campaigns, ad sets, ads and creatives, put live on Meta
 */
final class Ads
{
    public function __construct(private readonly Orkosi $client)
    {
    }

    /**
     * The ad accounts a campaign can run on
     *
     * GET /ads/accounts
     */
    public function listAdAccounts(): ?array
    {
        return $this->client->request('GET', '/ads/accounts');
    }

    /**
     * The objectives a campaign can have
     *
     * GET /ads/objectives
     */
    public function listAdObjectives(): ?array
    {
        return $this->client->request('GET', '/ads/objectives');
    }

    /**
     * Find interests or places to target
     *
     * GET /ads/targeting/search
     * Query: q, type, country, limit
     */
    public function searchAdTargeting(array $query = []): ?array
    {
        return $this->client->request('GET', '/ads/targeting/search', query: $query);
    }

    /**
     * The campaigns of the workspace, newest first
     *
     * GET /ads/campaigns
     * Query: limit, offset, status, product, provider
     */
    public function listAdCampaigns(array $query = []): ?array
    {
        return $this->client->request('GET', '/ads/campaigns', query: $query);
    }

    /**
     * Create a campaign as a draft
     *
     * POST /ads/campaigns
     */
    public function createAdCampaign(array $body): ?array
    {
        return $this->client->request('POST', '/ads/campaigns', body: $body);
    }

    /**
     * One campaign with its ad sets and ads
     *
     * GET /ads/campaigns/{id}
     */
    public function getAdCampaign(string|int $id): ?array
    {
        return $this->client->request('GET', '/ads/campaigns/' . rawurlencode((string) $id));
    }

    /**
     * Change a campaign
     *
     * PATCH /ads/campaigns/{id}
     */
    public function updateAdCampaign(string|int $id, array $body): ?array
    {
        return $this->client->request('PATCH', '/ads/campaigns/' . rawurlencode((string) $id), body: $body);
    }

    /**
     * Remove a campaign
     *
     * DELETE /ads/campaigns/{id}
     */
    public function deleteAdCampaign(string|int $id): ?array
    {
        return $this->client->request('DELETE', '/ads/campaigns/' . rawurlencode((string) $id));
    }

    /**
     * Put a campaign live on Meta: real spend starts
     *
     * POST /ads/campaigns/{id}/publish
     */
    public function publishAdCampaign(string|int $id, array $body): ?array
    {
        return $this->client->request('POST', '/ads/campaigns/' . rawurlencode((string) $id) . '/publish', body: $body);
    }

    /**
     * Pause a live campaign: the spend stops
     *
     * POST /ads/campaigns/{id}/pause
     */
    public function pauseAdCampaign(string|int $id): ?array
    {
        return $this->client->request('POST', '/ads/campaigns/' . rawurlencode((string) $id) . '/pause');
    }

    /**
     * Resume a paused campaign: the spend starts again
     *
     * POST /ads/campaigns/{id}/resume
     */
    public function resumeAdCampaign(string|int $id, array $body): ?array
    {
        return $this->client->request('POST', '/ads/campaigns/' . rawurlencode((string) $id) . '/resume', body: $body);
    }

    /**
     * Impressions, reach, clicks, conversions and spend of a campaign
     *
     * GET /ads/campaigns/{id}/metrics
     * Query: from, to, granularity
     */
    public function getAdCampaignMetrics(string|int $id, array $query = []): ?array
    {
        return $this->client->request(
            'GET',
            '/ads/campaigns/' . rawurlencode((string) $id) . '/metrics',
            query: $query,
        );
    }

    /**
     * The ad sets of a campaign
     *
     * GET /ads/campaigns/{id}/adsets
     */
    public function listAdSets(string|int $id): ?array
    {
        return $this->client->request('GET', '/ads/campaigns/' . rawurlencode((string) $id) . '/adsets');
    }

    /**
     * Add an ad set: an audience and its budget
     *
     * POST /ads/campaigns/{id}/adsets
     */
    public function createAdSet(string|int $id, array $body): ?array
    {
        return $this->client->request('POST', '/ads/campaigns/' . rawurlencode((string) $id) . '/adsets', body: $body);
    }

    /**
     * Change an ad set
     *
     * PATCH /ads/campaigns/{id}/adsets/{setId}
     */
    public function updateAdSet(string|int $id, string|int $setId, array $body): ?array
    {
        return $this->client->request(
            'PATCH',
            '/ads/campaigns/' . rawurlencode((string) $id) . '/adsets/' . rawurlencode((string) $setId),
            body: $body,
        );
    }

    /**
     * Remove an ad set
     *
     * DELETE /ads/campaigns/{id}/adsets/{setId}
     */
    public function deleteAdSet(string|int $id, string|int $setId): ?array
    {
        return $this->client->request(
            'DELETE',
            '/ads/campaigns/' . rawurlencode((string) $id) . '/adsets/' . rawurlencode((string) $setId),
        );
    }

    /**
     * The ads of a campaign
     *
     * GET /ads/campaigns/{id}/ads
     */
    public function listAds(string|int $id): ?array
    {
        return $this->client->request('GET', '/ads/campaigns/' . rawurlencode((string) $id) . '/ads');
    }

    /**
     * Add an ad: a creative shown to an ad set
     *
     * POST /ads/campaigns/{id}/ads
     */
    public function createAd(string|int $id, array $body): ?array
    {
        return $this->client->request('POST', '/ads/campaigns/' . rawurlencode((string) $id) . '/ads', body: $body);
    }

    /**
     * Change an ad
     *
     * PATCH /ads/campaigns/{id}/ads/{adId}
     */
    public function updateAd(string|int $id, string|int $adId, array $body): ?array
    {
        return $this->client->request(
            'PATCH',
            '/ads/campaigns/' . rawurlencode((string) $id) . '/ads/' . rawurlencode((string) $adId),
            body: $body,
        );
    }

    /**
     * Remove an ad
     *
     * DELETE /ads/campaigns/{id}/ads/{adId}
     */
    public function deleteAd(string|int $id, string|int $adId): ?array
    {
        return $this->client->request(
            'DELETE',
            '/ads/campaigns/' . rawurlencode((string) $id) . '/ads/' . rawurlencode((string) $adId),
        );
    }

    /**
     * The creatives of the workspace: the text and picture of an ad
     *
     * GET /ads/creatives
     * Query: limit, offset, product, status
     */
    public function listAdCreatives(array $query = []): ?array
    {
        return $this->client->request('GET', '/ads/creatives', query: $query);
    }

    /**
     * Add a creative from text and a picture or video you already have
     *
     * POST /ads/creatives
     */
    public function createAdCreative(array $body): ?array
    {
        return $this->client->request('POST', '/ads/creatives', body: $body);
    }

    /**
     * One creative
     *
     * GET /ads/creatives/{id}
     */
    public function getAdCreative(string|int $id): ?array
    {
        return $this->client->request('GET', '/ads/creatives/' . rawurlencode((string) $id));
    }

    /**
     * Change a creative
     *
     * PATCH /ads/creatives/{id}
     */
    public function updateAdCreative(string|int $id, array $body): ?array
    {
        return $this->client->request('PATCH', '/ads/creatives/' . rawurlencode((string) $id), body: $body);
    }

    /**
     * Remove a creative
     *
     * DELETE /ads/creatives/{id}
     */
    public function deleteAdCreative(string|int $id): ?array
    {
        return $this->client->request('DELETE', '/ads/creatives/' . rawurlencode((string) $id));
    }

    /**
     * Every campaign added up: totals, the daily series and the campaigns
     *
     * GET /ads/metrics/overview
     * Query: from, to, product
     */
    public function getAdsOverview(array $query = []): ?array
    {
        return $this->client->request('GET', '/ads/metrics/overview', query: $query);
    }

    /**
     * Pacing per campaign: budget, spent, share of the cap, projected spend and alerts
     *
     * GET /ads/budget
     * Query: from, to, product
     */
    public function getAdsBudget(array $query = []): ?array
    {
        return $this->client->request('GET', '/ads/budget', query: $query);
    }
}
