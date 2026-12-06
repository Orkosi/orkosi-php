<?php

declare(strict_types=1);

namespace Orkosi\Tests;

use Orkosi\Orkosi;
use PHPUnit\Framework\TestCase;

/**
 * The generated half: every class under src/Resources is an area of the client, and every method sends the route
 * its own docblock names.
 */
final class ResourcesTest extends TestCase
{
    private const API = 'https://orkosi.com/api/v1/public';

    /**
     * @return list<string> the names of the generated classes, from the files of src/Resources
     */
    private static function resourceNames(): array
    {
        $files = glob(dirname(__DIR__) . '/src/Resources/*.php') ?: [];
        self::assertNotEmpty($files);
        return array_map(static fn (string $file): string => basename($file, '.php'), $files);
    }

    public function testEveryAreaOfTheApiIsOnTheClient(): void
    {
        $orkosi = new Orkosi(['apiKey' => 'ak_test', 'transport' => new FakeTransport()]);
        foreach (self::resourceNames() as $name) {
            self::assertInstanceOf('Orkosi\\Resources\\' . $name, $orkosi->{lcfirst($name)}, $name);
        }
        foreach (['account', 'products', 'tasks', 'social', 'ads', 'billing', 'tools', 'bookings'] as $area) {
            self::assertIsObject($orkosi->{$area}, $area);
        }
        self::assertTrue(method_exists($orkosi->social, 'createSocialPost'));
    }

    public function testAnAreaCannotBeReplaced(): void
    {
        $orkosi = new Orkosi(['apiKey' => 'ak_test', 'transport' => new FakeTransport()]);
        $this->expectException(\Error::class);
        $orkosi->products = $orkosi->tasks;
    }

    public function testEveryMethodSendsTheRouteItsDocblockNames(): void
    {
        $transport = new FakeTransport();
        $orkosi = new Orkosi(['apiKey' => 'ak_test', 'transport' => $transport]);
        $methods = 0;

        foreach (self::resourceNames() as $name) {
            $class = new \ReflectionClass('Orkosi\\Resources\\' . $name);
            foreach ($class->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
                if ($method->isConstructor()) {
                    continue;
                }
                $label = $name . '::' . $method->getName();
                $comment = (string) $method->getDocComment();
                $found = preg_match('/^\s*\* (GET|POST|PUT|PATCH|DELETE) (\/\S*)$/m', $comment, $doc);
                self::assertSame(1, $found, $label . ' names its route');

                $names = [];
                $arguments = [];
                foreach ($method->getParameters() as $parameter) {
                    $names[] = $parameter->getName();
                    $arguments[] = match ($parameter->getName()) {
                        'body' => ['name' => 'x'],
                        'query' => ['limit' => 1],
                        default => 'a/b c',
                    };
                }
                $route = preg_replace('/\{[^}]+\}/', 'a%2Fb%20c', $doc[2]);
                $query = in_array('query', $names, true) ? '?limit=1' : '';

                $transport->calls = [];
                $method->invokeArgs($orkosi->{lcfirst($name)}, $arguments);

                self::assertCount(1, $transport->calls, $label);
                self::assertSame($doc[1], $transport->calls[0]['method'], $label);
                self::assertSame(self::API . $route . $query, $transport->calls[0]['url'], $label);
                self::assertSame(
                    in_array('body', $names, true) ? '{"name":"x"}' : null,
                    $transport->calls[0]['body'],
                    $label,
                );
                $methods++;
            }
        }

        // API.md lists the same methods, one row each.
        $rows = preg_match_all('/^\| `\$orkosi->/m', (string) file_get_contents(dirname(__DIR__) . '/API.md'));
        self::assertGreaterThan(0, $methods);
        self::assertSame($rows, $methods);
    }
}
