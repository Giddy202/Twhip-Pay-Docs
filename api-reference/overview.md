# API Reference Overview

- **Base URL:** `https://pay.twhip.co.ke/api/v1/pay`
- **Format:** JSON (`Accept: application/json`, `Content-Type: application/json`)
- **Authentication:** `Authorization: Bearer <key>`
- **Rate Limit:** 120 requests/minute per API key.

## Implemented Endpoints
- `GET /numbers` — [List approved destinations](numbers.md)
- `POST /stk-push` — [Initiate STK Push](payments.md)
- `GET /payments/{id}` — [Check payment status](payment-status.md)
