<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi\Resources;

use Orkosi\Orkosi;

/**
 * The products (apps, sites, SaaS) of the workspace
 */
final class Products
{
    public function __construct(private readonly Orkosi $client)
    {
    }

    /**
     * List products
     *
     * GET /products
     * Query: limit, offset, status
     */
    public function listProducts(array $query = []): ?array
    {
        return $this->client->request('GET', '/products', query: $query);
    }

    /**
     * Create a product
     *
     * POST /products
     */
    public function createProduct(array $body): ?array
    {
        return $this->client->request('POST', '/products', body: $body);
    }

    /**
     * Get a product
     *
     * GET /products/{id}
     */
    public function getProduct(string|int $id): ?array
    {
        return $this->client->request('GET', '/products/' . rawurlencode((string) $id));
    }

    /**
     * Rename, describe, pause, resume or archive a product
     *
     * PATCH /products/{id}
     */
    public function updateProduct(string|int $id, array $body): ?array
    {
        return $this->client->request('PATCH', '/products/' . rawurlencode((string) $id), body: $body);
    }

    /**
     * Archive a product (nothing is deleted)
     *
     * DELETE /products/{id}
     */
    public function archiveProduct(string|int $id): ?array
    {
        return $this->client->request('DELETE', '/products/' . rawurlencode((string) $id));
    }

    /**
     * Status of a product: hosting environments, latest builds/deploys and tasks
     *
     * GET /products/{id}/status
     */
    public function getProductStatus(string|int $id): ?array
    {
        return $this->client->request('GET', '/products/' . rawurlencode((string) $id) . '/status');
    }

    /**
     * Analytics of a product: visitors, visits, pageviews, bounce rate, visit duration and the chart
     *
     * GET /products/{id}/analytics
     * Query: period, date, from, to, tz, interval, compare, filters
     */
    public function getProductAnalytics(string|int $id, array $query = []): ?array
    {
        return $this->client->request('GET', '/products/' . rawurlencode((string) $id) . '/analytics', query: $query);
    }

    /**
     * Analytics of a product grouped by one dimension (pages, sources, countries, devices, events…)
     *
     * GET /products/{id}/analytics/breakdown
     * Query: dimension, period, date, from, to, tz, interval, compare, filters, limit, offset, search
     */
    public function getProductAnalyticsBreakdown(string|int $id, array $query = []): ?array
    {
        return $this->client->request(
            'GET',
            '/products/' . rawurlencode((string) $id) . '/analytics/breakdown',
            query: $query,
        );
    }

    /**
     * Revenue of a product by source: which channel the visitors, sign-ups, customers and revenue came from
     *
     * GET /products/{id}/revenue-sources
     * Query: range, by, model
     */
    public function getProductRevenueSources(string|int $id, array $query = []): ?array
    {
        return $this->client->request(
            'GET',
            '/products/' . rawurlencode((string) $id) . '/revenue-sources',
            query: $query,
        );
    }
}
