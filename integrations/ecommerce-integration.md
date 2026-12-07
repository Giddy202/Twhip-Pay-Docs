# E-Commerce & POS Integration

1. Fetch approved destinations (`GET /numbers`) during merchant setup and store the chosen `registration_id`.
2. At checkout, generate a deterministic `Idempotency-Key` per order attempt (e.g. `order-{orderId}-attempt-{n}`).
3. Call `POST /stk-push`, store the returned payment `id`, and show a "Waiting for M-Pesa PIN" state.
4. Fulfill the order **only** after `payment.paid` webhook or `GET /payments/{id}` returns `status === "paid"`.
