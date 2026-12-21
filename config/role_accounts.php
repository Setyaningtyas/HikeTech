<?php

return [
    'employee' => [
        'name' => env('STAFF_ACCOUNT_NAME'),
        'email' => env('STAFF_ACCOUNT_EMAIL'),
        'password' => env('STAFF_ACCOUNT_PASSWORD'),
    ],
    'admin' => [
        'name' => env('ADMIN_ACCOUNT_NAME'),
        'email' => env('ADMIN_ACCOUNT_EMAIL'),
        'password' => env('ADMIN_ACCOUNT_PASSWORD'),
    ],
];
