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
            (object)[
                'name' => 'Teacher',
                'icon' => 'bx bx-book',
                'url' => 'teachers.index',
                "permissions" => "teachers_read",
                'slug' => 'teachers',
            ],
            (object)[
                'name' => 'Parents',
                'icon' => 'bx bx-user-check',
                'url' => 'familys.index',
                "permissions" => "familys_read",
                'slug' => 'familys',
            ],
        ]
    ],

    (object)[
        'name' => 'Country',
        'icon' => 'bx bx-globe',
        'url' => 'countrys.index',
        "permissions" => "countrys_read",
        'slug' => 'countrys',
        'submenu' => [
            (object)[
                'name' => 'Country',
                'icon' => 'bx bx-flag',
                'url' => 'countrys.index',
                "permissions" => "countrys_read",
                'slug' => 'countrys',
            ],
        ]
    ],

    (object)[
        'name' => 'Education_System',
        'icon' => 'bx bx-building',
        'url' => 'education_systems.index',
        "permissions" => "educationsystems_read",
        'slug' => 'education_systems',
        'submenu' => [
            (object)[
                'name' => 'Education_System',
                'icon' => 'bx bx-book-open',
                'url' => 'education_systems.index',
                "permissions" => "educationsystems_read",
                'slug' => 'education_systems',
            ],
        ]
    ],

    (object)[
        'name' => 'Education_Level',
        'icon' => 'bx bx-book-alt',
        'url' => 'education_levels.index',
        "permissions" => "educationlevels_read",
        'slug' => 'education_levels',
        'submenu' => [
            (object)[
                'name' => 'Education_Level',
                'icon' => 'bx bx-bookmark',
                'url' => 'education_levels.index',
                "permissions" => "educationlevels_read",
                'slug' => 'education_levels',
            ],
        ]
    ],

    (object)[
        'name' => 'Subject',
        'icon' => 'bx bx-book-content',
        'url' => 'subjects.index',
        "permissions" => "subjects_read",
        'slug' => 'subjects',
        'submenu' => [
            (object)[
                'name' => 'Subject',
                'icon' => 'bx bx-book-content',
                'url' => 'subjects.index',
                "permissions" => "subjects_read",
                'slug' => 'subjects',
            ],
        ]
    ],

    (object)[
        'name' => 'Category',
        'icon' => 'bx bx-category',
        'url' => 'categorys.index',
        "permissions" => "categorys_read",
        'slug' => 'categorys',
        'submenu' => [
            (object)[
                'name' => 'Category',
                'icon' => 'bx bx-category',
                'url' => 'categorys.index',
                "permissions" => "categorys_read",
                'slug' => 'categorys',
            ],
        ]
    ],

    (object)[
        'name' => 'Sub Category',
        'icon' => 'bx bx-detail',
        'url' => 'sub_categorys.index',
        "permissions" => "subcategorys_read",
        'slug' => 'sub_categorys',
        'submenu' => [
            (object)[
                'name' => 'Sub Category',
                'icon' => 'bx bx-detail',
                'url' => 'sub_categorys.index',
                "permissions" => "subcategorys_read",
                'slug' => 'sub_categorys',
            ],
        ]
    ],

    (object)[
        'name' => 'Course',
        'icon' => 'bx bx-book-reader',
        'url' => 'courses.index',
        "permissions" => "courses_read",
        'slug' => 'courses',
        'submenu' => [
            (object)[
                'name' => 'Course',
                'icon' => 'bx bx-book-reader',
                'url' => 'courses.index',
                "permissions" => "courses_read",
                'slug' => 'courses',
            ],
        ]
    ],

    (object)[
        'name' => 'Lesson',
        'icon' => 'bx bx-notepad',
        'url' => 'lessons.index',
        "permissions" => "lessons_read",
        'slug' => 'lessons',
        'submenu' => [
            (object)[
                'name' => 'Lesson',
                'icon' => 'bx bx-notepad',
                'url' => 'lessons.index',
                "permissions" => "lessons_read",
                'slug' => 'lessons',
            ],
        ]
    ],

    (object)[
        'name' => 'Quiz',
        'icon' => 'bx bx-question-mark',
        'url' => 'quizs.index',
        "permissions" => "quizs_read",
        'slug' => 'quizs',
        'submenu' => [
            (object)[
                'name' => 'Quiz',
                'icon' => 'bx bx-question-mark',
                'url' => 'quizs.index',
                "permissions" => "quizs_read",
                'slug' => 'quizs',
            ],
        ]
    ],

    (object)[
        'name' => 'Order',
        'icon' => 'bx bx-cart',
        'url' => 'orders.index',
        "permissions" => "orders_read",
        'slug' => 'orders',
        'submenu' => [
            (object)[
                'name' => 'Order',
                'icon' => 'bx bx-cart',
                'url' => 'orders.index',
                "permissions" => "orders_read",
                'slug' => 'orders',
            ],
        ]
    ],

    (object)[
        'name' => 'Transaction',
        'icon' => 'bx bx-transfer-alt',
        'url' => 'transactions.index',
        "permissions" => "transactions_read",
        'slug' => 'transactions',
        'submenu' => [
            (object)[
                'name' => 'Transaction',
                'icon' => 'bx bx-transfer-alt',
                'url' => 'transactions.index',
                "permissions" => "transactions_read",
                'slug' => 'transactions',
            ],
        ]
    ],

        (object)[
        'name' => 'Content',
        'icon' => 'bx bx-user',
        'url' => 'contents.index',
        "permissions" => "contents_read",
        'slug' => 'contents',
        'submenu' => [
            (object)[
                'name' => 'All Content',
                'url' => 'contents.index',
                "permissions" => "contents_read",
                'slug' => 'contents',
            ],
           
        ]
        ]
    
    ];
