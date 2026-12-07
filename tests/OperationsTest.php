<?php

namespace Irnoti\Tests;

use Irnoti\Client;
use PHPUnit\Framework\TestCase;

/** Contract test: every operation of the API reference must reach the right HTTP method and path. */
class OperationsTest extends TestCase
{
    public function test_every_operation_hits_its_documented_route(): void
    {
        $ops = json_decode((string) file_get_contents(__DIR__ . '/operations.json'), true);
        $this->assertGreaterThan(100, count($ops));
        $seen = [];

        foreach ($ops as $op) {
            $got = null;
            $client = new Client('irn_test_x', 'https://irnoti.test', 15, 0, function (string $method, string $url) use (&$got): array {
                $got = [$method, parse_url($url, PHP_URL_PATH)];

                return [200, '{}', ['content-type' => 'application/json']];
            });
            $args = [];
            foreach ($op['pathParams'] as $i => $_) {
                $args[] = "id{$i}";
            }
            $n = 0;
            $expected = '/v1' . preg_replace_callback('/\{\w+\}/', static function () use (&$n): string {
                return 'id' . $n++;
            }, $op['path']);

            $client->{$op['prop']}()->{$op['name']}(...[...$args, []]);

            $this->assertSame([$op['method'], $expected], $got, $op['prop'] . '.' . $op['name']);
            $key = $op['prop'] . '.' . $op['name'];
            $this->assertArrayNotHasKey($key, $seen);
            $seen[$key] = true;
        }
    }
}
