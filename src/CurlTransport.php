<?php

declare(strict_types=1);

namespace Orkosi;

/**
 * The transport the client uses by default: PHP's cURL extension, one connection kept open between calls.
 */
final class CurlTransport implements Transport
{
    /** The methods that say how long their body is even when they have none, as a browser's fetch does. */
    private const METHODS_WITH_BODY = ['POST', 'PUT', 'PATCH'];

    private ?\CurlHandle $handle = null;

    public function send(string $method, string $url, array $headers, ?string $body, float $timeout): Response
    {
        $handle = $this->handle ?? curl_init();
        if ($handle === false) {
            throw new \RuntimeException('cURL could not start');
        }
        $this->handle = $handle;
        curl_reset($handle);

        // An empty "Expect:" stops cURL from waiting for a "100 Continue" before it sends a large body.
        $lines = ['Expect:'];
        foreach ($headers as $name => $value) {
            $lines[] = $name . ': ' . $value;
        }
        $answerHeaders = [];
        $options = [
            CURLOPT_URL => $url,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_ENCODING => '',
            CURLOPT_NOSIGNAL => true,
            CURLOPT_TIMEOUT_MS => max(1, (int) round($timeout * 1000)),
            CURLOPT_HEADERFUNCTION => static function ($unused, string $line) use (&$answerHeaders): int {
                if (str_starts_with($line, 'HTTP/')) {
                    // A new status line (after a "100 Continue"): the headers that follow are the ones that count.
                    $answerHeaders = [];
                } elseif (str_contains($line, ':')) {
                    [$name, $value] = explode(':', $line, 2);
                    $name = strtolower(trim($name));
                    $answerHeaders[$name] = isset($answerHeaders[$name])
                        ? $answerHeaders[$name] . ', ' . trim($value)
                        : trim($value);
                }
                return strlen($line);
            },
        ];
        if ($body !== null) {
            $options[CURLOPT_POSTFIELDS] = $body;
        } elseif (in_array($method, self::METHODS_WITH_BODY, true)) {
            // "Content-Length: 0", and no form Content-Type added by cURL.
            $options[CURLOPT_POSTFIELDS] = '';
            $lines[] = 'Content-Type:';
        }
        if ($method === 'HEAD') {
            $options[CURLOPT_NOBODY] = true;
        }
        $options[CURLOPT_HTTPHEADER] = $lines;
        curl_setopt_array($handle, $options);

        $text = curl_exec($handle);
        if ($text === false) {
            $number = curl_errno($handle);
            $reason = curl_error($handle);
            // The connection is in an unknown state: the next call opens a new one.
            $this->handle = null;
            throw new \RuntimeException(
                $number === CURLE_OPERATION_TIMEDOUT
                    ? sprintf('no answer within %s s', $timeout)
                    : ($reason !== '' ? $reason : 'cURL error ' . $number),
                $number,
            );
        }
        return new Response((int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE), $answerHeaders, (string) $text);
    }
}
