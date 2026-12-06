<?php

declare(strict_types=1);

namespace Orkosi\Tests;

use Orkosi\Orkosi;
use Orkosi\OrkosiConnectionError;
use Orkosi\OrkosiError;
use Orkosi\Response;
use Orkosi\Version;
use PHPUnit\Framework\TestCase;

/**
 * The client, offline: every call goes to a FakeTransport and every wait to a list.
 */
final class OrkosiTest extends TestCase
{
    private const API = 'https://orkosi.com/api/v1/public';
    private const ENVIRONMENT = ['ORKOSI_API_KEY', 'ORKOSI_API_URL'];

    /** @var list<float> the seconds the client asked to wait between attempts */
    private array $waits = [];

    /** @var array<string, string|false> */
    private array $environment = [];

    protected function setUp(): void
    {
        foreach (self::ENVIRONMENT as $name) {
            $this->environment[$name] = getenv($name);
            self::setEnvironment($name, null);
        }
    }

    protected function tearDown(): void
    {
        foreach ($this->environment as $name => $value) {
            self::setEnvironment($name, $value === false ? null : $value);
        }
    }

    private static function setEnvironment(string $name, ?string $value): void
    {
        putenv($value === null ? $name : $name . '=' . $value);
        unset($_ENV[$name], $_SERVER[$name]);
    }

    /**
     * @param array<string, mixed> $options
     */
    private function client(FakeTransport $transport, array $options = []): Orkosi
    {
        return new Orkosi($options + [
            'apiKey' => 'ak_test',
            'transport' => $transport,
            'sleep' => function (float $seconds): void {
                $this->waits[] = $seconds;
            },
        ]);
    }

    /**
     * Runs the call and returns the OrkosiError it must raise.
     */
    private function errorOf(callable $call): OrkosiError
    {
        try {
            $call();
        } catch (OrkosiError $error) {
            return $error;
        }
        self::fail('The call raised no OrkosiError.');
    }

    public function testACallCarriesTheKeyTheLibraryNameAndTheRouteUnderThePrefix(): void
    {
        $transport = new FakeTransport(FakeTransport::answer(200, ['data' => ['plan' => 'free']]));
        $answer = $this->client($transport)->account->me();

        self::assertSame(['data' => ['plan' => 'free']], $answer);
        self::assertCount(1, $transport->calls);
        $call = $transport->calls[0];
        self::assertSame(self::API . '/me', $call['url']);
        self::assertSame('GET', $call['method']);
        self::assertSame('Bearer ak_test', $call['headers']['Authorization']);
        self::assertSame('application/json', $call['headers']['Accept']);
        self::assertMatchesRegularExpression('/^orkosi-php\/\d+\.\d+\.\d+$/', $call['headers']['User-Agent']);
        self::assertSame('orkosi-php/' . Version::SDK, $call['headers']['User-Agent']);
        self::assertSame(Version::SDK, Orkosi::VERSION);
        self::assertNull($call['body']);
        self::assertArrayNotHasKey('Content-Type', $call['headers']);
        self::assertSame(60.0, $call['timeout']);
    }

    public function testTheKeyAloneMakesAClientAndPrintingTheClientNeverShowsIt(): void
    {
        $printed = print_r(new Orkosi('ak_test_not_a_real_key'), true);
        self::assertStringContainsString('ak_...', $printed);
        self::assertStringContainsString('https://orkosi.com/api/v1/public', $printed);
        self::assertStringNotContainsString('ak_test_not_a_real_key', $printed);
    }

