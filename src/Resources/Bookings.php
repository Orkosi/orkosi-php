<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi\Resources;

use Orkosi\Orkosi;

/**
 * The appointment book of a product: services, team, free times, appointments and clients
 */
final class Bookings
{
    public function __construct(private readonly Orkosi $client)
    {
    }

    /**
     * The services that can be booked
     *
     * GET /bookings/services
     * Query: product_id
     */
    public function listBookingServices(array $query = []): ?array
    {
        return $this->client->request('GET', '/bookings/services', query: $query);
    }

    /**
     * The team members that can be given an appointment
     *
     * GET /bookings/staff
     * Query: product_id
     */
    public function listBookingStaff(array $query = []): ?array
    {
        return $this->client->request('GET', '/bookings/staff', query: $query);
    }

    /**
     * The free times of a service, day by day
     *
     * GET /bookings/availability
     * Query: product_id, service_id, staff_id, from, days
     */
    public function getBookingAvailability(array $query = []): ?array
    {
        return $this->client->request('GET', '/bookings/availability', query: $query);
    }

    /**
     * The appointments, by start time
     *
     * GET /bookings/appointments
     * Query: product_id, from, to, status, staff_id, include_cancelled, limit, offset
     */
    public function listBookingAppointments(array $query = []): ?array
    {
        return $this->client->request('GET', '/bookings/appointments', query: $query);
    }

    /**
     * Book a client into a free time
     *
     * POST /bookings/appointments
     * Query: product_id
     */
    public function createBookingAppointment(array $body, array $query = []): ?array
    {
        return $this->client->request('POST', '/bookings/appointments', query: $query, body: $body);
    }

    /**
     * One appointment, by its id or its reference code
     *
     * GET /bookings/appointments/{id}
     * Query: product_id
     */
    public function getBookingAppointment(string|int $id, array $query = []): ?array
    {
        return $this->client->request('GET', '/bookings/appointments/' . rawurlencode((string) $id), query: $query);
    }

    /**
     * Move an appointment, hand it to someone else, mark it or edit its note
     *
     * PATCH /bookings/appointments/{id}
     * Query: product_id
     */
    public function updateBookingAppointment(string|int $id, array $body, array $query = []): ?array
    {
        return $this->client->request(
            'PATCH',
            '/bookings/appointments/' . rawurlencode((string) $id),
            query: $query,
            body: $body,
        );
    }

    /**
     * Cancel an appointment
     *
     * POST /bookings/appointments/{id}/cancel
     * Query: product_id
     */
    public function cancelBookingAppointment(string|int $id, array $body, array $query = []): ?array
    {
        return $this->client->request(
            'POST',
            '/bookings/appointments/' . rawurlencode((string) $id) . '/cancel',
            query: $query,
            body: $body,
        );
    }

    /**
     * The clients of the business, by name
     *
     * GET /bookings/clients
     * Query: product_id, q, limit, offset
     */
    public function listBookingClients(array $query = []): ?array
    {
        return $this->client->request('GET', '/bookings/clients', query: $query);
    }
}
