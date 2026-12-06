<?php

declare(strict_types=1);

namespace Orkosi\Tests;

use Orkosi\Orkosi;
use Orkosi\OrkosiConnectionError;
use Orkosi\OrkosiError;
use PHPUnit\Framework\TestCase;

/**
 * The cURL transport, still offline: the requests go to a PHP server this test starts on the loopback address
 * (tests/fixtures/server.php), which says back what it received.
 */
final class CurlTransportTest extends TestCase
{
    /** @var resource|null the process of the local server */
    private static $server = null;

    private static string $origin = '';

    public static function setUpBeforeClass(): void
    {
        $port = self::freePort();
        $nowhere = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
        $server = proc_open(
            [PHP_BINARY, '-S', '127.0.0.1:' . $port, __DIR__ . '/fixtures/server.php'],
            [['file', $nowhere, 'r'], ['file', $nowhere, 'w'], ['file', $nowhere, 'w']],
            $pipes,
        );
        self::assertIsResource($server, 'The local PHP server could not start.');
        self::$server = $server;
        self::$origin = 'http://127.0.0.1:' . $port;

        for ($tries = 0; $tries < 100; $tries++) {
            $socket = @stream_socket_client('tcp://127.0.0.1:' . $port, $number, $reason, 0.2);
            if ($socket !== false) {
                fclose($socket);
                return;
            }
            usleep(50_000);
        }
        self::fail('The local PHP server did not answer on 127.0.0.1:' . $port . '.');
    }

    public static function tearDownAfterClass(): void
    {
        if (self::$server !== null) {
            proc_terminate(self::$server);
            proc_close(self::$server);
            self::$server = null;
        }
    }

    /**
     * A port of the loopback address nothing listens on.
     */
    private static function freePort(): int
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        self::assertIsResource($socket);
        $address = (string) stream_socket_get_name($socket, false);
        fclose($socket);
        return (int) substr($address, (int) strrpos($address, ':') + 1);
    }

    /**
     * @param array<string, mixed> $options
     */
    private static function client(array $options = []): Orkosi
    {
        return new Orkosi($options + ['apiKey' => 'ak_local', 'baseUrl' => self::$origin, 'maxRetries' => 0]);
    }

    public function testARequestArrivesWithItsMethodRouteHeadersAndBody(): void
    {
        $answer = self::client()->request('PATCH', '/echo', ['tag' => ['a', 'b']], ['name' => 'Shop']);

        self::assertIsArray($answer);
        self::assertSame('PATCH', $answer['method']);
        self::assertSame('/api/v1/public/echo?tag=a&tag=b', $answer['uri']);
        self::assertSame('{"name":"Shop"}', $answer['body']);
        self::assertSame('Bearer ak_local', $answer['headers']['authorization']);
        self::assertSame('application/json', $answer['headers']['accept']);
        self::assertSame('application/json', $answer['headers']['content-type']);
        self::assertSame('orkosi-php/' . Orkosi::VERSION, $answer['headers']['user-agent']);
        self::assertArrayNotHasKey('expect', $answer['headers']);
    }

    public function testACallWithoutABodySendsNone(): void
    {
        $orkosi = self::client();

        $read = $orkosi->request('GET', '/echo');
        self::assertIsArray($read);
        self::assertSame('GET', $read['method']);
        self::assertSame('', $read['body']);
        self::assertArrayNotHasKey('content-type', $read['headers']);

        // A write without a body still says its length is 0, and is not labelled as a form.
        $write = $orkosi->request('POST', '/echo');
        self::assertIsArray($write);
        self::assertSame('POST', $write['method']);
        self::assertSame('', $write['body']);
        self::assertSame('0', $write['headers']['content-length']);
        self::assertSame('', $write['headers']['content-type'] ?? '');

        $delete = $orkosi->request('DELETE', '/echo');
        self::assertIsArray($delete);
        self::assertSame('DELETE', $delete['method']);
    }

    public function testALargeBodyIsSentWhole(): void
    {
        $text = str_repeat('orkosi ', 20_000);
        $answer = self::client()->request('POST', '/echo', [], ['text' => $text]);

        self::assertIsArray($answer);
        self::assertSame(['text' => $text], json_decode($answer['body'], true));
    }

    public function testAnEmptyAnswerIsNullAndAnErrorAnswerCarriesItsHeader(): void
    {
        self::assertNull(self::client()->request('DELETE', '/empty'));

        try {
            self::client()->request('GET', '/missing');
            self::fail('The 404 raised no error.');
        } catch (OrkosiError $error) {
            self::assertSame(404, $error->status);
            self::assertSame('NOT_FOUND', $error->errorCode);
            self::assertSame('req_local', $error->requestId);
            self::assertSame('GET /missing: 404 Nothing here', $error->getMessage());
        }
    }

    public function testNothingListeningIsAConnectionError(): void
    {
        $orkosi = self::client(['baseUrl' => 'http://127.0.0.1:' . self::freePort()]);

        try {
            $orkosi->request('POST', '/echo', [], ['name' => 'x']);
            self::fail('The call raised no error.');
        } catch (OrkosiConnectionError $error) {
            self::assertSame(0, $error->status);
            self::assertSame('CONNECTION_ERROR', $error->errorCode);
            self::assertInstanceOf(\RuntimeException::class, $error->getPrevious());
            self::assertStringStartsWith('POST /echo: ', $error->getMessage());
        }
    }

    public function testAnAnswerThatTakesLongerThanTheTimeoutIsAConnectionError(): void
    {
        // Last on purpose: the local server answers one request at a time and stays busy with this one.
        $started = microtime(true);
        try {
            self::client(['timeout' => 0.3])->request('POST', '/slow');
            self::fail('The call raised no error.');
        } catch (OrkosiConnectionError $error) {
            self::assertSame('POST /slow: no answer within 0.3 s', $error->getMessage());
            self::assertLessThan(1.2, microtime(true) - $started);
        }
    }
}
