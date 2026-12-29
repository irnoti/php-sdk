<?php

namespace Irnoti\Http;

use Irnoti\Exceptions\IrnotiApiException;

/**
 * HTTP layer (ext-curl + ext-json). Use the typed resources on {@see \Irnoti\Client} instead of calling this directly.
 *
 * The transport can be replaced (tests, Guzzle, PSR-18 adapters) by passing a callable
 * `fn (string $method, string $url, array $headers, ?string $body): array{0:int,1:string,2?:array<string,string>}`
 * returning [status, rawBody, responseHeaders (lower-case names, optional)]. Throw \RuntimeException on network errors.
 */
final class Transport
{
    /** The only POST endpoints where the server deduplicates on Idempotency-Key. */
    private const IDEMPOTENT_PATHS = '#/v1/(sms/(send|pattern|sos)|project-sms/(send|pattern)|email/send|botbuilder/bots/[^/]+/(send|otp)|number-banks/send|video/jobs)(\?.*)?$#';

    /** A 429 asking for a longer wait than this (seconds) is returned to the caller instead. */
    private const MAX_RETRY_AFTER = 10;

    private const API_PREFIX = '/v1';

    /** @var callable */
    private $send;

    public function __construct(
        private readonly string $apiKey,
        private readonly string $baseUrl = 'https://api.irnoti.com',
        private readonly int $timeout = 15,
        private readonly int $retries = 1,
        ?callable $transport = null,
    ) {
        if ($apiKey === '') {
            throw new \InvalidArgumentException('irnoti: apiKey is required');
        }
        $this->send = $transport ?? $this->curl(...);
    }

    public function withApiKey(string $apiKey): self
    {
        return new self($apiKey, $this->baseUrl, $this->timeout, $this->retries, $this->send);
    }

    /**
     * Calls a generated operation: fills the path, then sorts `$params` into query / headers / files / JSON body.
     *
     * @param array{0:string,1:string,2?:array<int,string>,3?:array<int,string>} $op [method, path with {placeholders}, query names, file names]
     * @param array<int,string|int> $pathArgs
     * @param array<string,mixed> $params
     */
    public function call(array $op, array $pathArgs, array $params): mixed
    {
        [$method, $template] = $op;
        $queryNames = $op[2] ?? [];
        $fileNames = $op[3] ?? [];
        $i = 0;
        $path = preg_replace_callback('/\{\w+\}/', static function () use (&$i, $pathArgs): string {
            return rawurlencode((string) $pathArgs[$i++]);
        }, $template);

        $query = [];
        $body = [];
        $files = [];
        $headers = [];
        $readOnly = $method === 'GET' || $method === 'HEAD';
        foreach ($params as $k => $v) {
            if ($v === null) {
                continue;
            }
            if ($k === 'idempotencyKey') {
                $headers['Idempotency-Key'] = (string) $v;
            } elseif (in_array($k, $fileNames, true)) {
                $files[$k] = $v;
            } elseif ($readOnly || in_array($k, $queryNames, true)) {
                $query[$k] = self::wire($v);
            } else {
                $body[$k] = self::wire($v);
            }
        }

        if ($files !== []) {
            return $this->upload($method, $path, $query, $body, $files, $headers);
        }
        $sendBody = in_array($method, ['POST', 'PUT', 'PATCH'], true) || $body !== [];

        return $this->request($method, $path, $query, $sendBody ? $body : null, $headers);
    }

