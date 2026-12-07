# Webhooks Overview

Configure one HTTPS endpoint per mode (`test` and `live`) under **Developers > Webhooks**.
- URL must use `https://` on port `443` and resolve to a public IPv4 address (no internal/loopback/private IPs, no redirects).
- Respond with any `2xx` status within **5 seconds**; offload heavy order fulfillment to a background queue.
