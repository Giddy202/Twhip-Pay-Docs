# Security Best Practices

- **Backend-Only Secrets:** Never embed `twp_test_` or `twp_live_` keys in browser JS, HTML, or mobile app binaries.
- **IP Allowlisting:** Restrict `twp_live_` keys to your production server's static IPv4/CIDR addresses.
- **Rotate & Revoke:** Revoke compromised keys immediately in **Developers > API Keys**.
- **Verify Webhooks:** Always verify `Twhip-Signature` (`t=...,v1=...`) and reject timestamps older than 5 minutes.
