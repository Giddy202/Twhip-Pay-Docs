# Webhook Troubleshooting

- **SSRF / URL Rejected:** Ensure your domain resolves to a public IPv4 address, uses `https://` on port `443`, and does not redirect.
- **Signature Mismatch:** Verify against the **raw** HTTP request body (`php://input` / `req.rawBody`), not re-encoded JSON, and include the `t.` timestamp prefix.
- **Duplicate Events:** Store processed event `id` values and ignore duplicates.
