# API Keys

Send your secret key in the `Authorization` header:

```http
Authorization: Bearer twp_test_your_key_here
```

- Keys are SHA-256 hashed on the server and shown **once** upon creation.
- Up to 5 active keys per mode (`test` and `live`) per merchant account.
- Keys can be restricted to specific IPv4 addresses or CIDR ranges and revoked immediately.