    public function testPathValuesAreEncodedAndTheBodyIsJson(): void
    {
        $transport = new FakeTransport();
        $orkosi = $this->client($transport);

        $orkosi->products->updateProduct('a/b c', ['name' => 'Shop', 'tags' => ['a', 'b'], 'url' => 'https://x.y/z']);
        $call = $transport->calls[0];
        self::assertSame(self::API . '/products/a%2Fb%20c', $call['url']);
        self::assertSame('PATCH', $call['method']);
        self::assertSame('application/json', $call['headers']['Content-Type']);
        self::assertSame('{"name":"Shop","tags":["a","b"],"url":"https://x.y/z"}', $call['body']);

        $orkosi->ads->updateAdSet(7, 'set 1', ['daily_budget' => 12.0]);
        self::assertSame(self::API . '/ads/campaigns/7/adsets/set%201', $transport->calls[1]['url']);
        self::assertSame('{"daily_budget":12.0}', $transport->calls[1]['body']);

        // An empty PHP array is an empty JSON object, and a body left out is not sent at all.
        $orkosi->protocols->runProtocol(3, []);
        self::assertSame('{}', $transport->calls[2]['body']);
        $orkosi->protocols->runProtocol(3);
        self::assertNull($transport->calls[3]['body']);
        self::assertArrayNotHasKey('Content-Type', $transport->calls[3]['headers']);
    }

    public function testTheQueryFollowsTheThreeRules(): void
    {
        $transport = new FakeTransport();
        $this->client($transport)->products->listProducts([
            'limit' => 5,
            'status' => null,
            'archived' => false,
            'live' => true,
            'tag' => ['a', 'b'],
            'none' => [],
            'filters' => [['dim' => 'page']],
            'where' => ['plan' => 'pro'],
            'search' => 'a b&c',
        ]);

        [$address, $query] = explode('?', $transport->calls[0]['url'], 2);
        self::assertSame(self::API . '/products', $address);
        $pairs = array_map(
            static fn (string $pair): array => array_map('rawurldecode', explode('=', $pair, 2)),
            explode('&', $query),
        );
        self::assertSame(
            [
                ['limit', '5'],
                // status is empty: left out. A boolean is the word, not 1 or an empty text.
                ['archived', 'false'],
                ['live', 'true'],
                // A list of scalars repeats the key.
                ['tag', 'a'],
                ['tag', 'b'],
                // Anything else is one JSON string.
                ['filters', '[{"dim":"page"}]'],
                ['where', '{"plan":"pro"}'],
                ['search', 'a b&c'],
            ],
            $pairs,
        );
        self::assertStringContainsString('search=a%20b%26c', $query);

        $this->client($transport)->products->listProducts();
        self::assertSame(self::API . '/products', $transport->calls[1]['url']);
    }

    public function testSignupNeedsNoKeyEveryOtherCallRefusesToLeaveWithoutOne(): void
    {
        $transport = new FakeTransport(FakeTransport::answer(201, ['data' => ['api_key' => 'ak_new']]));
        $orkosi = $this->client($transport, ['apiKey' => '']);

        $error = $this->errorOf(static fn () => $orkosi->account->me());
        self::assertSame('NO_API_KEY', $error->errorCode);
        self::assertSame(0, $error->status);
        self::assertNotInstanceOf(OrkosiConnectionError::class, $error);
        self::assertCount(0, $transport->calls);

        self::assertSame(['data' => ['api_key' => 'ak_new']], $orkosi->account->signup(['email' => 'ada@example.com']));
        self::assertSame(self::API . '/signup', $transport->calls[0]['url']);
        self::assertSame('POST', $transport->calls[0]['method']);
        self::assertArrayNotHasKey('Authorization', $transport->calls[0]['headers']);

        $orkosi->meta->health();
        self::assertArrayNotHasKey('Authorization', $transport->calls[1]['headers']);
    }

    public function testTheKeyAndTheServerDefaultToTheEnvironment(): void
    {
        self::setEnvironment('ORKOSI_API_KEY', 'ak_from_env');
        self::setEnvironment('ORKOSI_API_URL', 'http://localhost:4000');
        $transport = new FakeTransport();

        (new Orkosi(['transport' => $transport]))->account->me();
        self::assertSame('http://localhost:4000/api/v1/public/me', $transport->calls[0]['url']);
        self::assertSame('Bearer ak_from_env', $transport->calls[0]['headers']['Authorization']);

        // What is passed wins over the environment.
        $this->client($transport, ['baseUrl' => 'https://example.test'])->account->me();
        self::assertSame('https://example.test/api/v1/public/me', $transport->calls[1]['url']);
        self::assertSame('Bearer ak_test', $transport->calls[1]['headers']['Authorization']);
    }

