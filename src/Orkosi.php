<?php

declare(strict_types=1);

namespace Orkosi;

/**
 * The client of the Orkosi API.
 *
 *     $orkosi = new Orkosi();                                   // reads ORKOSI_API_KEY
 *     $products = $orkosi->products->listProducts(['limit' => 10]);
 *
 * Every area of the API is a property (account, products, tasks, social, ads ...) and every route a method of
 * its area: see API.md. The properties come from the generated trait Areas.
 */
class Orkosi
{
    use Areas;

    /** The version of this library, sent as "User-Agent: orkosi-php/<version>". */
    public const VERSION = Version::SDK;
    public const DEFAULT_ORIGIN = 'https://orkosi.com';
    public const API_PREFIX = '/api/v1/public';

    private const OPTIONS = ['apiKey', 'baseUrl', 'timeout', 'maxRetries', 'transport', 'sleep'];
    /** Answers that mean "not processed, try again": the rate limit, and a gateway that did not reach the API. */
    private const RETRY_ALWAYS = [429];
    private const RETRY_WHEN_SAFE = [502, 503, 504];
    private const MAX_RETRY_WAIT = 30.0;
    private const JSON_FLAGS = JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;

    private readonly ?string $apiKey;
    private readonly string $baseUrl;
    private readonly float $timeout;
    private readonly int $maxRetries;
    private readonly Transport $transport;
    private readonly \Closure $sleep;

