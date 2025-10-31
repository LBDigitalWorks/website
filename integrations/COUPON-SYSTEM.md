# Coupon Code System

A complete coupon code system for the Elvarg store, allowing administrators to create discount codes that users can apply during checkout.

## Features ✅

- **Percentage or Fixed Amount** discounts
- **Maximum usage limits** (or unlimited)
- **Minimum purchase requirements**
- **Date range validity** (start date and expiration)
- **Active/Inactive toggle**
- **Usage tracking** (times used counter)
- **Admin management panel**
- **Real-time validation** during checkout

---

## Database Schema

### `coupons` Table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| code | string(50) | Unique coupon code (e.g., "WELCOME10") |
| type | enum | 'percentage' or 'fixed' |
| value | decimal(10,2) | Percentage (e.g., 10.00 = 10%) or Fixed amount in dollars |
| max_uses | integer (nullable) | Maximum times can be used (NULL = unlimited) |
| times_used | integer | Counter of how many times it's been used |
| minimum_purchase | decimal(10,2) (nullable) | Minimum purchase amount required |
| valid_from | timestamp (nullable) | When coupon becomes valid |
| valid_until | timestamp (nullable) | When coupon expires |
| active | boolean | Is the coupon active? |
| description | text (nullable) | Admin description/notes |
| created_at | timestamp | When coupon was created |
| updated_at | timestamp | Last update time |

### `orders` Table Updates

Added columns:
- `coupon_id` - Foreign key to coupons table
- `discount_cents` - Discount amount applied in cents
- `subtotal_cents` - Original price before discount

---

## API Endpoints

### Validate Coupon

Validates a coupon code and calculates the discount.

**Endpoint:** `POST /api/store/validate-coupon`

**Authentication:** Requires authenticated user

**Request:**
```json
{
  "code": "WELCOME10",
  "subtotal_cents": 5000
}
```

**Success Response (200):**
```json
{
  "success": true,
  "coupon": {
    "id": 1,
    "code": "WELCOME10",
    "type": "percentage",
    "value": "10.00",
    "description": "Welcome discount"
  },
  "discount_cents": 500,
  "discount_formatted": "$5.00",
  "new_total_cents": 4500,
  "new_total_formatted": "$45.00"
}
```

**Error Responses:**

**404** - Invalid coupon:
```json
{
  "success": false,
  "message": "Invalid coupon code."
}
```

**400** - Expired/inactive:
```json
{
  "success": false,
  "message": "This coupon is no longer valid."
}
```

**400** - Minimum not met:
```json
{
  "success": false,
  "message": "Minimum purchase of $50.00 required for this coupon."
}
```

### Checkout with Coupon

Apply a coupon during checkout.

**Endpoint:** `POST /api/store/checkout`

**Request:**
```json
{
  "ign": "PlayerName",
  "items": [...],
  "total_cents": 4500,
  "coupon_code": "WELCOME10"
}
```

The checkout process will:
1. Validate the coupon
2. Calculate the discount
3. Apply discount to Stripe session
4. Store coupon info in order
5. Increment coupon usage counter

---

## Admin Panel

### Access

Visit: `https://elvarg.io/admin/coupons`

(Requires admin privileges)

### Features

**View All Coupons:**
- Code
- Type (Percentage/Fixed)
- Value
- Usage (times_used / max_uses)
- Status (Active/Inactive/Expired)
- Valid dates

**Create New Coupon:**
- Code (automatically uppercased)
- Type (Percentage or Fixed Amount)
- Value
- Max Uses (leave blank for unlimited)
- Minimum Purchase
- Valid From date
- Valid Until date
- Description

**Edit Coupon:**
- Update any field
- Toggle active/inactive
- Cannot change code if already used

**Delete Coupon:**
- Remove coupon completely
- Associated orders retain coupon data

---

## Creating Coupons

### Example: 10% Off Welcome Coupon

```
Code: WELCOME10
Type: Percentage
Value: 10.00
Max Uses: (blank - unlimited)
Minimum Purchase: (blank)
Valid From: 2025-10-01
Valid Until: 2025-12-31
Description: Welcome discount for new players
```