    public function testAnErrorAnswerBecomesAnOrkosiErrorWithTheStatusTheCodeAndTheRequestId(): void
    {
        $body = ['error' => 'Product not found', 'code' => 'NOT_FOUND'];
        $transport = new FakeTransport(FakeTransport::answer(404, $body, ['X-Request-Id' => 'req_1']));
        $error = $this->errorOf(fn () => $this->client($transport)->products->getProduct(9));

        self::assertSame(404, $error->status);
        self::assertSame(404, $error->getCode());
        self::assertSame('NOT_FOUND', $error->errorCode);
        self::assertSame('req_1', $error->requestId);
        self::assertSame($body, $error->body);
        self::assertSame('GET /products/9: 404 Product not found', $error->getMessage());
        self::assertCount(1, $transport->calls);
    }

    public function testANestedErrorAndAnAnswerThatIsNotJsonAreReadToo(): void
    {
        $nested = ['error' => ['message' => 'Name is required', 'code' => 'VALIDATION_ERROR']];
        $error = $this->errorOf(
            fn () => $this->client(new FakeTransport(FakeTransport::answer(422, $nested)))
                ->products->createProduct(['name' => ''])
        );
        self::assertSame(422, $error->status);
        self::assertSame('VALIDATION_ERROR', $error->errorCode);
        self::assertSame('POST /products: 422 Name is required', $error->getMessage());
        self::assertNull($error->requestId);

        $error = $this->errorOf(
            fn () => $this->client(new FakeTransport(FakeTransport::answer(500, '<html>Bad gateway</html>')))
                ->account->me()
        );
        self::assertSame(500, $error->status);
        self::assertNull($error->errorCode);
        self::assertSame('<html>Bad gateway</html>', $error->body);
        self::assertSame('GET /me: 500 request failed', $error->getMessage());
    }

    public function testARateLimitIsWaitedOutAndRepeatedForAnyMethodUpToMaxRetries(): void
    {
        $body = ['error' => 'Slow down', 'code' => 'RATE_LIMITED'];
        $limited = FakeTransport::answer(429, $body, ['Retry-After' => '3']);
        $first = new FakeTransport($limited, FakeTransport::answer(201, ['data' => ['id' => 1]]));
        self::assertSame(['data' => ['id' => 1]], $this->client($first)->tasks->createTask(['title' => 'x']));
        self::assertCount(2, $first->calls);
        self::assertSame($first->calls[0], $first->calls[1]);
        self::assertSame([3.0], $this->waits);

        $this->waits = [];
        $always = new FakeTransport($limited);
        $error = $this->errorOf(
            fn () => $this->client($always, ['maxRetries' => 1])->tasks->createTask(['title' => 'x'])
        );
        self::assertSame(429, $error->status);
        self::assertSame('RATE_LIMITED', $error->errorCode);
        self::assertCount(2, $always->calls);
        self::assertSame([3.0], $this->waits);

        $never = new FakeTransport($limited);
        $this->errorOf(fn () => $this->client($never, ['maxRetries' => 0])->tasks->createTask(['title' => 'x']));
        self::assertCount(1, $never->calls);
    }

    public function testTheWaitDoublesFromHalfASecondAndNeverPassesThirtySeconds(): void
    {
        $plain = new FakeTransport(FakeTransport::answer(429, ['error' => 'Slow down']));
        $this->errorOf(fn () => $this->client($plain, ['maxRetries' => 3])->account->me());
        self::assertCount(4, $plain->calls);
        self::assertSame([0.5, 1.0, 2.0], $this->waits);

        $this->waits = [];
        $long = new FakeTransport(FakeTransport::answer(429, ['error' => 'Slow down'], ['retry-after' => '120']));
        $this->errorOf(fn () => $this->client($long, ['maxRetries' => 1])->account->me());
        self::assertSame([30.0], $this->waits);
    }

