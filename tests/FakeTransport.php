<?php

declare(strict_types=1);

namespace Orkosi\Tests;

use Orkosi\Response;
use Orkosi\Transport;

/**
 * A transport that sends nothing: it records what it was asked and answers from a queue, the last answer again
 * for every call after the queue ran out.
 */
final class FakeTransport implements Transport
{
    /** @var list<array{method: string, url: string, headers: array<string, string>, body: ?string, timeout: float}> */
    public array $calls = [];

    /** @var list<Response|\Throwable> */
    private array $answers;

    public function __construct(Response|\Throwable ...$answers)
    {
        $this->answers = $answers === [] ? [self::answer()] : array_values($answers);
    }

    /**
     * An answer of the API: the body is sent as JSON unless it is already text; a 204 has none.
     *
     * @param array<string, string> $headers
     */
    public static function answer(int $status = 200, mixed $body = ['data' => []], array $headers = []): Response
    {
        $text = is_string($body) ? $body : json_encode($body, JSON_THROW_ON_ERROR);
        return new Response($status, $headers, $status === 204 ? '' : $text);
    }

    public function send(string $method, string $url, array $headers, ?string $body, float $timeout): Response
    {
        $this->calls[] = [
            'method' => $method,
            'url' => $url,
            'headers' => $headers,
            'body' => $body,
            'timeout' => $timeout,
        ];
        $next = count($this->answers) > 1 ? array_shift($this->answers) : $this->answers[0];
        if ($next instanceof \Throwable) {
            throw $next;
        }
        return $next;
    }
}
