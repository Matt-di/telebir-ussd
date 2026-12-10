# Telebirr USSD

**v0.4.0** (Laravel 10/11/12/13 · PHP ^8.1) · A Laravel package for the asynchronous **USSD Push / Buy Goods for Customer** operation of the Telebirr SOAP payment API.

> ⚠️ **Important:** The Telebirr USSD Push flow is **asynchronous**. The immediate response only confirms that Telebirr *accepted* your request — it is **not** a payment confirmation. Only the `api:Result` callback with `ResultCode = 0` confirms a successful payment. Treat callback data as the source of truth.

---

## Features

- `InitTrans_BuyGoodsForCustomer` request builder (Buy Goods / USSD Push)
- SOAP/XML request serialization and response parsing
- Initial synchronous acceptance response handling
- Asynchronous `api:Result` callback parsing
- `TelebirrTransactionCompleted` event for async settlement
- Laravel service provider + `Telebirr` facade
- Configurable endpoint, credentials, timeouts, and TLS/mTLS options
- Callback idempotency hook (`IdempotencyChecker`)
- Injectable security credential provider
- PHPUnit tests with Telebirr XML fixtures
- No undocumented Telebirr cryptographic algorithm hard-coded

---

## Installation

Require the package:

```bash
composer require mattdi/telebirr-ussd
```

Publish the config file:

```bash
php artisan vendor:publish --tag=telebirr-ussd-config
```

### Environment variables

Only the values Telebirr gives you are required:

```dotenv
TELEBIRR_USSD_ENDPOINT=               # SOAP endpoint supplied by Telebirr
TELEBIRR_USSD_RESULT_URL=https://your-domain.example/telebirr/callback

TELEBIRR_USSD_THIRD_PARTY_ID=         # Caller/ThirdPartyID
TELEBIRR_USSD_PASSWORD=               # Caller/Password
TELEBIRR_USSD_INITIATOR_IDENTIFIER=   # Initiator/Identifier
TELEBIRR_USSD_SECURITY_CREDENTIAL=    # Initiator/SecurityCredential
TELEBIRR_USSD_INITIATOR_SHORT_CODE=   # Initiator/ShortCode
```

Everything else — timeouts, TLS/mTLS certificates, command IDs, caller/initiator types, callback path — has a sensible default. See `config/telebirr_ussd.php` when you need to tune it.

---

## Usage

### Initiate a USSD Push / Buy Goods

```php
use Mattdi\Telebirr\Facades\Telebirr;
use Mattdi\Telebirr\DTOs\BuyGoodsPayment;

$response = Telebirr::buyGoods(new BuyGoodsPayment(
    customerMsisdn: '2519XXXXXXXX',   // customer phone (no leading +)
    merchantShortCode: '20088001',    // merchant shortcode
    amount: '10.00',
    currency: 'ETB',
));

if ($response->accepted()) {
    // Request accepted for asynchronous processing.
    // Do NOT mark the order as paid yet. Await the callback.
}
```

`ResponseCode = 0` in the immediate response means the request was *accepted*, not that payment succeeded.

### Handle the callback

The package ships a `POST /telebirr/callback` route, **disabled by default**. Enable it and point Telebirr's `ResultURL` at the publicly reachable URL:

```dotenv
TELEBIRR_USSD_WEBHOOK_ENABLED=true
TELEBIRR_USSD_RESULT_URL=https://your-domain.example/telebirr/callback
```

Change the route with `TELEBIRR_USSD_WEBHOOK_PATH`, or leave the route off and handle the callback yourself.

The callback parses:

- `ResultType`
- `ResultCode`
- `ResultDesc`
- `OriginatorConversationID`
- `ConversationID`
- `TransactionID`

A successful result has `ResultCode = 0`. Listen for the completion event to settle the payment:

```php
use Mattdi\Telebirr\Events\TelebirrTransactionCompleted;

Event::listen(TelebirrTransactionCompleted::class, function ($event) {
    $result = $event->result;

    // Find your payment using OriginatorConversationID.
    // Verify business context and idempotency.
    // Mark the payment/order successful only after your validation.
});
```

---

## Recommended payment lifecycle

Treat the immediate API response and the async callback as separate events:

```text
CREATED
  -> PENDING / REQUEST_ACCEPTED      (immediate response: accepted)
  -> SUCCESS                          (callback ResultCode = 0)
  -> FAILED                           (callback error or missing)
```

Persist at least:

- your internal payment UUID
- `originator_conversation_id`
- Telebirr `conversation_id`
- Telebirr `transaction_id`
- amount / currency
- customer MSISDN
- merchant shortcode
- result code / description
- timestamps
- processing status

---

## Idempotency

The package intentionally does **not** require a database schema. In your listener, use `originatorConversationId`, `conversationId`, and especially `transactionId` as idempotency keys before applying fulfillment logic.

You can also bind your own `IdempotencyChecker`. The default implementation is a no-op:

```php
use Mattdi\Telebirr\Webhooks\IdempotencyChecker;

app()->bind(IdempotencyChecker::class, YourIdempotencyChecker::class);
```

---

## Credentials

`TELEBIRR_USSD_PASSWORD` (Caller/Password) and `TELEBIRR_USSD_SECURITY_CREDENTIAL` (Initiator/SecurityCredential) are provided by Telebirr on onboarding and sent verbatim in the SOAP request.

### Security credential provider

The credential is read through the `SecurityCredentialProvider` contract (default: the env value). Bind your own if Telebirr publishes a `getSecurityCredential()` algorithm, so you can compute it at runtime instead of storing it statically:

```php
use Mattdi\Telebirr\Security\SecurityCredentialProvider;

app()->bind(SecurityCredentialProvider::class, function () {
    return new YourProvider();
});
```

---

## Security & production hardening

Before going to production:

1. Obtain the official Telebirr credential/security specification.
2. Use the official production SOAP endpoint over HTTPS; enable mTLS client certificates only if Telebirr requires them.
3. Restrict and authenticate the callback endpoint per Telebirr's requirements.
4. Add idempotency using the Telebirr transaction/conversation identifiers.
5. Never log PINs, security credentials, private keys, or raw authentication secrets.
6. Verify the payment amount/order before fulfilling goods.
7. Implement reconciliation/query handling if Telebirr provides it.
8. Add monitoring and structured audit logs.

---

## Architecture

```text
Laravel application
       |
       v
Telebirr facade/service
       |
       +--> BuyGoodsRequestBuilder
       |       |
       |       +--> SOAP XML
       |
       +--> TelebirrClient
       |       |
       |       +--> Telebirr SOAP endpoint
       |
       +--> InitTransactionResponseParser
       |
       +--> ResultHandler
               |
               +--> ResultParser
               +--> TelebirrTransactionCompleted event
```

---

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for version history.

---

## License

MIT