    /**
     * @param string|array<string, mixed>|null $options An API key, or the options:
     *     - apiKey (string): default the environment variable ORKOSI_API_KEY
     *     - baseUrl (string): the server address; default ORKOSI_API_URL, then https://orkosi.com
     *     - timeout (int|float): the seconds one attempt may take; default 60
     *     - maxRetries (int): repeats after a rate limit (any call) or an unreachable gateway (GET only); default 2
     *     - transport (Transport): what sends the requests; default CurlTransport
     *     - sleep (callable(float): void): what waits between two attempts, given seconds; default usleep
     *
     * @throws \InvalidArgumentException when an option is unknown or has a value that cannot be used
     */
    public function __construct(#[\SensitiveParameter] string|array|null $options = null)
    {
        $o = is_array($options) ? $options : ['apiKey' => $options];
        $unknown = array_diff(array_keys($o), self::OPTIONS);
        if ($unknown !== []) {
            throw new \InvalidArgumentException(
                'Unknown option: ' . implode(', ', $unknown) . '. The options are ' . implode(', ', self::OPTIONS) . '.'
            );
        }
        $timeout = $o['timeout'] ?? 60;
        $maxRetries = $o['maxRetries'] ?? 2;
        $transport = $o['transport'] ?? new CurlTransport();
        $sleep = $o['sleep'] ?? static function (float $seconds): void {
            usleep((int) round($seconds * 1_000_000));
        };
        if ((!is_int($timeout) && !is_float($timeout)) || $timeout <= 0) {
            throw new \InvalidArgumentException('The timeout option is a number of seconds above 0.');
        }
        if (!is_int($maxRetries) || $maxRetries < 0) {
            throw new \InvalidArgumentException('The maxRetries option is a whole number, 0 or more.');
        }
        if (!$transport instanceof Transport) {
            throw new \InvalidArgumentException('The transport option is an object that implements Orkosi\Transport.');
        }
        if (!is_callable($sleep)) {
            throw new \InvalidArgumentException('The sleep option is a callable that takes a number of seconds.');
        }

        $this->apiKey = self::text($o['apiKey'] ?? null, 'apiKey') ?? self::env('ORKOSI_API_KEY');
        $this->baseUrl = self::apiBase(
            self::text($o['baseUrl'] ?? null, 'baseUrl') ?? self::env('ORKOSI_API_URL') ?? self::DEFAULT_ORIGIN
        );
        $this->timeout = (float) $timeout;
        $this->maxRetries = $maxRetries;
        $this->transport = $transport;
        $this->sleep = \Closure::fromCallable($sleep);
        $this->createAreas();
    }

    /**
     * One call to the API. The generated methods use it; it is also the way to reach a route this version of the
     * library does not name yet.
     *
     * @param string $method GET, POST, PATCH, PUT or DELETE
     * @param string $path the route under /api/v1/public, for example /products
     * @param array<string, mixed> $query the query parameters: null is left out, a boolean is true or false, a
     *     list of scalars repeats the key, anything else (a map, a list of maps) is sent as one JSON string
     * @param mixed $body the JSON to send (an array), or null for a request without a body
     * @param bool $auth false for the routes that take no key (signup, health)
     *
     * @return array<mixed>|null the decoded JSON answer, or null when the answer has no content
     *
     * @throws OrkosiError when the API answers with a status outside 2xx, or a key is needed and there is none
     * @throws OrkosiConnectionError when no answer arrives
     */
    public function request(
        string $method,
        string $path,
        array $query = [],
        mixed $body = null,
        bool $auth = true,
    ): ?array {
        $method = strtoupper($method);
        if ($auth && $this->apiKey === null) {
            throw new OrkosiError(
                'No API key: pass the key to new Orkosi() or set ORKOSI_API_KEY. '
                    . 'See https://orkosi.com/docs/ai-agents for how to get one.',
                0,
                'NO_API_KEY',
            );
        }
        $url = $this->baseUrl . $path . self::queryString($query);
        $headers = ['Accept' => 'application/json', 'User-Agent' => 'orkosi-php/' . Version::SDK];
        if ($auth) {
            $headers['Authorization'] = 'Bearer ' . $this->apiKey;
        }
        $payload = null;
        if ($body !== null) {
            $headers['Content-Type'] = 'application/json';
            // An empty PHP array is an empty JSON object here: the API reads a body as an object.
            $payload = $body === [] ? '{}' : json_encode($body, self::JSON_FLAGS | JSON_PRESERVE_ZERO_FRACTION);
        }

        for ($attempt = 0;; $attempt++) {
            $last = $attempt >= $this->maxRetries;
            try {
                $response = $this->transport->send($method, $url, $headers, $payload, $this->timeout);
            } catch (\RuntimeException $cause) {
                // A request that never got an answer is repeated only when repeating it cannot act twice.
                if ($method === 'GET' && !$last) {
                    ($this->sleep)(self::retryWait(null, $attempt));
                    continue;
                }
                throw new OrkosiConnectionError($method . ' ' . $path . ': ' . $cause->getMessage(), $cause);
            }
            $retryable = in_array($response->status, self::RETRY_ALWAYS, true)
                || ($method === 'GET' && in_array($response->status, self::RETRY_WHEN_SAFE, true));
            if ($retryable && !$last) {
                ($this->sleep)(self::retryWait($response, $attempt));
                continue;
            }
            return self::readAnswer($response, $method, $path);
        }
    }

    /**
     * The address of the API from a server address: https://orkosi.com gives https://orkosi.com/api/v1/public.
     */
    public static function apiBase(string $origin): string
    {
        $clean = rtrim($origin, '/');
        return str_ends_with($clean, self::API_PREFIX) ? $clean : $clean . self::API_PREFIX;
    }

    /**
     * Query parameters as the API reads them: an empty value (null) is left out, a boolean is true or false, a
     * list of scalars repeats the key, anything else (a map, a list of maps) is sent as one JSON string.
     *
     * @param array<string|int, mixed> $query
     */
    public static function queryString(array $query): string
    {
        $pairs = [];
        foreach ($query as $key => $value) {
            if ($value === null) {
                continue;
            }
            $isList = is_array($value) && array_is_list($value) && array_filter($value, 'is_scalar') === $value;
            $items = $isList ? $value : [is_scalar($value) ? $value : json_encode($value, self::JSON_FLAGS)];
            foreach ($items as $item) {
                $text = is_bool($item) ? ($item ? 'true' : 'false') : (string) $item;
                $pairs[] = rawurlencode((string) $key) . '=' . rawurlencode($text);
            }
        }
        return $pairs === [] ? '' : '?' . implode('&', $pairs);
    }

    /**
     * What var_dump() and print_r() show of a client: its settings, never the whole key.
     *
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return [
            'apiKey' => $this->apiKey === null ? null : substr($this->apiKey, 0, 3) . '...',
            'baseUrl' => $this->baseUrl,
            'timeout' => $this->timeout,
            'maxRetries' => $this->maxRetries,
        ];
    }

    private static function text(mixed $value, string $option): ?string
    {
        if ($value !== null && !is_string($value)) {
            throw new \InvalidArgumentException('The ' . $option . ' option is a string.');
        }
        $value = trim((string) $value);
        return $value === '' ? null : $value;
    }

    private static function env(string $name): ?string
    {
        foreach ([getenv($name), $_ENV[$name] ?? null, $_SERVER[$name] ?? null] as $value) {
            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }
        return null;
    }

    /**
     * The seconds to wait before the next attempt: the Retry-After header when the answer has one, else 0.5 s
     * doubling, never more than 30 s.
     */
    private static function retryWait(?Response $response, int $attempt): float
    {
        $header = trim($response?->header('retry-after') ?? '');
        $wait = is_numeric($header) ? (float) $header : 0.5 * 2 ** $attempt;
        return min(max($wait, 0.0), self::MAX_RETRY_WAIT);
    }

    /**
     * @return array<mixed>|null
     */
    private static function readAnswer(Response $response, string $method, string $path): ?array
    {
        // Null when the answer has no content or is not JSON (a gateway's HTML or plain text).
        $json = $response->body === '' ? null : json_decode($response->body, true);
        if ($response->status >= 200 && $response->status < 300) {
            return is_array($json) ? $json : null;
        }
        // The public API answers { error, code }; a gateway in front of it may answer { error: { message, code } }
        // or text.
        $fields = is_array($json) ? $json : [];
        $nested = is_array($fields['error'] ?? null) ? $fields['error'] : [];
        $message = $nested['message'] ?? $fields['error'] ?? null;
        $code = $nested['code'] ?? $fields['code'] ?? null;
        throw new OrkosiError(
            sprintf(
                '%s %s: %d %s',
                $method,
                $path,
                $response->status,
                is_string($message) && $message !== '' ? $message : 'request failed'
            ),
            $response->status,
            is_string($code) || is_int($code) ? (string) $code : null,
            $json ?? $response->body,
            $response->header('x-request-id'),
        );
    }
}
