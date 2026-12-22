<?php

return [
    'default_currency' => 'USD',

    'currencies' => [
        'USD' => ['symbol' => '$', 'rate' => 1.00, 'label' => 'US Dollar'],
        'EUR' => ['symbol' => '€', 'rate' => 0.92, 'label' => 'Euro'],
        'GBP' => ['symbol' => '£', 'rate' => 0.79, 'label' => 'British Pound'],
        'OMR' => ['symbol' => 'OMR ', 'rate' => 0.38, 'label' => 'Omani Rial'],
        'AED' => ['symbol' => 'AED ', 'rate' => 3.67, 'label' => 'UAE Dirham'],
        'SAR' => ['symbol' => 'SAR ', 'rate' => 3.75, 'label' => 'Saudi Riyal'],
        'BDT' => ['symbol' => '৳', 'rate' => 120.00, 'label' => 'Bangladeshi Taka'],
    ],

    'gateways' => [
        'stripe' => ['name' => 'Stripe (Cards / Apple Pay)', 'enabled' => true],
        'sslcommerz' => ['name' => 'SSLCommerz (BD / MFS)', 'enabled' => true],
        'paypal' => ['name' => 'PayPal Express', 'enabled' => true],
    ],
];
