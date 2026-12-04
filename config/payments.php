<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Payment Gateway
    |--------------------------------------------------------------------------
    |
    | Semua kredensial dibaca dari environment variables. Mode "manual"
    | digunakan saat kredensial gateway belum tersedia; pembayaran tetap
    | diverifikasi dari sisi server oleh administrator.
    |
    */

    'driver' => env('PAYMENT_GATEWAY', 'manual'),

    'expiry_minutes' => (int) env('PAYMENT_EXPIRY_MINUTES', 1440),

    'methods' => [
        'transfer' => [
            'label' => 'Transfer Bank',
            'description' => 'Transfer ke rekening bank LUMINA',
        ],
        'ewallet' => [
            'label' => 'E-Wallet',
            'description' => 'DANA, OVO, GoPay, atau ShopeePay',
        ],
        'qris' => [
            'label' => 'QRIS',
            'description' => 'Scan QR dengan aplikasi pembayaran',
        ],
        'va' => [
            'label' => 'Virtual Account',
            'description' => 'Bayar melalui nomor virtual account',
        ],
        'other' => [
            'label' => 'Metode Lainnya',
            'description' => 'Metode pembayaran lain yang didukung gateway',
        ],
    ],

    'ewallets' => [
        'dana' => 'DANA',
        'ovo' => 'OVO',
        'gopay' => 'GoPay',
        'shopeepay' => 'ShopeePay',
    ],

    'banks' => [
        'bca' => ['name' => 'BCA', 'account' => env('PAYMENT_BANK_BCA', '1234567890'), 'holder' => 'PT Lumina Cahaya Nusantara'],
        'mandiri' => ['name' => 'Mandiri', 'account' => env('PAYMENT_BANK_MANDIRI', '7890123456'), 'holder' => 'PT Lumina Cahaya Nusantara'],
        'bni' => ['name' => 'BNI', 'account' => env('PAYMENT_BANK_BNI', '8877665544'), 'holder' => 'PT Lumina Cahaya Nusantara'],
        'bri' => ['name' => 'BRI', 'account' => env('PAYMENT_BANK_BRI', '2233445566'), 'holder' => 'PT Lumina Cahaya Nusantara'],
    ],

    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
        'snap_url' => env('MIDTRANS_SNAP_URL'),
        'api_url' => env('MIDTRANS_API_URL'),
    ],

    'xendit' => [
        'secret_key' => env('XENDIT_SECRET_KEY'),
        'callback_token' => env('XENDIT_CALLBACK_TOKEN'),
        'api_url' => env('XENDIT_API_URL', 'https://api.xendit.co'),
    ],
];
