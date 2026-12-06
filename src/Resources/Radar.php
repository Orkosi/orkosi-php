<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi\Resources;

use Orkosi\Orkosi;

/**
 * Brand radar: what is said about a business on the web, Reddit, X and elsewhere, which mentions are harmful, and who
 * is behind each website
 */
final class Radar
{
    public function __construct(private readonly Orkosi $client)
    {
    }

    /**
     * The brand radar of one product
     *
     * GET /radar
     * Query: product_slug
     */
    public function getBrandRadar(array $query = []): ?array
    {
        return $this->client->request('GET', '/radar', query: $query);
    }

    /**
     * Set the brand radar up for a product, or change what it watches
     *
     * PUT /radar/monitor
     */
    public function saveBrandRadarMonitor(array $body): ?array
    {
        return $this->client->request('PUT', '/radar/monitor', body: $body);
    }

    /**
     * Every monitor of the workspace
     *
     * GET /radar/monitors
     */
    public function listBrandRadarMonitors(): ?array
    {
        return $this->client->request('GET', '/radar/monitors');
    }

    /**
     * One monitor: figures, last scans, the watched website
     *
     * GET /radar/monitors/{id}
     */
    public function getBrandRadarMonitor(string|int $id): ?array
    {
        return $this->client->request('GET', '/radar/monitors/' . rawurlencode((string) $id));
    }

    /**
     * The last scans of a monitor
     *
     * GET /radar/monitors/{id}/scans
     */
    public function listBrandRadarScans(string|int $id): ?array
    {
        return $this->client->request('GET', '/radar/monitors/' . rawurlencode((string) $id) . '/scans');
    }

    /**
     * Start a scan now
     *
     * POST /radar/monitors/{id}/scans
     */
    public function startBrandRadarScan(string|int $id): ?array
    {
        return $this->client->request('POST', '/radar/monitors/' . rawurlencode((string) $id) . '/scans');
    }

    /**
     * The mentions a monitor holds
     *
     * GET /radar/monitors/{id}/mentions
     * Query: source, sentiment, harmful, status, q, limit, offset
     */
    public function listBrandRadarMentions(string|int $id, array $query = []): ?array
    {
        return $this->client->request(
            'GET',
            '/radar/monitors/' . rawurlencode((string) $id) . '/mentions',
            query: $query,
        );
    }

    /**
     * What the watched website shows to the outside
     *
     * GET /radar/monitors/{id}/site
     * Query: fresh
     */
    public function getBrandRadarOwnSite(string|int $id, array $query = []): ?array
    {
        return $this->client->request('GET', '/radar/monitors/' . rawurlencode((string) $id) . '/site', query: $query);
    }

    /**
     * One mention with what is known about its website
     *
     * GET /radar/mentions/{id}
     * Query: fresh
     */
    public function getBrandRadarMention(string|int $id, array $query = []): ?array
    {
        return $this->client->request('GET', '/radar/mentions/' . rawurlencode((string) $id), query: $query);
    }

    /**
     * Mark a mention reviewed, dismissed or new again
     *
     * PATCH /radar/mentions/{id}
     */
    public function updateBrandRadarMention(string|int $id, array $body): ?array
    {
        return $this->client->request('PATCH', '/radar/mentions/' . rawurlencode((string) $id), body: $body);
    }

    /**
     * Hand a mention to the product’s agents as a task
     *
     * POST /radar/mentions/{id}/task
     */
    public function createBrandRadarMentionTask(string|int $id): ?array
    {
        return $this->client->request('POST', '/radar/mentions/' . rawurlencode((string) $id) . '/task');
    }
}
