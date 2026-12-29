<?php

namespace Irnoti\Tests;

use Irnoti\Client;
use Irnoti\Exceptions\IrnotiApiException;
use PHPUnit\Framework\TestCase;

class ClientTest extends TestCase
{
    /** @var array<int,array{method:string,url:string,headers:array<string,string>,body:?string}> */
    private array $calls = [];

    /** @param array<int,array{0:int,1:string,2?:array}|\RuntimeException> $replies */
    private function client(array $replies = [], int $retries = 1): Client
    {
        $this->calls = [];

        return new Client('irn_test_k', 'https://irnoti.test/', 15, $retries, function (string $method, string $url, array $headers, ?string $body) use (&$replies): array {
            $this->calls[] = compact('method', 'url', 'headers', 'body');
            $r = array_shift($replies) ?? [200, '{}', ['content-type' => 'application/json']];
            if ($r instanceof \RuntimeException) {
                throw $r;
            }

            return $r;
        });
    }

    public function test_a_short_429_is_waited_out_even_for_a_send_without_a_key(): void
    {
        $irnoti = $this->client([[429, '{}', ['retry-after' => '0']], [200, '{"batchId":"9"}', ['content-type' => 'application/json']]]);
        $this->assertSame('9', $irnoti->sms()->send(['to' => '0912', 'text' => 'x'])['batchId']);
        $this->assertCount(2, $this->calls);
    }

    public function test_a_429_asking_for_a_long_wait_is_returned_at_once(): void
    {
        $irnoti = $this->client([[429, '{}', ['retry-after' => '3600']]]);
        try {
            $irnoti->sms()->send(['to' => '0912', 'text' => 'x']);
            $this->fail('expected a 429');
        } catch (IrnotiApiException) {
            $this->assertCount(1, $this->calls);
        }
    }

    public function test_a_key_does_not_make_an_endpoint_that_ignores_it_retryable(): void
    {
        $irnoti = $this->client([[503, '{}', []]]);
        try {
            $irnoti->request('POST', '/phonebook/groups', [], null, ['Idempotency-Key' => 'k1']);
            $this->fail('expected a 503');
        } catch (IrnotiApiException) {
            $this->assertCount(1, $this->calls);
        }
    }

    public function test_send_builds_the_request(): void
    {
        $irnoti = $this->client([[200, '{"batchId":"1","count":1,"totalPrice":"1960","replayed":false}']]);
        $r = $irnoti->sms()->send(['to' => '0912', 'text' => 'Hi', 'scheduledAt' => new \DateTimeImmutable('2030-01-01T00:00:00+00:00'), 'idempotencyKey' => 'k1']);

        $this->assertSame('1960', $r['totalPrice']);
        $c = $this->calls[0];
        $this->assertSame('POST', $c['method']);
        $this->assertSame('https://irnoti.test/v1/sms/send', $c['url']);
        $this->assertSame('Bearer irn_test_k', $c['headers']['Authorization']);
        $this->assertSame('k1', $c['headers']['Idempotency-Key']);
        $this->assertSame(['to' => '0912', 'text' => 'Hi', 'scheduledAt' => '2030-01-01T00:00:00+00:00'], json_decode($c['body'], true));
    }

    public function test_get_params_go_to_the_query_and_path_is_encoded(): void
    {
        $irnoti = $this->client();
        $irnoti->sms()->listMessages(['take' => 5, 'before' => 'a b']);
        $irnoti->sms()->getMessage('x/y');

        $this->assertSame('https://irnoti.test/v1/sms/messages?take=5&before=a%20b', $this->calls[0]['url']);
        $this->assertSame('https://irnoti.test/v1/sms/messages/x%2Fy', $this->calls[1]['url']);
        $this->assertNull($this->calls[0]['body']);
    }

    public function test_idempotency_key_makes_a_send_retryable(): void
    {
        $irnoti = $this->client([[503, '{"message":"boom"}'], [200, '{"batchId":"9"}']]);

        $this->assertSame('9', $irnoti->sms()->send(['to' => '0912', 'text' => 'x', 'idempotencyKey' => 'k1'])['batchId']);
        $this->assertCount(2, $this->calls);
        $this->assertStringNotContainsString('idempotencyKey', (string) $this->calls[0]['body']);
    }

    public function test_sends_without_a_key_are_never_retried(): void
    {
        $irnoti = $this->client([[503, '{"message":"boom"}'], [200, '{}']]);

        try {
            $irnoti->sms()->send(['to' => '0912', 'text' => 'x']);
            $this->fail('should throw');
        } catch (IrnotiApiException $e) {
            $this->assertTrue($e->isServerError());
        }
        $this->assertCount(1, $this->calls);
    }

    public function test_get_retries_on_network_errors(): void
    {
        $irnoti = $this->client([new \RuntimeException('down'), [200, '{"balance":"5"}']]);

        $this->assertSame(['balance' => '5'], $irnoti->wallet()->get());
        $this->assertCount(2, $this->calls);
    }

    public function test_error_mapping(): void
    {
        $irnoti = $this->client([[422, '{"code":"invalid_recipients","message":["bad number"],"details":["0912"]}'], [402, '']]);

        try {
            $irnoti->sms()->send(['to' => '0912', 'text' => 'x']);
            $this->fail('should throw');
        } catch (IrnotiApiException $e) {
            $this->assertSame(422, $e->statusCode());
            $this->assertSame('invalid_recipients', $e->errorCode());
            $this->assertSame('bad number', $e->getMessage());
            $this->assertSame(['0912'], $e->details());
            $this->assertTrue($e->isValidationError() && $e->isInvalidRecipients());
        }
        $this->expectException(IrnotiApiException::class);
        $irnoti->sms()->send(['to' => '1', 'text' => 'x']);
    }

    public function test_multipart_upload(): void
    {
        $irnoti = $this->client([[200, '{"added":1}']]);
        $irnoti->phonebook()->importContacts('12', ['file' => ['name' => 'c.csv', 'data' => '0912,Ali', 'type' => 'text/csv']]);

        $c = $this->calls[0];
        $this->assertStringStartsWith('multipart/form-data; boundary=', $c['headers']['Content-Type']);
        $this->assertStringContainsString('filename="c.csv"', $c['body']);
        $this->assertStringContainsString("Content-Type: text/csv\r\n\r\n0912,Ali", $c['body']);
    }

    public function test_non_json_answers_come_back_raw(): void
    {
        $irnoti = $this->client([[200, "a,b\n1,2", ['content-type' => 'text/csv']], [200, "\x01\x02", ['content-type' => 'audio/mpeg']]]);

        $this->assertSame("a,b\n1,2", $irnoti->email()->outboundCsv());
        $this->assertSame("\x01\x02", $irnoti->tts()->sayPost(['text' => 'hi']));
    }

    public function test_with_api_key_and_raw_request(): void
    {
        $irnoti = $this->client();
        $other = $irnoti->withApiKey('irn_live_other');
        $this->assertNotSame($irnoti, $other);

        $irnoti->request('post', '/future/thing', [], ['a' => 1]);
        $this->assertSame('https://irnoti.test/v1/future/thing', $this->calls[0]['url']);
        $this->assertSame(['a' => 1], json_decode($this->calls[0]['body'], true));
    }

    public function test_api_key_is_required(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Client('');
    }
}
