# Changelog

All notable updates to the Twhip Pay API and developer documentation are recorded here.

## [1.0.0] — 2026-12-12
- Initial public release of Twhip Pay `v1` API documentation.
- Documented `GET /api/v1/pay/numbers`, `POST /api/v1/pay/stk-push`, and `GET /api/v1/pay/payments/{id}`.
- Documented `Twhip-Signature` (`t=...,v1=...`) HMAC-SHA256 webhook verification, retry schedule (`1, 5, 30, 120, 720` min), and test-mode phone simulation.
- Added Laravel/PHP, Node.js, and cURL integration examples.