### Example: $5 Off Orders Over $50

```
Code: SAVE5
Type: Fixed
Value: 5.00
Max Uses: 100
Minimum Purchase: 50.00
Valid From: (blank)
Valid Until: 2025-11-30
Description: Black Friday promotion
```

### Example: Limited Time Flash Sale

```
Code: FLASH50
Type: Percentage
Value: 50.00
Max Uses: 50
Minimum Purchase: (blank)
Valid From: 2025-10-28 12:00:00
Valid Until: 2025-10-28 18:00:00
Description: 6-hour flash sale - 50% off
```

---

## How It Works

### User Flow:

1. **User adds items to cart**
2. **User clicks "Have a coupon code?"**
3. **User enters coupon code** (e.g., "WELCOME10")
4. **System validates coupon** via API
5. **Discount is applied** and shown in UI
6. **User proceeds to checkout**
7. **Stripe charges discounted amount**
8. **Coupon usage counter increments**

### Validation Checks:

1. ✅ Coupon code exists
2. ✅ Coupon is active
3. ✅ Current date is within valid range
4. ✅ Max uses not exceeded
5. ✅ Minimum purchase requirement met

If any check fails, coupon is rejected with appropriate error message.

---

## Frontend Integration

### Store Page (resources/js/store.js)

The store already has cart functionality. To add coupon support:

**1. Add coupon input field:**

```html
<div class="coupon-section" style="margin-top: 1rem;">
  <input
    type="text"
    id="couponCode"
    placeholder="Enter coupon code"
    style="text-transform: uppercase;"
  />
  <button onclick="applyCoupon()">Apply</button>
  <div id="couponMessage"></div>
</div>
```

**2. Add JavaScript validation:**

```javascript
let appliedCoupon = null;
let subtotalCents = 0;
let discountCents = 0;

async function applyCoupon() {
  const code = document.getElementById('couponCode').value.trim();
  const messageEl = document.getElementById('couponMessage');

  if (!code) {
    messageEl.textContent = 'Please enter a coupon code';
    return;
  }

  try {
    const response = await fetch('/api/store/validate-coupon', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
      },
      body: JSON.stringify({
        code: code,
        subtotal_cents: subtotalCents,
      }),
    });

    const data = await response.json();

    if (data.success) {
      appliedCoupon = data.coupon;
      discountCents = data.discount_cents;

      messageEl.style.color = 'green';
      messageEl.textContent = `✓ Coupon applied! ${data.discount_formatted} off`;

      updateCartTotal();
    } else {
      messageEl.style.color = 'red';
      messageEl.textContent = data.message;
    }
  } catch (error) {
    messageEl.style.color = 'red';
    messageEl.textContent = 'Failed to apply coupon';
  }
}

function updateCartTotal() {
  const total = subtotalCents - discountCents;
  document.getElementById('cartTotal').textContent = '$' + (total / 100).toFixed(2);
}
```

**3. Include coupon in checkout:**

```javascript
async function checkout() {
  const payload = {
    ign: ign,
    items: cartItems,
    total_cents: subtotalCents - discountCents,
    coupon_code: appliedCoupon ? appliedCoupon.code : null,
  };

  // Send to checkout endpoint...
}
```

---

## Model Methods

### Coupon Model

```php
// Check if coupon is valid
$coupon->isValid(); // Returns true/false

// Check if can apply to amount
$coupon->canApplyToAmount(50.00); // Returns true/false

// Calculate discount in dollars
$discount = $coupon->calculateDiscount(50.00); // Returns 5.00 (if 10% off)

// Calculate discount in cents
$discountCents = $coupon->calculateDiscountCents(5000); // Returns 500

// Increment usage counter
$coupon->incrementUsage();

// Scopes
Coupon::active()->get(); // Get active coupons
Coupon::currentlyValid()->get(); // Get currently valid coupons
```

---

## Coupon Types Explained

### Percentage Discount

