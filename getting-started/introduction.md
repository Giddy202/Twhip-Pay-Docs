# Introduction to Twhip Pay

Twhip Pay lets businesses initiate M-Pesa STK Push payment prompts from their own servers or Twhip applications, track authoritative payment results, and receive signed webhooks.

## Key Principles
- **Zero-Custody:** Funds settle directly into your verified M-Pesa Till or Paybill. Twhip Pay does not hold merchant balances.
- **Approved Destinations Only:** Every payment prompt resolves an approved `registration_id`. Arbitrary Till/Paybill numbers in API payloads are rejected.
- **Authoritative Settlement:** An HTTP `202 Accepted` response from `POST /stk-push` means the prompt was accepted for delivery — never fulfill orders until status is `paid`.
