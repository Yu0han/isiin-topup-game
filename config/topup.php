<?php

return [
    /*
    | Driver pembayaran: "simulated" (default, tanpa uang sungguhan) atau "tripay".
    */
    'payment_driver' => env('PAYMENT_DRIVER', 'simulated'),

    /*
    | Driver supplier: "simulated" (default) atau "digiflazz".
    */
    'supplier_driver' => env('SUPPLIER_DRIVER', 'simulated'),

    'tripay' => [
        'api_key' => env('TRIPAY_API_KEY'),
        'private_key' => env('TRIPAY_PRIVATE_KEY'),
        'merchant_code' => env('TRIPAY_MERCHANT_CODE'),
        'sandbox' => env('TRIPAY_SANDBOX', true),
    ],

    'digiflazz' => [
        'username' => env('DIGIFLAZZ_USERNAME'),
        'api_key' => env('DIGIFLAZZ_API_KEY'),
        'testing' => env('DIGIFLAZZ_TESTING', true),
    ],

    // Lama tagihan berlaku (menit)
    'payment_expiry' => 15,
];
