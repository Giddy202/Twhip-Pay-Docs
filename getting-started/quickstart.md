# Quickstart

1. Sign in to **Twhip Pay** and open **Developers -> API Keys**.
2. Create a **Test** key (`twp_test_...`).
3. List your approved destinations (`GET /api/v1/pay/numbers`) or use a test `registration_id`.
4. Send a test STK Push (`POST /api/v1/pay/stk-push`) with a unique `Idempotency-Key` header (`8–100` chars).
5. Poll `GET /api/v1/pay/payments/{id}` or listen for the signed `payment.paid` webhook.

See [cURL Examples](../examples/curl/requests.sh) for ready-to-run commands.
