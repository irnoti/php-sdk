# irnoti/sdk (PHP)

[![Packagist](https://img.shields.io/packagist/v/irnoti/sdk.svg)](https://packagist.org/packages/irnoti/sdk) [![tests](https://github.com/irnoti/php-sdk/actions/workflows/tests.yml/badge.svg)](https://github.com/irnoti/php-sdk/actions/workflows/tests.yml) [![license](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE.md)

Framework-agnostic PHP SDK for the irnoti API (all services). Needs ext-curl and ext-json only.

```bash
composer require irnoti/sdk
```

```php
use Irnoti\Client;
use Irnoti\Exceptions\IrnotiApiException;
use Irnoti\Webhook;

$irnoti = new Client(getenv('IRNOTI_API_KEY')); // baseUrl, timeout, retries, transport are optional

try {
    $irnoti->sms()->quote(['to' => '09121234567', 'text' => 'Hi']);                                   // exact price, no send
    $irnoti->sms()->send(['to' => '09121234567', 'text' => 'Hi', 'idempotencyKey' => 'order-42']);     // single / bulk / group / scheduled
    $irnoti->sms()->pattern(['code' => 'k3f9a2', 'to' => '09121234567', 'params' => ['code' => '4821']]); // approved OTP template
    $irnoti->email()->send(['from' => 'noreply@example.com', 'to' => 'ali@example.com', 'subject' => 'Hi', 'text' => 'Hello']);
    $irnoti->verify()->create(['to' => '09121234567']);                                               // OTP verification session
    $irnoti->ai()->chat(['messages' => [['role' => 'user', 'content' => 'Hello']]]);
    $irnoti->push()->send('app_1', ['target' => ['all' => true], 'message' => ['title' => 'Sale', 'body' => '50% off']]);
} catch (IrnotiApiException $e) {
    if ($e->isInsufficientBalance()) { /* top up */ } else { throw $e; }
}

// Webhook endpoint: verify the RAW body
$event = Webhook::parse(file_get_contents('php://input'), $_SERVER['HTTP_X_IRNOTI_SIGNATURE'] ?? '', getenv('IRNOTI_WEBHOOK_SECRET'));
```

Parameters are one array with the API's field names (`lineId`, `scheduledAt`, …; dates may be `DateTimeInterface`); path ids come first (`$irnoti->sms()->getMessage($id)`). Multi-tenant: `$irnoti->withApiKey($customerKey)`. A call the SDK does not wrap yet: `$irnoti->request('POST', '/path', [], $body)`. Using Laravel? See [irnoti/laravel-sdk](https://github.com/irnoti/laravel-sdk).

## Quickstart

New here? Follow **[QUICKSTART.md](QUICKSTART.md)**: install, get a key, send your first (free, sandbox) SMS in 5 minutes.

## What can this SDK do?

One client covers the whole irnoti API: **318 operations in 25 resources**. Each resource below maps to a section of the API docs at [irnoti.com/docs](https://irnoti.com/docs).

| Resource | Calls | Examples |
|---|---|---|
| `$irnoti->sms()` | 12 | `sos`, `send`, `quote`, `pattern`, … |
| `$irnoti->phonebook()` | 16 | `listGroups`, `createGroup`, `addContacts`, `getGroup`, … |
| `$irnoti->broker()` | 13 | `list`, `get`, `create`, `rename`, … |
| `$irnoti->wallet()` | 2 | `get`, `transactions` |
| `$irnoti->email()` | 65 | `send`, `getStatus`, `listOutbound`, `cancel`, … |
| `$irnoti->tts()` | 3 | `getSay`, `sayPost`, `info` |
| `$irnoti->ai()` | 10 | `models`, `balance`, `chat`, `images`, … |
| `$irnoti->video()` | 6 | `models`, `create`, `list`, `get`, … |
| `$irnoti->verify()` | 9 | `info`, `create`, `list`, `get`, … |
| `$irnoti->services()` | 13 | `availability`, `prices`, `intlRates`, `voicefiles`, … |
| `$irnoti->voip()` | 5 | `price`, `call`, `calls`, `otp`, … |
| `$irnoti->linkTracker()` | 5 | `send`, `holdouts`, `holdoutNow`, `campaigns`, … |
| `$irnoti->numberBanks()` | 4 | `list`, `facets`, `quote`, `send` |
| `$irnoti->projectSms()` | 5 | `send`, `pattern`, `quote`, `messages`, … |
| `$irnoti->bots()` | 11 | `info`, `list`, `get`, `customers`, … |
| `$irnoti->push()` | 41 | `listApps`, `getApp`, `createApp`, `updateApp`, … |
| `$irnoti->voipRouting()` | 20 | `listRoutes`, `putRoute`, `deleteRoute`, `routePreview`, … |
| `$irnoti->voipSip()` | 9 | `list`, `create`, `update`, `config`, … |
| `$irnoti->voipLive()` | 8 | `hangup`, `hold`, `transfer`, `spy`, … |
| `$irnoti->voipCampaign()` | 12 | `list`, `create`, `get`, `targets`, … |
| `$irnoti->voipRecords()` | 5 | `list`, `get`, `link`, `transcribe`, … |
| `$irnoti->voipReports()` | 7 | `summary`, `calls`, `csv`, `listBlock`, … |
| `$irnoti->voipFlow()` | 11 | `list`, `get`, `save`, `delete`, … |
| `$irnoti->voipNotify()` | 8 | `listSecrets`, `createSecret`, `deleteSecret`, `notifyJobs`, … |
| `$irnoti->voipWorkspaces()` | 18 | `list`, `create`, `get`, `rename`, … |

The complete list (every call with its HTTP route, scope and sandbox support) is in **[docs/API.md](docs/API.md)**. Every call is a thin wrapper over one HTTP endpoint and returns the API's JSON.

> Typical flow: list your lines → `sms.quote` → `sms.send` (with an `idempotencyKey`) → read the message or receive the webhook. Use an `irn_test_…` key and line `sandbox` while experimenting: nothing is sent or charged.

## Behaviour shared by all irnoti SDKs

- **Auth:** `Authorization: Bearer irn_live_…`. Use an `irn_test_…` key (with `lineId: "sandbox"` for SMS) to try the API for free. Keys carry scopes (`sms.send`, `sms.read`, `wallet.read`, `phonebook.read|write`, `bot.send|read`, `broker.read|write|request`, `verify.send|read`, `email.send|read|manage`, `tts.say`, `ai.*`, `video.create|read`, …); a missing scope is a `403`.
- **Money** is integer **Rial** returned as a **string** (`"1960"`): never parse it into a float.
- **Idempotency:** sends take an `idempotencyKey`; retrying with the same key never sends twice (`replayed: true`). Automatic retry rules: [docs/RELIABILITY.md](docs/RELIABILITY.md).
- **Errors:** one error type carrying the HTTP `status`, the API's machine `code` (`insufficient_balance`, `invalid_recipients`, `no_price`, … — empty for plain 401/403/404) and `details`, with helpers such as "insufficient balance", "rate limited" and "unauthenticated".
- **Limits:** SMS send 600 req/min, pattern 1200 req/min per IP (`429` when exceeded); other services have their own limits. See [docs/RELIABILITY.md](docs/RELIABILITY.md).
- **Webhooks:** verify the **raw** body against `X-Irnoti-Signature: t=<unix>,v1=<hex>` (HMAC-SHA256 of `"<t>.<body>"` with your `whsec_…` key); signatures older than 5 minutes are rejected.
- **Files and binary answers:** upload endpoints (phonebook CSV, email contacts) take a file; endpoints that answer with CSV, audio or video return text or bytes instead of JSON.
- Bot-builder creation/configuration and verify settings are panel-only; Telegram broker bots can be managed through the API.

## Reliability and API guarantees

| Question | Today |
|---|---|
| Stable API versioning? | `/v1`. Breaking changes get at least 6 months' notice, with `Deprecation` and `Sunset` headers. |
| Automated API contract tests? | Yes on the platform: routes, request schemas and the answers of the main endpoints. |
| Are breaking changes managed? | Yes: 6 months' notice. Pin the SDK version. |
| Same retry policy everywhere? | One rule for the server SDKs; mobile SDKs and webhooks have their own. This SDK retries once: safe calls, and a short `429`. |
| Rate limits per account, key, IP, service? | By client IP and endpoint, plus an optional daily quota per account. **Not** per access key. |
| Webhook retry and replay? | Retry: yes, 6 attempts over about 8.5 hours. Replay: yes, from the panel. |
| Published SLA / response time? | No. Live status: [irnoti.com/server-status](https://irnoti.com/server-status). |

Details: **[docs/RELIABILITY.md](docs/RELIABILITY.md)**.

Sibling SDKs: [Node.js](https://github.com/irnoti/node-sdk) · [Python](https://github.com/irnoti/python-sdk) · [Laravel](https://github.com/irnoti/laravel-sdk) · [Go](https://github.com/irnoti/go-sdk) · [.NET](https://github.com/irnoti/dotnet-sdk) · [Rust](https://github.com/irnoti/rust-sdk). API reference: [irnoti.com/docs](https://irnoti.com/docs).

MIT licensed.
