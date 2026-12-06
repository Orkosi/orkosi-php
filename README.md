# Orkosi PHP library

The official PHP library for the [Orkosi](https://orkosi.com) API. Create products, run tasks, publish to social
networks, manage ads and read analytics from your own code or from an agent you run.

- No dependencies beyond PHP itself: PHP 8.1 or later with the `curl` and `json` extensions.
- Answers are plain associative arrays, as the API sent them.
- Every route of the public API is a method: see the [method reference](API.md).

## Install

The package is installed with [Composer](https://getcomposer.org) from this repository. Add the repository to the
`composer.json` of your project:

```json
{
  "repositories": [{ "type": "vcs", "url": "https://github.com/Orkosi/orkosi-php" }]
}
```

Then require the package:

```bash
composer require orkosi/orkosi-php:dev-main
```

The two steps as commands, for a project that has no `repositories` entry yet:

```bash
composer config repositories.orkosi vcs https://github.com/Orkosi/orkosi-php
composer require orkosi/orkosi-php:dev-main
```

## First call

Get an API key ([how](https://orkosi.com/docs/ai-agents)) and keep it in the `ORKOSI_API_KEY` environment variable.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Orkosi\Orkosi;

$orkosi = new Orkosi(); // reads ORKOSI_API_KEY

$me = $orkosi->account->me()['data'];
print_r($me);

$products = $orkosi->products->listProducts(['limit' => 10])['data'];

$task = $orkosi->tasks->createTask([
    'product_id' => $products[0]['id'],
    'title' => 'Add a pricing page with three plans',
])['data'];
echo $task['id'], ' ', $task['status'], PHP_EOL;
```

The key can be passed instead of read from the environment:

```php
$orkosi = new Orkosi(getenv('MY_ORKOSI_KEY'));
```

## How a method is shaped

One property per area of the API (`account`, `products`, `tasks`, `social`, `ads`, `billing`, `bookings`, `radar`,
`tools` and more), one method per route. The arguments are always in the same order:

1. the values of the route, in order (`getProduct($id)`, `updateAdSet($id, $setId, $body)`);
2. `$body`, the JSON to send as an array, when the route takes one;
3. `$query`, the query parameters as an array, when the route has any.

Every method returns the decoded JSON answer as an associative array, as the API sent it: the keys `data` and `meta`
for a list, the key `data` for one item. An answer without content is `null`.

```php
$orkosi->social->createSocialPost(['content' => 'We are live', 'platforms' => ['linkedin']]);
$orkosi->products->getProductAnalytics(42, ['period' => '30d']);
```

In `$query`, a `null` value is left out, a boolean is sent as `true` or `false`, a list of scalars repeats the key
and anything else (a map, a list of maps) is sent as one JSON string.

A route this version does not name yet is one call away:

```php
$orkosi->request('GET', '/products', ['limit' => 1]); // method, route, query, body
```

## Errors

A status outside 2xx throws an `OrkosiError`:

```php
use Orkosi\OrkosiError;

try {
    $orkosi->products->getProduct(999);
} catch (OrkosiError $e) {
    $e->status; // 404
    $e->errorCode; // 'NOT_FOUND', the stable code of the API
    $e->getMessage(); // 'GET /products/999: 404 Product not found'
    $e->requestId; // quote it when you ask for support
    $e->body; // the answer as the API sent it
}
```

The API's code is in `errorCode` because PHP keeps `getCode()` for an integer; `getCode()` is the HTTP status.

When no answer arrives (network, timeout) the error is an `OrkosiConnectionError`, a kind of `OrkosiError` with
status 0. A call that needs a key and has none fails before it is sent, with `errorCode` `NO_API_KEY`.

## Configuration

```php
use Orkosi\CurlTransport;
use Orkosi\Orkosi;

$orkosi = new Orkosi([
    'apiKey' => 'ak_...', // default: ORKOSI_API_KEY
    'baseUrl' => 'https://orkosi.com', // default: ORKOSI_API_URL, then https://orkosi.com
    'timeout' => 60, // seconds per attempt
    'maxRetries' => 2, // see below
    'transport' => new CurlTransport(), // bring your own HTTP client: implement Orkosi\Transport
]);
```

Retries: a rate limit (429) is waited out and repeated for any call, following the `Retry-After` header. An
unreachable gateway (502, 503, 504) or a network failure is repeated for a read (GET) only, so a write is never
sent twice.

In your own tests, pass a `transport` that answers without the network and a `sleep` callable that does not wait
(`'sleep' => fn (float $seconds) => null`).

## Other ways to use Orkosi

- From an AI assistant: the [MCP server](https://orkosi.com/build-with) at `https://orkosi.com/api/v1/public/mcp`.
- The API document: [OpenAPI 3.1](https://orkosi.com/api/v1/public/openapi.json).
- Documentation: [orkosi.com/docs](https://orkosi.com/docs).

## Support

Questions and problems: [orkosi.com/support](https://orkosi.com/support). Service state:
[status.orkosi.com](https://status.orkosi.com).

## License

[MIT](LICENSE)
