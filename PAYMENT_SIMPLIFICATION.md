# Payment System Simplification - Tripay QRIS Only

## Overview
The payment system has been simplified to use **Tripay QRIS only**. All manual QRIS static payments and other payment methods have been removed.

## Changes Made

### 1. Configuration Files
- **`.env`**: Updated to specify `PAYMENT_MODE=tripay_qris` and `TRIPAY_ALLOWED_CHANNELS=QRIS`
- **`config/services.php`**: Set Tripay allowed channels to `QRIS` only (default fallback)

### 2. Controller Changes - CheckoutController.php

#### `resolvePaymentMode()` Method
- **Before**: Complex logic to handle multiple payment modes (qris_static, tripay, fallbacks)
- **After**: Always returns `'tripay_qris'` - enforces single payment method

#### `show()` Method
- **Before**: Conditional logic to show either QRIS static UI or Tripay UI
- **After**: Always displays Tripay payment channels, always calls `tripayService->getPaymentChannels()`
- **Removed**: `$qrisImage`, `$qrisName`, `$qrisEnabled` variables passed to view

#### `process()` Method
- **Before**: 
  - Split into two conditional branches (QRIS static vs Tripay)
  - QRIS static: Generated unique_code (1-999), no fee
  - Tripay: Called fee calculation, created Tripay transaction
- **After**:
  - Always uses Tripay flow
  - Always requires `payment_method` parameter (from Tripay channels)
  - Always calculates fees via TripayService
  - Always creates Tripay transaction
  - Always sets `metadata['payment_mode'] = 'tripay_qris'`

#### `showTransaction()` Method
- **Before**: Passed `$qrisImage` and `$qrisName` to view
- **After**: Passes only `$transaction` (cleaner)

#### Removed Method
- **`uploadProof()`**: Manual QRIS proof upload no longer needed
  - Tripay handles payment verification via webhook
  - Users don't manually upload proof

### 3. Routes - routes/web.php
- **Removed**: `Route::post('/transaction/{transaction}/upload-proof', ...)` - manual proof upload route no longer exists

### 4. Views

#### `checkout.blade.php`
- **Removed**: Entire conditional for `$paymentMode === 'qris_static'`
- **Removed**: QRIS image display, QR code upload section
- **Removed**: Kode Unik (unique code) display
- **Kept**: Payment channel selection (now always Tripay channels)
- **Updated**: 
  - Summary always shows "Biaya Payment" (never "Kode Unik")
  - Submit button always says "Bayar Sekarang" (never "Buat Pesanan")
  - Info text always says "Setelah pembayaran dikonfirmasi, data akun akan dikirimkan otomatis..."
  - JavaScript fee calculation always runs (no conditional)

#### `transaction-detail.blade.php`
- **Replaced**: QRIS static payment section with Tripay payment section
- **Before**: 
  - Showed static QR code image
  - Showed unique code requirement
  - Had "Upload Bukti Pembayaran" form
- **After**:
  - Shows "Lanjutkan Pembayaran" button with checkout_url
  - Shows total amount and fee breakdown
  - Info: "Klik tombol di atas untuk melanjutkan pembayaran..."
  - **Removed**: All manual proof upload UI

### 5. TripayService - No Changes
The TripayService already supports QRIS correctly:
- `getPaymentChannels()` - Returns available payment channels from Tripay, filters to allowed channels
- `calculateFee()` - Calculates fees for selected channel
- `createTransaction()` - Creates Tripay transaction
- Configuration in `services.php` already supports filtering by `allowed_channels`

## Payment Flow - After Simplification

```
Customer → Checkout Page (shows Tripay QRIS channels)
         ↓
Customer selects QRIS → Enters customer info + payment method
         ↓
Submit → CheckoutController::process()
         ↓
         Create Transaction (status: pending, payment_mode: tripay_qris)
         ↓
         Call TripayService::createTransaction() with QRIS method
         ↓
         Save Tripay reference, checkout_url, payment_channel to transaction
         ↓
         Redirect to TripayService checkout URL
         ↓
Customer completes payment on Tripay gateway
         ↓
Tripay sends webhook callback → Payment confirmed
         ↓
AutomatedDeliveryService processes delivery (automatic or manual)
         ↓
Customer receives account data via email + dashboard
```

## Environment Configuration

### Required .env Variables
```
TRIPAY_API_KEY=your_tripay_api_key
TRIPAY_PRIVATE_KEY=your_tripay_private_key
TRIPAY_MERCHANT_CODE=your_merchant_code
TRIPAY_IS_PRODUCTION=false    # Use true for production
TRIPAY_ALLOWED_CHANNELS=QRIS  # Only QRIS channel
PAYMENT_MODE=tripay_qris      # Always Tripay QRIS
```

### To Use Production Tripay
Change `.env`:
```
TRIPAY_IS_PRODUCTION=true
```

## Benefits of This Simplification

1. **Single Payment Method** - Users always pay via Tripay QRIS (no confusing options)
2. **Better Security** - No manual QR codes, no manual proof uploads (reduces fraud risk)
3. **Automatic Verification** - Tripay handles payment verification via webhook
4. **Simplified Code** - Removed complex conditional logic
5. **Better UX** - Clear payment flow, no multiple options
6. **Reduced Admin Work** - No manual payment proof verification needed
7. **Scalability** - Easy to add more Tripay channels in future if needed (just update allowed_channels)

## Testing the New Flow

1. Ensure `.env` has Tripay credentials configured
2. Visit checkout page for any product
3. Should see only Tripay QRIS payment options
4. Select QRIS channel and proceed
5. Should be redirected to Tripay checkout page
6. After payment, webhook should confirm and trigger delivery

## Notes

- **Database**: QRIS-related settings (qris_enabled, qris_image, qris_name) remain in database but are unused
- **Backward Compatibility**: Transactions with payment_method='QRIS' (old manual) will not show in checkout
- **Future**: To add another payment method, update TRIPAY_ALLOWED_CHANNELS and Tripay channels will be available
- **WebConfig**: QRIS settings in web_configs table are deprecated but can be deleted if needed

## Deployment Checklist

- [ ] Update `.env` with Tripay credentials and `PAYMENT_MODE=tripay_qris`
- [ ] Run `php artisan migrate` (if there are any pending migrations)
- [ ] Clear cache: `php artisan cache:clear`
- [ ] Test checkout with valid Tripay credentials
- [ ] Verify webhook endpoint is accessible from Tripay (for payment confirmation)
- [ ] Monitor transaction logs for payment processing
