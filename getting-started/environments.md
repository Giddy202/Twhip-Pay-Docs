# Test & Live Environments

| Feature | Test (`twp_test_...`) | Live (`twp_live_...`) |
|---|---|---|
| Real Safaricom Daraja calls | Never | Yes (when platform prompts are enabled) |
| Money moved | None | Direct to approved merchant destination |
| Shared ledger & live history | Excluded | Recorded once per paid transaction |
| Rate limits & destination checks | Simulated | Full enforcement |

## Test-Mode Phone Outcomes
- `0700000001` -> `failed` (cancelled)
- `0700000002` -> `unresolved`
- Any other valid Kenyan mobile number -> `paid`
