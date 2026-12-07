# Production Integration Checklist

- [ ] Merchant KYC verification is `approved`.
- [ ] Receiving Till/Paybill destination is `approved`.
- [ ] Using `twp_live_...` key stored strictly on the backend.
- [ ] IP allowlist configured on the live API key.
- [ ] Public HTTPS webhook endpoint configured (no redirects, port 443).
- [ ] Webhook handler verifies `Twhip-Signature` (`t=...,v1=...`) and deduplicates by event `id`.
- [ ] Fulfillment waits for `status === "paid"`.
