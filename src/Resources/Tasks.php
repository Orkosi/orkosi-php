<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi\Resources;

use Orkosi\Orkosi;

/**
 * Work orders on a product; Orkosi builds them
 */
final class Tasks
{
    public function __construct(private readonly Orkosi $client)
    {
    }

    /**
     * List tasks
     *
     * GET /tasks
     * Query: limit, offset, status, priority, product_id, assignee
     */
    public function listTasks(array $query = []): ?array
    {
        return $this->client->request('GET', '/tasks', query: $query);
    }

    /**
     * Create a task on a product
     *
     * POST /tasks
     */
    public function createTask(array $body): ?array
    {
        return $this->client->request('POST', '/tasks', body: $body);
    }

    /**
     * Get a task
     *
     * GET /tasks/{id}
     */
    public function getTask(string|int $id): ?array
    {
        return $this->client->request('GET', '/tasks/' . rawurlencode((string) $id));
    }

    /**
     * Update a task
     *
     * PATCH /tasks/{id}
     */
    public function updateTask(string|int $id, array $body): ?array
    {
        return $this->client->request('PATCH', '/tasks/' . rawurlencode((string) $id), body: $body);
    }

    /**
     * Cancel a task (status cancelled)
     *
     * DELETE /tasks/{id}
     */
    public function cancelTask(string|int $id): ?array
    {
        return $this->client->request('DELETE', '/tasks/' . rawurlencode((string) $id));
    }

    /**
     * Approve, reject or answer a task that waits for the person
     *
     * POST /tasks/{id}/decide
     */
    public function decideTask(string|int $id, array $body): ?array
    {
        return $this->client->request('POST', '/tasks/' . rawurlencode((string) $id) . '/decide', body: $body);
    }

    /**
     * The task report as Markdown
     *
     * GET /tasks/{id}/report
     */
    public function getTaskReport(string|int $id): ?array
    {
        return $this->client->request('GET', '/tasks/' . rawurlencode((string) $id) . '/report');
    }
}
