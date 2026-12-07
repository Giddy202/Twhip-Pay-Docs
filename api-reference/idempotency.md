# Idempotency

`POST /api/v1/pay/stk-push` requires an `Idempotency-Key` header (`8` to `100` characters).

- Repeating the same `Idempotency-Key` with the same payload returns the existing payment without prompting the customer's phone a second time.
- Reusing the same `Idempotency-Key` with a different payload returns `422 Unprocessable Entity`.
- Always reuse the same `Idempotency-Key` when retrying after a network timeout.
