# Webhook Event Types

| Event | Description |
|---|---|
| `payment.paid` | Payment confirmed by provider callback or status query. |
| `payment.failed` | Customer cancelled or prompt failed. |
| `payment.unresolved` | No definitive result received within the reconciliation window. |
| `payment.receipt` | M-Pesa receipt number arrived after `payment.paid` was already dispatched. Do not treat as a second payment. |

## Example Payload
```json
{
  "id": "event-uuid",
  "event": "payment.paid",
  "data": {
    "id": 41,
    "status": "paid",
    "amount": 500,
    "receipt_number": "UBK123456"
  }
}
```
