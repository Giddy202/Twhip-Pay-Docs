#!/usr/bin/env bash
set -euo pipefail

BASE_URL="${TWHIP_PAY_BASE_URL:-https://pay.twhip.co.ke/api/v1/pay}"
API_KEY="${TWHIP_PAY_KEY:-twp_test_your_key_here}"

# 1. List approved numbers
curl -sS "${BASE_URL}/numbers" \
  -H "Authorization: Bearer ${API_KEY}" \
  -H "Accept: application/json"

# 2. Initiate STK Push
curl -sS -X POST "${BASE_URL}/stk-push" \
  -H "Authorization: Bearer ${API_KEY}" \
  -H "Idempotency-Key: order-1001-attempt-1" \
  -H "Content-Type: application/json" \
  -d '{"registration_id":12,"phone":"0712345678","amount":500,"account_reference":"ORDER-1001"}'

# 3. Check payment status
curl -sS "${BASE_URL}/payments/41" \
  -H "Authorization: Bearer ${API_KEY}" \
  -H "Accept: application/json"
