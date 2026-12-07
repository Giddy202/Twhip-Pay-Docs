# HMAC-SHA256 Signature Verification

Every webhook request includes:

```http
Twhip-Signature: t=<unix_timestamp>,v1=<hex_hmac_sha256>
```

Compute the expected signature over `"{$t}.{$rawBody}"` using your endpoint's signing secret, compare with `hash_equals()` / `crypto.timingSafeEqual()`, and reject timestamps older than 5 minutes (`300` seconds).

```php
[$t, $v1] = sscanf($_SERVER['HTTP_TWHIP_SIGNATURE'] ?? '', 't=%d,v1=%64s');
$body = file_get_contents('php://input');
$valid = $t && $v1 && abs(time() - $t) <= 300
    && hash_equals(hash_hmac('sha256', "{$t}.{$body}", $signingSecret), $v1);
```