    public function testAnUnreachableGatewayIsRepeatedForAReadAndNeverForAWrite(): void
    {
        $down = FakeTransport::answer(503, 'upstream down', ['Retry-After' => '0']);
        $read = new FakeTransport($down, FakeTransport::answer(200, ['data' => []]));
        self::assertSame(['data' => []], $this->client($read)->products->listProducts());
        self::assertCount(2, $read->calls);
        self::assertSame([0.0], $this->waits);

        $write = new FakeTransport($down);
        $error = $this->errorOf(fn () => $this->client($write)->products->createProduct(['name' => 'x']));
        self::assertSame(503, $error->status);
        self::assertSame('upstream down', $error->body);
        self::assertCount(1, $write->calls);

        foreach ([502, 504] as $status) {
            $gateway = new FakeTransport(FakeTransport::answer($status, ''));
            $error = $this->errorOf(fn () => $this->client($gateway)->products->listProducts());
            self::assertSame($status, $error->status);
            self::assertCount(3, $gateway->calls, 'a read is sent once and repeated twice');
        }
    }

    public function testANetworkFailureOnAWriteIsAConnectionErrorRaisedOnce(): void
    {
        $cause = new \RuntimeException('Could not resolve host: orkosi.com');
        $transport = new FakeTransport($cause);
        $error = $this->errorOf(fn () => $this->client($transport)->tasks->createTask(['title' => 'x']));

        self::assertInstanceOf(OrkosiConnectionError::class, $error);
        self::assertSame(0, $error->status);
        self::assertSame('CONNECTION_ERROR', $error->errorCode);
        self::assertSame('POST /tasks: Could not resolve host: orkosi.com', $error->getMessage());
        self::assertSame($cause, $error->getPrevious());
        self::assertCount(1, $transport->calls);
        self::assertSame([], $this->waits);
    }

    public function testANetworkFailureOnAReadIsRepeatedThenRaised(): void
    {
        $recovers = new FakeTransport(new \RuntimeException('reset'), FakeTransport::answer(200, ['data' => []]));
        self::assertSame(['data' => []], $this->client($recovers)->products->listProducts());
        self::assertCount(2, $recovers->calls);

        $this->waits = [];
        $down = new FakeTransport(new \RuntimeException('reset'));
        $error = $this->errorOf(fn () => $this->client($down)->products->listProducts());
        self::assertInstanceOf(OrkosiConnectionError::class, $error);
        self::assertCount(3, $down->calls);
        self::assertSame([0.5, 1.0], $this->waits);
    }

    public function testTheServerAddressIsAnOptionWithOrWithoutThePrefixAndAnEmptyAnswerIsNull(): void
    {
        $transport = new FakeTransport(FakeTransport::answer(204));

        self::assertNull($this->client($transport, ['baseUrl' => 'http://localhost:3000/'])->meta->health());
        self::assertSame('http://localhost:3000/api/v1/public/health', $transport->calls[0]['url']);

        $prefixed = $this->client($transport, ['baseUrl' => 'http://localhost:3000/api/v1/public']);
        self::assertNull($prefixed->request('GET', '/me'));
        self::assertSame('http://localhost:3000/api/v1/public/me', $transport->calls[1]['url']);

        self::assertNull($this->client(new FakeTransport(new Response(200)))->products->archiveProduct(4));
    }

    public function testTheGenericCallReachesAnyRoute(): void
    {
        $transport = new FakeTransport();
        $orkosi = $this->client($transport, ['timeout' => 5]);

        $orkosi->request('get', '/products', ['limit' => 1]);
        self::assertSame('GET', $transport->calls[0]['method']);
        self::assertSame(self::API . '/products?limit=1', $transport->calls[0]['url']);
        self::assertSame(5.0, $transport->calls[0]['timeout']);

        $orkosi->request('POST', '/new/route', ['dry' => true], ['name' => 'x'], false);
        self::assertSame(self::API . '/new/route?dry=true', $transport->calls[1]['url']);
        self::assertSame('{"name":"x"}', $transport->calls[1]['body']);
        self::assertArrayNotHasKey('Authorization', $transport->calls[1]['headers']);
    }

    public function testAnOptionThatCannotBeUsedIsRefused(): void
    {
        foreach ([['api_key' => 'ak_x'], ['timeout' => 0], ['maxRetries' => -1], ['transport' => 'curl']] as $options) {
            try {
                new Orkosi($options);
                self::fail('The options were accepted: ' . json_encode($options));
            } catch (\InvalidArgumentException $error) {
                self::assertStringContainsString((string) array_key_first($options), $error->getMessage());
            }
        }
    }
}
