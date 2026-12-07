# Payment Lifecycle

```text
POST /stk-push -> 202 (initiating / pending)
                     |
     +---------------+---------------+
     |               |               |
   paid           failed        unresolved
 (fulfill)      (new key)    (check statement)
```
