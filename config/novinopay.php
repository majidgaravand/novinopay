<?php

return [
    'merchant_id' => env('NOVINOPAY_MERCHANT_ID', '00000000-0000-0000-0000-000000000000'),
    'callback_url' => env('NOVINOPAY_CALLBACK_URL', ''),
    'sandbox' => env('NOVINOPAY_SANDBOX', false),
];
