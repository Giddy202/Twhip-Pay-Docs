# Retries & Replay

Failed webhook deliveries (non-2xx response or >5s timeout) are automatically retried at:
- `1` minute
- `5` minutes
- `30` minutes
- `120` minutes (2 hours)
- `720` minutes (12 hours)

You can also manually resend any delivery from **Developers > Webhooks**. Always deduplicate by the payload `id` field so duplicate deliveries are idempotent.
