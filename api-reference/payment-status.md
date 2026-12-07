# Check Payment Status

```http
GET /api/v1/pay/payments/{id}
Authorization: Bearer twp_test_your_key_here
```

## Payment Statuses
| Status | Meaning |
|---|---|
| `initiating`, `pending` | Prompt sent; awaiting customer PIN or provider callback. |
| `paid` | Confirmed paid. Safe to fulfill the order. |
| `failed` | Customer cancelled or prompt failed. Check `message`. |
| `unresolved` | No definitive result arrived. Verify M-Pesa statement before retrying. |