    /**
     * Raw call. `$path` is relative to `/v1`.
     *
     * @param array<string,mixed> $query
     * @param array<string,string> $headers
     */
    public function request(string $method, string $path, array $query = [], mixed $body = null, array $headers = []): mixed
    {
        $method = strtoupper($method);
        $url = $this->baseUrl . self::API_PREFIX . $path . self::queryString($query);
        $content = [];
        $raw = null;
        if ($body !== null) {
            $raw = json_encode($body === [] ? new \stdClass() : $body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $content['Content-Type'] = 'application/json';
        }

        return $this->dispatch($method, $url, $content, $raw, $headers);
    }

    /**
     * @param array<string,mixed> $query
     * @param array<string,mixed> $fields
     * @param array<string,mixed> $files
     * @param array<string,string> $headers
     */
    private function upload(string $method, string $path, array $query, array $fields, array $files, array $headers): mixed
    {
        $boundary = bin2hex(random_bytes(16));
        $body = '';
        foreach ($fields as $name => $value) {
            $body .= "--{$boundary}\r\nContent-Disposition: form-data; name=\"{$name}\"\r\n\r\n" . (is_scalar($value) ? (string) $value : json_encode($value, JSON_UNESCAPED_UNICODE)) . "\r\n";
        }
        foreach ($files as $name => $file) {
            [$filename, $data, $type] = self::file($name, $file);
            $body .= "--{$boundary}\r\nContent-Disposition: form-data; name=\"{$name}\"; filename=\"{$filename}\"\r\nContent-Type: {$type}\r\n\r\n{$data}\r\n";
        }
        $body .= "--{$boundary}--\r\n";

        return $this->dispatch($method, $this->baseUrl . self::API_PREFIX . $path . self::queryString($query), ['Content-Type' => "multipart/form-data; boundary={$boundary}"], $body, $headers);
    }

    /**
     * A file is raw contents, `['name' => 'a.csv', 'data' => '…', 'type' => 'text/csv']`, or a SplFileInfo.
     *
     * @return array{0:string,1:string,2:string}
     */
    private static function file(string $field, mixed $file): array
    {
        if ($file instanceof \SplFileInfo) {
            return [$file->getFilename(), (string) file_get_contents($file->getPathname()), 'application/octet-stream'];
        }
        if (is_array($file)) {
            return [(string) ($file['name'] ?? $field), (string) ($file['data'] ?? ''), (string) ($file['type'] ?? 'application/octet-stream')];
        }

        return [$field, (string) $file, 'application/octet-stream'];
    }

    /**
     * @param array<string,string> $content Content headers.
     * @param array<string,string> $extra   Caller headers (Idempotency-Key).
     */
    private function dispatch(string $method, string $url, array $content, ?string $body, array $extra): mixed
    {
        $headers = $extra + $content + ['Authorization' => 'Bearer ' . $this->apiKey, 'Accept' => 'application/json'];
        // A network error or 5xx leaves the outcome unknown: only calls safe to repeat are sent again.
        $repeatable = $method === 'GET' || $method === 'HEAD'
            || (isset($headers['Idempotency-Key']) && preg_match(self::IDEMPOTENT_PATHS, $url) === 1);
        $attempts = 1 + $this->retries;

        for ($i = 0; $i < $attempts; $i++) {
            try {
                $res = ($this->send)($method, $url, $headers, $body);
            } catch (\RuntimeException $e) {
                if (! $repeatable || $i === $attempts - 1) {
                    throw $e;
                }
                continue;
            }
            [$status, $rawBody] = $res;
            // A rate-limited request never ran, so any method may be sent again.
            $after = (string) ($res[2]['retry-after'] ?? '');
            if ($status === 429 && $i < $attempts - 1 && ctype_digit($after) && (int) $after <= self::MAX_RETRY_AFTER) {
                sleep((int) $after);
                continue;
            }
            if ($status >= 500 && $repeatable && $i < $attempts - 1) {
                continue;
            }
            if ($status < 200 || $status >= 300) {
                throw IrnotiApiException::fromResponse($status, (string) $rawBody);
            }

            return self::decode((string) $rawBody, strtolower($res[2]['content-type'] ?? ''));
        }

        throw new \LogicException('unreachable');
    }

    private static function decode(string $raw, string $type): mixed
    {
        if ($raw === '') {
            return [];
        }
        if ($type === '' || str_contains($type, 'json')) {
            $decoded = json_decode($raw, true);

            return json_last_error() === JSON_ERROR_NONE ? $decoded : $raw;
        }

        return $raw; // text (CSV…) or bytes (audio, video)
    }

    private static function wire(mixed $v): mixed
    {
        if ($v instanceof \DateTimeInterface) {
            return $v->format(DATE_ATOM);
        }
        if (is_array($v)) {
            return array_map(self::wire(...), array_filter($v, static fn ($x) => $x !== null));
        }

        return $v;
    }

    /** @param array<string,mixed> $query */
    private static function queryString(array $query): string
    {
        $parts = [];
        foreach ($query as $k => $v) {
            foreach (is_array($v) && array_is_list($v) ? $v : [$v] as $x) {
                $x = is_bool($x) ? ($x ? 'true' : 'false') : (is_array($x) ? json_encode($x, JSON_UNESCAPED_UNICODE) : (string) $x);
                $parts[] = rawurlencode((string) $k) . '=' . rawurlencode($x);
            }
        }

        return $parts ? '?' . implode('&', $parts) : '';
    }

    /**
     * @param array<string,string> $headers
     * @return array{0:int,1:string,2:array<string,string>}
     */
    private function curl(string $method, string $url, array $headers, ?string $body): array
    {
        $ch = curl_init($url);
        $lines = [];
        foreach ($headers as $k => $v) {
            $lines[] = "{$k}: {$v}";
        }
        $respHeaders = [];
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $lines,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_HEADERFUNCTION => static function ($ch, string $line) use (&$respHeaders): int {
                if (str_contains($line, ':')) {
                    [$name, $value] = explode(':', $line, 2);
                    $respHeaders[strtolower(trim($name))] = trim($value);
                }

                return strlen($line);
            },
        ]);
        if ($body !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }
        $raw = curl_exec($ch);
        if ($raw === false) {
            $err = curl_error($ch);
            curl_close($ch);
            throw new \RuntimeException('irnoti: ' . $err);
        }
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);

        return [$status, (string) $raw, $respHeaders];
    }
}
