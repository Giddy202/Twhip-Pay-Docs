# Live Keys (`twp_live_`)

Live keys trigger real M-Pesa STK Push prompts when:
1. Merchant KYC verification is `approved`.
2. At least one receiving Till/Paybill destination is `approved` and not suspended.
3. Platform live prompts are enabled.

Never use `twp_live_` keys in automated CI tests or public client code.
