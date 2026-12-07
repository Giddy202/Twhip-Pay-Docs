# Twhip Pay Developer Documentation

Official public developer documentation for **Twhip Pay** — Kenya's zero-custody M-Pesa STK Push, payment links, invoicing, and webhook collection platform.

> **Zero-Custody Architecture:** Customer payments settle directly into each verified merchant's own approved M-Pesa Till or Paybill. Twhip Pay never holds customer funds.

---

## Documentation Map

### Getting Started
- [Introduction](getting-started/introduction.md)
- [Quickstart](getting-started/quickstart.md)
- [Merchant Account & KYC Setup](getting-started/account-setup.md)
- [Test & Live Environments](getting-started/environments.md)

### Authentication
- [API Keys](authentication/api-keys.md)
- [Test Keys (`twp_test_`)](authentication/test-keys.md)
- [Live Keys (`twp_live_`)](authentication/live-keys.md)
- [Security Best Practices](authentication/security.md)

### API Reference (`v1`)
- [API Overview](api-reference/overview.md)
- [List Approved Numbers (`GET /numbers`)](api-reference/numbers.md)
- [Initiate STK Push (`POST /stk-push`)](api-reference/payments.md)
- [Check Payment Status (`GET /payments/{id}`)](api-reference/payment-status.md)
- [Idempotency](api-reference/idempotency.md)
- [Errors & Rate Limits](api-reference/errors.md)

### Webhooks
- [Webhooks Overview](webhooks/overview.md)
- [Event Types](webhooks/events.md)
- [HMAC-SHA256 Signature Verification (`Twhip-Signature`)](webhooks/signature-verification.md)
- [Retries & Replay](webhooks/retries.md)
- [Troubleshooting](webhooks/troubleshooting.md)

### Integrations & Guides
- [Laravel / PHP Integration](integrations/laravel-php.md)
- [Node.js Integration](integrations/nodejs.md)
- [cURL Reference](integrations/curl.md)
- [E-Commerce & POS Integration](integrations/ecommerce-integration.md)
- [Payment Lifecycle](guides/payment-lifecycle.md)
- [Testing Guide](guides/testing.md)
- [Production Readiness Checklist](guides/production-checklist.md)
- [Troubleshooting](guides/troubleshooting.md)

### Runnable Examples
- [PHP / Laravel Examples](examples/php/stk-push-and-webhook.php)
- [Node.js Examples](examples/nodejs/stk-push-and-webhook.js)
- [cURL Examples](examples/curl/requests.sh)
