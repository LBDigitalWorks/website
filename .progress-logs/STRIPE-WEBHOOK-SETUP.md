# Stripe Webhook Configuration Guide

## Webhook Endpoint URL

```
https://yourdomain.com/stripe/webhook
```

*(For local testing, use ngrok or Stripe CLI)*

---

## Events to Subscribe To

When setting up your webhook in the Stripe Dashboard, select these events:

### ✅ Essential Events (Must Have)

1. **`checkout.session.completed`**
   - Triggered when customer completes checkout
   - Updates order with payment details
   - Marks order as completed

2. **`payment_intent.succeeded`**
   - Triggered when payment is successfully captured
   - Primary event for confirming successful payment
   - Marks order as completed

3. **`payment_intent.payment_failed`**
   - Triggered when payment fails or card is declined
   - Marks order as failed
   - Helps track failed transactions

### ⭐ Recommended Events (Highly Recommended)

4. **`charge.refunded`**
   - Triggered when you issue a refund
   - Marks order as refunded
   - Important for accurate order tracking

5. **`charge.dispute.created`**
   - Triggered when customer initiates a chargeback
   - Marks order as disputed
   - Alerts you to potential fraud or customer disputes

---

## How to Configure in Stripe Dashboard

### Step 1: Navigate to Webhooks
1. Log in to https://dashboard.stripe.com
2. Click **Developers** in the left sidebar
3. Click **Webhooks**
4. Click **Add endpoint**

### Step 2: Configure Endpoint
1. **Endpoint URL**: Enter your webhook URL
   - Production: `https://yourdomain.com/stripe/webhook`
   - For testing: Use Stripe CLI or ngrok

2. **Description**: (Optional) "Elvarg Store Order Updates"

3. **Events to send**: Click "Select events"

4. Select the following events:
   - ✅ `checkout.session.completed`
   - ✅ `payment_intent.succeeded`
   - ✅ `payment_intent.payment_failed`
   - ✅ `charge.refunded`
   - ✅ `charge.dispute.created`

5. Click **Add endpoint**

### Step 3: Get Webhook Secret
1. After creating the endpoint, you'll see a **Signing secret** (starts with `whsec_`)
2. Click **Reveal** to see the full secret
3. Copy this secret

### Step 4: Update .env File
```env
STRIPE_WEBHOOK_SECRET=whsec_your_actual_webhook_secret_here
```

---

## Testing Webhooks Locally

### Option 1: Stripe CLI (Recommended)

1. **Install Stripe CLI**:
   ```bash
   # Windows (using Scoop)
   scoop install stripe

   # Mac (using Homebrew)
   brew install stripe/stripe-cli/stripe
   ```

2. **Login to Stripe**:
   ```bash
   stripe login
   ```

3. **Forward webhooks to local server**:
   ```bash
   stripe listen --forward-to http://localhost:8000/stripe/webhook
   ```

4. **Get webhook signing secret**:
   The CLI will display a webhook secret starting with `whsec_`
   Add it to your `.env` file

5. **Trigger test events**:
   ```bash
   stripe trigger checkout.session.completed
   stripe trigger payment_intent.succeeded
   stripe trigger payment_intent.payment_failed
   ```

### Option 2: ngrok

1. **Install ngrok**: https://ngrok.com/download

2. **Start your Laravel server**:
   ```bash
   php artisan serve
   ```

3. **Create ngrok tunnel**:
   ```bash
   ngrok http 8000
   ```

4. **Use ngrok URL in Stripe Dashboard**:
   - Copy the HTTPS URL (e.g., `https://abc123.ngrok.io`)
   - Add webhook endpoint: `https://abc123.ngrok.io/stripe/webhook`

---

## Order Statuses

Your system will automatically update orders to these statuses based on webhook events:

| Status | Event Trigger | Description |
|--------|--------------|-------------|
| `pending` | Order created | Initial status, awaiting payment |
| `completed` | `payment_intent.succeeded` | Payment successful |
| `failed` | `payment_intent.payment_failed` | Payment failed or declined |
| `refunded` | `charge.refunded` | Refund issued by admin |
| `disputed` | `charge.dispute.created` | Customer disputed charge (chargeback) |

---

## Verifying Webhook Delivery

### In Stripe Dashboard:
1. Go to **Developers** → **Webhooks**
2. Click on your endpoint
3. Click **Attempts** tab
4. View success/failure status of recent webhook deliveries

### Check Your Logs:
```bash
# View Laravel logs
tail -f storage/logs/laravel.log
```

Look for entries like:
- `Order X marked as completed via webhook`
- `Order X payment succeeded`
- `Order X refunded`

---

## Webhook Security

Your webhook endpoint is protected by:

✅ **Signature Verification** - Every webhook is verified using Stripe's signature
✅ **Invalid Signature Rejection** - Webhooks with invalid signatures are rejected
✅ **CSRF Exemption** - Webhook route bypasses CSRF protection (necessary for Stripe)
✅ **Logging** - All webhook events are logged for audit trail

---

## Troubleshooting

### Webhook not working?

1. **Check signing secret**:
   - Ensure `STRIPE_WEBHOOK_SECRET` in `.env` matches Stripe Dashboard
   - Secret should start with `whsec_`

2. **Check URL accessibility**:
   - Ensure your webhook URL is publicly accessible
   - Test with: `curl -X POST https://yourdomain.com/stripe/webhook`

3. **Check logs**:
   ```bash
   tail -f storage/logs/laravel.log
   ```

4. **Verify in Stripe Dashboard**:
   - Check webhook delivery attempts
   - Look for error messages

5. **Common issues**:
   - ❌ Wrong webhook secret
   - ❌ HTTPS not working (Stripe requires HTTPS in production)
   - ❌ Server firewall blocking Stripe IPs
   - ❌ Route cache not cleared: `php artisan route:clear`

---

## Production Checklist

Before going live:

- [ ] Webhook endpoint configured in Stripe Dashboard
- [ ] All 5 events selected (checkout.session.completed, payment_intent.succeeded, payment_intent.payment_failed, charge.refunded, charge.dispute.created)
- [ ] Webhook secret added to `.env` file
- [ ] HTTPS working on production server
- [ ] Test webhook with Stripe CLI or test payment
- [ ] Verify order status updates correctly
- [ ] Check logs for any errors
- [ ] Test refund scenario (optional but recommended)

---

## Additional Events (Optional)

Consider adding these for enhanced functionality:

- `charge.succeeded` - Alternative to payment_intent.succeeded
- `charge.failed` - Alternative to payment_intent.payment_failed
- `customer.created` - Track when new customers are created
- `invoice.payment_succeeded` - If you add subscriptions later
- `charge.dispute.closed` - When a dispute is resolved

---

## Support

- **Stripe Webhooks Docs**: https://stripe.com/docs/webhooks
- **Stripe CLI Docs**: https://stripe.com/docs/stripe-cli
- **Testing Webhooks**: https://stripe.com/docs/webhooks/test

---

**Last Updated**: October 26, 2025
**Required Events**: 5 (3 essential + 2 recommended)
**Webhook URL**: `/stripe/webhook`
