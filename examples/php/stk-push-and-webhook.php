<?php

// 1. Initiate STK Push from Laravel backend
$response = \Illuminate\Support\Facades\Http::withToken(env('TWHIP_PAY_KEY'))
    ->withHeaders(['Idempotency-Key' => 'order-1001-attempt-1'])
    ->post('https://pay.twhip.co.ke/api/v1/pay/stk-push', [
        'registration_id' => 12,
        'phone' => '0712345678',
        'amount' => 500,
        'account_reference' => 'ORDER-1001',
    ]);

$payment = $response->json();

// 2. Check payment status
$status = \Illuminate\Support\Facades\Http::withToken(env('TWHIP_PAY_KEY'))
    ->get("https://pay.twhip.co.ke/api/v1/pay/payments/{$payment['id']}")
    ->json();

// 3. Verify webhook signature
$header = $_SERVER['HTTP_TWHIP_SIGNATURE'] ?? '';
[$t, $v1] = sscanf($header, 't=%d,v1=%64s');
$rawBody = file_get_contents('php://input');
$valid = $t && $v1 && abs(time() - $t) <= 300
    && hash_equals(hash_hmac('sha256', "{$t}.{$rawBody}", env('TWHIP_PAY_WEBHOOK_SECRET')), $v1);
