# Changelog

## 1.0.0 — 2026-04-13

- Initial release
- `DigiPay` client with `payments` and `settlements` namespaces
- `payments->initiate()` — initiate a Mobile Money pay-in
- `payments->getStatus()` — check transaction status
- `settlements->getBalance()` — retrieve merchant balance
- `settlements->requestPayout()` — withdraw funds to Mobile Money
- PSR-4 autoloading via Composer
- No external dependencies — uses native PHP cURL
- PHP 8.0+ support