**Example:** 10% off

```
Type: percentage
Value: 10.00

Cart: $50.00
Discount: $5.00 (10% of $50.00)
Final: $45.00
```

### Fixed Amount Discount

**Example:** $5 off

```
Type: fixed
Value: 5.00

Cart: $50.00
Discount: $5.00
Final: $45.00

Cart: $3.00
Discount: $3.00 (can't discount more than total)
Final: $0.00
```

---

## Best Practices

### Coupon Code Naming

**Good Examples:**
- WELCOME10 (10% welcome discount)
- SAVE5 ($5 off)
- SUMMER2025 (seasonal promotion)
- FLASH50 (flash sale)
- VIP20 (VIP member discount)

**Bad Examples:**
- abc123 (not descriptive)
- coupon (too generic)
- asdf (unprofessional)

### Setting Expiration Dates

- **Short-term promotions**: Set both valid_from and valid_until
- **Seasonal sales**: Set valid_until to end of season
- **Welcome codes**: Leave valid_until blank for permanent availability
- **Flash sales**: Use specific hour ranges (e.g., 12:00 - 18:00 same day)

### Usage Limits

- **General promotions**: No max_uses limit
- **Limited offers**: Set max_uses (e.g., "First 100 customers")
- **Per-user codes**: Set max_uses to 1
- **Influencer codes**: Set max_uses to track effectiveness

---

## Troubleshooting

### Coupon Not Working

**1. Check if coupon is active**
```sql
SELECT * FROM coupons WHERE code = 'WELCOME10';
```

**2. Check expiration dates**
```sql
SELECT code, valid_from, valid_until, NOW()
FROM coupons
WHERE code = 'WELCOME10';
```

**3. Check usage limit**
```sql
SELECT code, times_used, max_uses
FROM coupons
WHERE code = 'WELCOME10';
```

**4. Check minimum purchase**
```sql
SELECT code, minimum_purchase
FROM coupons
WHERE code = 'WELCOME10';
```

### Reset Coupon Usage

```sql
UPDATE coupons
SET times_used = 0
WHERE code = 'WELCOME10';
```

### Extend Coupon Expiration

```sql
UPDATE coupons
SET valid_until = '2025-12-31 23:59:59'
WHERE code = 'WELCOME10';
```

---

## Security Considerations

- ✅ Coupon codes are validated server-side (can't be bypassed)
- ✅ Price calculations verified on backend
- ✅ Discount applied to Stripe (actual charge is correct)
- ✅ Coupon usage incremented only after successful order
- ✅ Coupons can't reduce total below $0
- ✅ Admin-only access to create/manage coupons

---

## Testing

### Create Test Coupons

```sql
-- 10% off coupon
INSERT INTO coupons (code, type, value, active, created_at, updated_at)
VALUES ('TEST10', 'percentage', 10.00, 1, NOW(), NOW());

-- $5 off coupon
INSERT INTO coupons (code, type, value, active, created_at, updated_at)
VALUES ('TEST5', 'fixed', 5.00, 1, NOW(), NOW());
```

### Test Validation

```bash
# Valid coupon
curl -X POST http://localhost:8000/api/store/validate-coupon \
  -H "Content-Type: application/json" \
  -H "Cookie: your-session-cookie" \
  -d '{"code":"TEST10","subtotal_cents":5000}'

# Invalid coupon
curl -X POST http://localhost:8000/api/store/validate-coupon \
  -H "Content-Type: application/json" \
  -H "Cookie: your-session-cookie" \
  -d '{"code":"INVALID","subtotal_cents":5000}'
```

---

## Future Enhancements

Possible additions:
- Per-user coupon tracking (one use per user)
- Product-specific coupons (only applies to certain categories)
- Stackable coupons (multiple coupons on one order)
- Auto-apply coupons (based on cart contents)
- Coupon analytics dashboard
- Email notifications for coupon expiration

---

**Your coupon system is now ready!** 🎉

To create your first coupon, visit `/admin/coupons` and click "Create New Coupon".
