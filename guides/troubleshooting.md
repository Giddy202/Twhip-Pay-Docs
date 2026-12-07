# Troubleshooting

- **`401 Unauthorized`:** Key is missing, malformed, or revoked.
- **`403 Forbidden`:** IP address is not in the key's allowlist, or Twhip Pay is inactive for the account.
- **`422 Unprocessable Entity`:** Invalid phone/amount, unapproved `registration_id`, rate limit/cooldown, or reused `Idempotency-Key` with a different body.
