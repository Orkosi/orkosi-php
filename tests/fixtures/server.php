<?php

declare(strict_types=1);

// The router of the local server CurlTransportTest starts (php -S 127.0.0.1:<port> server.php): it answers on the
// loopback address only and says back what it received.

$route = (string) parse_url((string) $_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (str_ends_with($route, '/empty')) {
    http_response_code(204);
    return;
}

header('Content-Type: application/json');
header('X-Request-Id: req_local');

if (str_ends_with($route, '/missing')) {
    http_response_code(404);
    echo json_encode(['error' => 'Nothing here', 'code' => 'NOT_FOUND']);
    return;
}

if (str_ends_with($route, '/slow')) {
    usleep(1_500_000);
}

$headers = [];
foreach ($_SERVER as $name => $value) {
    if (str_starts_with($name, 'HTTP_')) {
        $headers[strtolower(str_replace('_', '-', substr($name, 5)))] = $value;
    } elseif ($name === 'CONTENT_TYPE' || $name === 'CONTENT_LENGTH') {
        $headers[strtolower(str_replace('_', '-', $name))] = $value;
    }
}

echo json_encode([
    'method' => $_SERVER['REQUEST_METHOD'],
    'uri' => $_SERVER['REQUEST_URI'],
    'headers' => $headers,
    'body' => file_get_contents('php://input'),
]);
