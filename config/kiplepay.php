<?php

return [
    /*
    |--------------------------------------------------------------------------
    | KiplePay Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for KiplePay payment gateway integration
    |
    */

    'merchant_id' => env('KIPLEPAY_MERCHANT_ID', '80000155'),
    'merchant_secret' => env('KIPLEPAY_MERCHANT_SECRET', '123456'),
    'hash_type' => env('KIPLEPAY_HASH_TYPE', '1'), // 1 = SHA1, 2 = SHA256
    
    'environment' => env('KIPLEPAY_ENVIRONMENT', 'uat'), // uat or production
    
    'recurring_api_key' => env('KIPLEPAY_RECURRING_API_KEY', ''),

    // Recurring payment type: null = auto (MPGS-OCB for production, CREAT/CREATAPP for UAT)
    'recurring_payment_type' => env('KIPLEPAY_RECURRING_PAYMENT_TYPE', null),

    'urls' => [
        'uat' => [
            'gateway' => env('KIPLEPAY_UAT_GATEWAY_URL', 'https://uat.kiplepay.com/wcgatewayinit.php'),
            'enquiry' => env('KIPLEPAY_UAT_ENQUIRY_URL', 'https://uat.kiplepay.com/enquiry.php'),
            'api_base' => env('KIPLEPAY_UAT_API_BASE_URL', 'https://uat.kiplepay.com/api/v2.1/thirdparty/'),
            'recurring_api' => env('KIPLEPAY_UAT_RECURRING_API_URL', 'https://gwsandbox.webcash.com.my/v1/recurring/generate'),
        ],
        'production' => [
            'gateway' => env('KIPLEPAY_PRODUCTION_GATEWAY_URL', 'https://kiplepay.com/wcgatewayinit.php'),
            'enquiry' => env('KIPLEPAY_PRODUCTION_ENQUIRY_URL', 'https://kiplepay.com/enquiry.php'),
            'api_base' => env('KIPLEPAY_PRODUCTION_API_BASE_URL', 'https://kiplepay.com/api/v2.1/thirdparty/'),
            'recurring_api' => env('KIPLEPAY_PRODUCTION_RECURRING_API_URL', 'https://gw.webcash.com.my/v1/recurring/generate'),
        ],
    ],
    
    'return_url' => env('KIPLEPAY_RETURN_URL', '/payment/return'),
    'callback_url' => env('KIPLEPAY_CALLBACK_URL', '/payment/callback'),
    
    'test_cards' => [
        'visa' => [
            'number' => '4508750015741019',
            'expiry' => '01/39',
            'cvv' => '123',
        ],
        'mastercard' => [
            'number' => '5123450000000008',
            'expiry' => '01/39',
            'cvv' => '123',
        ],
        'visa_3ds' => [
            'number' => '2223000000000007',
            'expiry' => '01/39',
            'cvv' => '123',
        ],
    ],
    
    'test_accounts' => [
        'merchant_id' => env('KIPLEPAY_TEST_MERCHANT_ID', '80000155'),
        'merchant_secret' => env('KIPLEPAY_TEST_MERCHANT_SECRET', '123456'),
        'member_id' => env('KIPLEPAY_TEST_MEMBER_ID', '20000030'),
        'member_password' => env('KIPLEPAY_TEST_MEMBER_PASSWORD', 'tmp1234'),
    ],
];
