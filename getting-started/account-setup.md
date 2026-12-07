# Merchant Account & KYC Setup

Before sending live M-Pesa prompts:
1. Complete **KYC Verification** (`/standalone/pay/kyc`) with business details, representative ID, and M-Pesa ownership proof.
2. Register your receiving Till or Paybill under **Accounts / Destinations** (`/standalone/pay/merchants`) for separate destination verification.
3. Once both KYC and the destination are approved, create a `twp_live_...` key under **Developers > API Keys**.
