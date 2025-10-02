<?php

return [
    (object)[
        'name' => 'Dashboard',
        'icon' => 'bx bx-home-circle',
        'url' => 'dashboard-analytics',
        "permissions" => "dashboard",
        'slug' => 'dashboard',
    ],

    (object)[
        'name' => 'people_Management',
        'icon' => 'bx bx-group',
        'url' => 'users.index',
        "permissions" => "user_read",
        'slug' => 'users',
        'submenu' => [
            (object)[
                'name' => 'Users',
                'icon' => 'bx bx-user',
                'url' => 'users.index',
                "permissions" => "user_read",
                'slug' => 'users',
            ],
            (object)[
                'name' => 'Admins',
                'icon' => 'bx bx-shield-quarter',
                'url' => 'admins.index',
                "permissions" => "admins_read",
                'slug' => 'admins',
            ],
         
        ]
    ]
    
    
,
        (object)[
        'name' => 'Symbol',
        'icon' => 'bx bx-user',
        'url' => 'symbols.index',
        "permissions" => "symbols_read",
        'slug' => 'symbols',
        'submenu' => [
            (object)[
                'name' => 'Symbol',
                'url' => 'symbols.index',
                "permissions" => "symbols_read",
                'slug' => 'symbols',
            ],
            (object)[
                'name' => 'Create Symbol',
                'url' => 'symbols.create',
                "permissions" => "symbols_create",
                'slug' => 'symbols.create',
            ]]

    
],
        (object)[
        'name' => 'Trading Account',
        'icon' => 'bx bx-user',
        'url' => 'trading_accounts.index',
        "permissions" => "tradingaccounts_read",
        'slug' => 'trading_accounts',
        'submenu' => [
            (object)[
                'name' => 'Trading Account',
                'url' => 'trading_accounts.index',
                "permissions" => "tradingaccounts_read",
                'slug' => 'trading_accounts',
            ],
            (object)[
                'name' => 'Create TradingAccount',
                'url' => 'trading_accounts.create',
                "permissions" => "tradingaccounts_create",
                'slug' => 'trading_accounts.create',
            ]]

    
]];
