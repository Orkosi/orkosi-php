<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi\Resources;

use Orkosi\Orkosi;

/**
 * The companies area of the API
 */
final class Companies
{
    public function __construct(private readonly Orkosi $client)
    {
    }

    /**
     * List companies
     *
     * GET /companies
     * Query: limit, offset
     */
    public function listCompanies(array $query = []): ?array
    {
        return $this->client->request('GET', '/companies', query: $query);
    }

    /**
     * Create a company
     *
     * POST /companies
     */
    public function createCompany(array $body): ?array
    {
        return $this->client->request('POST', '/companies', body: $body);
    }

    /**
     * Get a company
     *
     * GET /companies/{id}
     */
    public function getCompany(string|int $id): ?array
    {
        return $this->client->request('GET', '/companies/' . rawurlencode((string) $id));
    }

    /**
     * List members
     *
     * GET /companies/{id}/members
     */
    public function listCompanyMembers(string|int $id): ?array
    {
        return $this->client->request('GET', '/companies/' . rawurlencode((string) $id) . '/members');
    }

    /**
     * Add a member
     *
     * POST /companies/{id}/members
     */
    public function addCompanyMember(string|int $id, array $body): ?array
    {
        return $this->client->request('POST', '/companies/' . rawurlencode((string) $id) . '/members', body: $body);
    }

    /**
     * Remove a member
     *
     * DELETE /companies/{id}/members/{userId}
     */
    public function removeCompanyMember(string|int $id, string|int $userId): ?array
    {
        return $this->client->request(
            'DELETE',
            '/companies/' . rawurlencode((string) $id) . '/members/' . rawurlencode((string) $userId),
        );
    }
}
