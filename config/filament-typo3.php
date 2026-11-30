<?php

declare(strict_types=1);

return [

    'migrations' => [

        'keyType' => env('FILAMENT_TYPO3_KEY_TYPE', 'id')

    ],

    'plans' => [
        'gratis' => [
            'storage_accounts' => 1,
            'files_limit' => 1000,
            'storage_size_limit_gb' => 1,
            'unlimited_files' => false,
            'unlimited_dupes' => false,
            'unlimited_checks' => false,
            'cross_account_dupes' => false,
        ],
        'starter' => [
            'price_monthly' => 300, // in cents (3€)
            'price_yearly' => 3000, // in cents (30€)
            'storage_accounts' => 1,
            'unlimited_files' => true,
            'unlimited_dupes' => true,
            'unlimited_checks' => true,
            'cross_account_dupes' => false,
        ],
        'pro' => [
            'price_monthly' => 600, // in cents (6€)
            'price_yearly' => 6000, // in cents (60€)
            'storage_accounts' => 3,
            'unlimited_files' => true,
            'unlimited_dupes' => true,
            'unlimited_checks' => true,
            'cross_account_dupes' => true,
        ],
        'enterprise' => [
            'contact_us' => true,
        ],
        'trial' => [
            'duration_days' => 2,
            'max_files' => 1000,
            'unlimited_dupes' => true,
        ],
    ],

];
