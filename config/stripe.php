<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Stripe API Keys
    |--------------------------------------------------------------------------
    |
    | Your Stripe publishable and secret keys. Get them from your Stripe
    | dashboard at https://dashboard.stripe.com/apikeys
    |
    */

    'key' => env('STRIPE_KEY'),
    'secret' => env('STRIPE_SECRET'),
    'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | Stripe API Version
    |--------------------------------------------------------------------------
    |
    | The Stripe API version to use. Leave null to use the default version.
    |
    */

    'api_version' => null,

    /*
    |--------------------------------------------------------------------------
    | Currency
    |--------------------------------------------------------------------------
    |
    | The default currency for your store.
    |
    */

    'currency' => 'usd',

    /*
    |--------------------------------------------------------------------------
    | Payment Success URL
    |--------------------------------------------------------------------------
    |
    | The URL to redirect to after a successful payment.
    |
    */

    'success_url' => env('APP_URL') . '/store/success?session_id={CHECKOUT_SESSION_ID}',

    /*
    |--------------------------------------------------------------------------
    | Payment Cancel URL
    |--------------------------------------------------------------------------
    |
    | The URL to redirect to if the payment is cancelled.
    |
    */

    'cancel_url' => env('APP_URL') . '/store',
];
