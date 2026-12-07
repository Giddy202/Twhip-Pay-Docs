const crypto = require('crypto');

async function initiateStkPush() {
  const res = await fetch('https://pay.twhip.co.ke/api/v1/pay/stk-push', {
    method: 'POST',
    headers: {
      Authorization: `Bearer ${process.env.TWHIP_PAY_KEY}`,
      'Idempotency-Key': 'order-1001-attempt-1',
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({
      registration_id: 12,
      phone: '0712345678',
      amount: 500,
      account_reference: 'ORDER-1001',
    }),
  });
  return res.json();
}

function verifyWebhookSignature(rawBody, signatureHeader, secret) {
  const match = /^t=(\d+),v1=([a-f0-9]{64})$/.exec(signatureHeader || '');
  if (!match) return false;
  const [, t, v1] = match;
  if (Math.abs(Math.floor(Date.now() / 1000) - Number(t)) > 300) return false;
  const expected = crypto.createHmac('sha256', secret).update(`${t}.${rawBody}`).digest('hex');
  return crypto.timingSafeEqual(Buffer.from(expected), Buffer.from(v1));
}

module.exports = { initiateStkPush, verifyWebhookSignature };
