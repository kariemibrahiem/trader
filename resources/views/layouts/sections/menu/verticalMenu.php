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
        'name' => 'admins_Management',
        'icon' => 'bx bx-group',
        'url' => 'users.index',
        "permissions" => "admins_read",
        'slug' => 'users',
        'submenu' => [
            (object)[
                'name' => 'Admins',
                'icon' => 'bx bx-shield-quarter',
                'url' => 'admins.index',
                "permissions" => "admins_read",
                'slug' => 'admins',
            ],
            (object)[
                'name' => 'Create_admin',
                'url' => 'admins.create',
                "permissions" => "admins_create",
                'slug' => 'admins.create',
            ]]
        ]
            
        ,

         (object)[
            'name' => 'users_management',
            'icon' => 'bx bx-user',
            'url' => 'trading_accounts.index',
            "permissions" => "user_read",
            'slug' => 'trading_accounts',
            'submenu' => [
                (object)[
                    'name' => 'Users',
                    'icon' => 'bx bx-user',
                    'url' => 'users.index',
                    "permissions" => "user_read",
                    'slug' => 'users',
                ],
                (object)[
                    'name' => 'trading_account',
                    'url' => 'trading_accounts.index',
                    "permissions" => "tradingaccounts_read",
                    'slug' => 'trading_accounts',
                ],
                (object)[
                    'name' => 'user_transaction',
                    'url' => 'user_transactions.index',
                    "permissions" => "usertransactions_read",
                    'slug' => 'user_transactions',
                ],
                (object)[
                    'name' => 'Bot',
                    'url' => 'bots.index',
                    "permissions" => "bots_read",
                    'slug' => 'bots',
                ],
                (object)[
                    'name' => 'Order',
                    'url' => 'orders.index',
                    "permissions" => "orders_read",
                    'slug' => 'orders',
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
                'name' => 'create_symbol',
                'url' => 'symbols.create',
                "permissions" => "symbols_create",
                'slug' => 'symbols.create',
            ]]

    
        ],
           
        (object)[
        'name' => 'Wallet',
        'icon' => 'bx bx-user',
        'url' => 'wallets.index',
        "permissions" => "wallets_read",
        'slug' => 'wallets',
        'submenu' => [
            (object)[
                'name' => 'Wallet',
                'url' => 'wallets.index',
                "permissions" => "wallets_read",
                'slug' => 'wallets',
            ],
            (object)[
                'name' => 'Wallet_Log',
                'url' => 'wallet_logs.index',
                "permissions" => "walletlogs_read",
                'slug' => 'wallet_logs',
            ],
            ]

    
    
        ],
     (object)[
        'name' => 'role',
        'icon' => 'bx bx-user',
        'url' => 'Role.index',
        "permissions" => "wallets_read",
        'slug' => 'role',
        'submenu' => [
            (object)[
                'name' => 'role',
                'url' => 'Role.index',
                "permissions" => "wallets_read",
                'slug' => 'Role',
            ],
            // (object)[
            //     'name' => 'Wallet_Log',
            //     'url' => 'wallet_logs.index',
            //     "permissions" => "walletlogs_read",
            //     'slug' => 'wallet_logs',
            // ],
            ]

    
    
],
        (object)[
        'name' => 'Setting',
        'icon' => 'bx bx-user',
        'url' => 'settings.index',
        "permissions" => "settings_read",
        'slug' => 'settings',
        'submenu' => [
            (object)[
                'name' => 'Setting',
                'url' => 'settings.index',
                "permissions" => "settings_read",
                'slug' => 'settings',
            ],
           ]

    
]];
