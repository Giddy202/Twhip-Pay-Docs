# Testing Guide

Use a `twp_test_...` key to simulate end-to-end payment flows without prompting real phones:
- `0700000001` -> `failed` (`payment.failed`)
- `0700000002` -> `unresolved` (`payment.unresolved`)
- Any other valid Kenyan number (e.g. `0712345678`) -> `paid` (`payment.paid`)
