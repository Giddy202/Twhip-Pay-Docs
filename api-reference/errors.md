# Errors & Rate Limits

| HTTP Status | Meaning |
|---|---|
| `401` | Missing, invalid, or revoked API key |
| `403` | Twhip Pay inactive for tenant, or client IP not in key's allowlist |
| `404` | Payment not found for this key's tenant and mode |
| `422` | Validation error, unapproved destination, or limit/cooldown refusal (read `message`) |
| `429` | Rate limit exceeded (120 requests/minute per API key) |
