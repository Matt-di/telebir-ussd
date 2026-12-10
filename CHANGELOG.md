# Changelog

## 0.4.0 - 2026-12-10

- **Behavior change:** the callback route is now disabled by default; set `TELEBIRR_USSD_WEBHOOK_ENABLED=true` to register it.
- Dropped the hard-coded version from the default SOAP user agent.
- Removed the `version` field from `composer.json`; the package version now comes from the git tag.
- CI now runs the test suite.
- Fixed the request builder test to run under Testbench with the current `telebirr_ussd` config key.
- README: trimmed the env variable list to required values, fixed the callback URL example, removed duplicated sections.

## 0.3.1 - 2026-08-29

- Renamed config key from `telebirr` to `telebirr_ussd`; config file now `config/telebirr_ussd.php` and publish tag `telebirr-ussd-config`.

## 0.3.0 - 2026-08-29

- Added support for Laravel 10 (PHP ^8.1), alongside Laravel 11/12/13.
- Lowered the minimum PHP requirement to 8.1.

## 0.2.1 - 2026-08-29

- Added injectable `SecurityCredentialProvider`.
- Added configurable `SOAPAction`.
- Improved SOAP namespace generation.
- Added certificate/key type and private-key passphrase support.
- Added safe structured logging.
- Added simple callback `IdempotencyChecker` hook.
- Added clearer transport and initial-response exceptions.
- Added webhook enable configuration.

## 0.2.0 - 2026-08-29

- Improved SOAP XML handling.
- Added configurable SOAP action and user agent.
- Improved callback validation.
- Added webhook enable configuration.

## 0.1.0 - 2026-08-29

- Initial Laravel package scaffold.
- Added asynchronous Buy Goods / USSD Push request.
- Added SOAP response/result parsing.
- Added callback route and event.
- Added configurable TLS/mTLS options.
- Added tests and Telebirr XML fixtures.
