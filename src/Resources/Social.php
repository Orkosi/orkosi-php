<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi\Resources;

use Orkosi\Orkosi;

/**
 * Social publishing: write, schedule and publish posts on the connected accounts
 */
final class Social
{
    public function __construct(private readonly Orkosi $client)
    {
    }

    /**
     * The social accounts connected to the workspace
     *
     * GET /social/accounts
     */
    public function listSocialAccounts(): ?array
    {
        return $this->client->request('GET', '/social/accounts');
    }

    /**
     * Every network a post can go to and what a post may contain on it
     *
     * GET /social/platforms
     */
    public function listSocialPlatforms(): ?array
    {
        return $this->client->request('GET', '/social/platforms');
    }

    /**
     * Which networks take a first comment or a thread, and the limits of a thread part
     *
     * GET /social/capabilities
     */
    public function getSocialCapabilities(): ?array
    {
        return $this->client->request('GET', '/social/capabilities');
    }

    /**
     * The posts of the workspace, newest first
     *
     * GET /social/posts
     * Query: limit, offset, status, product, from, to
     */
    public function listSocialPosts(array $query = []): ?array
    {
        return $this->client->request('GET', '/social/posts', query: $query);
    }

    /**
     * Create a post: a draft, a scheduled post, or published now
     *
     * POST /social/posts
     */
    public function createSocialPost(array $body): ?array
    {
        return $this->client->request('POST', '/social/posts', body: $body);
    }

    /**
     * One post with its outcome on each network
     *
     * GET /social/posts/{id}
     */
    public function getSocialPost(string|int $id): ?array
    {
        return $this->client->request('GET', '/social/posts/' . rawurlencode((string) $id));
    }

    /**
     * Edit or (re)schedule a draft, scheduled or failed post
     *
     * PATCH /social/posts/{id}
     */
    public function updateSocialPost(string|int $id, array $body): ?array
    {
        return $this->client->request('PATCH', '/social/posts/' . rawurlencode((string) $id), body: $body);
    }

    /**
     * Remove a post from the workspace
     *
     * DELETE /social/posts/{id}
     */
    public function deleteSocialPost(string|int $id): ?array
    {
        return $this->client->request('DELETE', '/social/posts/' . rawurlencode((string) $id));
    }

    /**
     * Publish a post now
     *
     * POST /social/posts/{id}/publish
     */
    public function publishSocialPost(string|int $id): ?array
    {
        return $this->client->request('POST', '/social/posts/' . rawurlencode((string) $id) . '/publish');
    }

    /**
     * Cancel a draft, scheduled or failed post
     *
     * POST /social/posts/{id}/cancel
     */
    public function cancelSocialPost(string|int $id): ?array
    {
        return $this->client->request('POST', '/social/posts/' . rawurlencode((string) $id) . '/cancel');
    }

    /**
     * What the networks report for a published post
     *
     * GET /social/posts/{id}/metrics
     */
    public function getSocialPostMetrics(string|int $id): ?array
    {
        return $this->client->request('GET', '/social/posts/' . rawurlencode((string) $id) . '/metrics');
    }

    /**
     * Followers and reach per account, and the posts that did best
     *
     * GET /social/analytics
     * Query: from, to, account_id
     */
    public function getSocialAnalytics(array $query = []): ?array
    {
        return $this->client->request('GET', '/social/analytics', query: $query);
    }

    /**
     * A link the person opens to connect a social account, an ad account or an app
     *
     * POST /connect/handover
     */
    public function createConnectHandover(array $body): ?array
    {
        return $this->client->request('POST', '/connect/handover', body: $body);
    }

    /**
     * The newest connect links of the workspace
     *
     * GET /connect/links
     * Query: limit, offset
     */
    public function listConnectLinks(array $query = []): ?array
    {
        return $this->client->request('GET', '/connect/links', query: $query);
    }

    /**
     * Make a single-use link where one of your users connects a social account
     *
     * POST /connect/links
     */
    public function createConnectLink(array $body): ?array
    {
        return $this->client->request('POST', '/connect/links', body: $body);
    }

    /**
     * One connect link: its state, and the connected account once it completed
     *
     * GET /connect/links/{id}
     */
    public function getConnectLink(string|int $id): ?array
    {
        return $this->client->request('GET', '/connect/links/' . rawurlencode((string) $id));
    }

    /**
     * Revoke a connect link that has not finished
     *
     * DELETE /connect/links/{id}
     */
    public function revokeConnectLink(string|int $id): ?array
    {
        return $this->client->request('DELETE', '/connect/links/' . rawurlencode((string) $id));
    }
}
