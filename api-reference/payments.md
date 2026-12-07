# Initiate STK Push

```http
POST /api/v1/pay/stk-push
Authorization: Bearer twp_test_your_key_here
Idempotency-Key: order-1001-attempt-1
Content-Type: application/json
```

## Request Body
| Field | Type | Rules |
|---|---|---|
| `registration_id` | integer | Required. Must be an approved destination owned by your tenant. |
| `phone` | string | Required. Max 20 chars (`07XXXXXXXX` or `2547XXXXXXXX`). |
| `amount` | integer | Required. Whole KES (`>= 1`). |
| `account_reference` | string | Required. Max 12 characters. |

## Response (`202 Accepted`)
```json
{
  "id": 41,
  "mode": "test",
  "status": "pending",
  "amount": 500,
  "phone": "254712345678",
  "account_reference": "ORDER-1001",
  "receipt_number": null,
  "message": null
}
```

> `202 Accepted` means the prompt was accepted, **not** that the customer has paid.
