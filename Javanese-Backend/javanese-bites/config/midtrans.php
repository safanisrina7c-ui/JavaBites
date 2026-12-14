<?php

return [
    'is_production'        => (bool) env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized'         => (bool) env('MIDTRANS_IS_SANITIZED', true),
    'is_3ds'               => (bool) env('MIDTRANS_IS_3DS', true),
    'client_key'           => env('MIDTRANS_CLIENT_KEY'),
    'server_key'           => env('MIDTRANS_SERVER_KEY'),
    'signature_secret_key' => env('MIDTRANS_SIGNATURE_SECRET_KEY'),
    'snap_url'             => env('MIDTRANS_IS_PRODUCTION', false)
        ? 'https://app.midtrans.com/snap/v1/transactions'
        : 'https://app.sandbox.midtrans.com/snap/v1/transactions',
    'snap_js'              => env('MIDTRANS_IS_PRODUCTION', false)
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js',
    'admin_wa'             => env('ADMIN_WA_NUMBER', '6285746903695'),
];