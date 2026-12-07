# List Approved Numbers

```http
GET /api/v1/pay/numbers
Authorization: Bearer twp_test_your_key_here
```

Returns each `registration_id`, `type` (`till`/`paybill`), `receiving_number`, `business_name`, and `status` belonging to the API key's tenant.
