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
        'icon' => 'bx bx-user',
        'url' => 'users.index',
        "permissions" => "user_read",
        'slug' => 'users',
        'submenu' => [
            (object)[
                'name' => 'Users',
                'url' => 'users.index',
                "permissions" => "user_read",
                'slug' => 'users',
            ],
            (object)[
                'name' => 'Admins',
                'url' => 'admins.index',
                "permissions" => "admins_read",
                'slug' => 'admins',
            ],
            (object)[
                'name' => 'Teacher',
                'url' => 'teachers.index',
                "permissions" => "teachers_read",
                'slug' => 'teachers',
            ],
            (object)[
                'name' => 'Parents',
                'url' => 'familys.index',
                "permissions" => "familys_read",
                'slug' => 'familys',
            ],
          
        ]
    ],
    (object)[
        'name' => 'Country',
        'icon' => 'bx bx-user',
        'url' => 'countrys.index',
        "permissions" => "countrys_read",
        'slug' => 'countrys',
        'submenu' => [
            (object)[
                'name' => 'Country',
                'url' => 'countrys.index',
                "permissions" => "countrys_read",
                'slug' => 'countrys',
            ],
        ]
        ],

    (object)[
        'name' => 'Education_System',
        'icon' => 'bx bx-user',
        'url' => 'education_systems.index',
        "permissions" => "educationsystems_read",
        'slug' => 'education_systems',
        'submenu' => [
            (object)[
                'name' => 'Education_System',
                'url' => 'education_systems.index',
                "permissions" => "educationsystems_read",
                'slug' => 'education_systems',
            ],
           
        ]
    ]
,
        (object)[
        'name' => 'Education_Level',
        'icon' => 'bx bx-user',
        'url' => 'education_levels.index',
        "permissions" => "educationlevels_read",
        'slug' => 'education_levels',
        'submenu' => [
            (object)[
                'name' => 'Education_Level',
                'url' => 'education_levels.index',
                "permissions" => "educationlevels_read",
                'slug' => 'education_levels',
            ],
          
        ]
    
]
,
        (object)[
        'name' => 'Subject',
        'icon' => 'bx bx-user',
        'url' => 'subjects.index',
        "permissions" => "subjects_read",
        'slug' => 'subjects',
        'submenu' => [
            (object)[
                'name' => 'Subject',
                'url' => 'subjects.index',
                "permissions" => "subjects_read",
                'slug' => 'subjects',
            ],
          
        ]

    
],
        (object)[
        'name' => 'Category',
        'icon' => 'bx bx-user',
        'url' => 'categorys.index',
        "permissions" => "categorys_read",
        'slug' => 'categorys',
        'submenu' => [
            (object)[
                'name' => 'Category',
                'url' => 'categorys.index',
                "permissions" => "categorys_read",
                'slug' => 'categorys',
            ],
           
        ]

    
],
        (object)[
        'name' => 'Sub Category',
        'icon' => 'bx bx-user',
        'url' => 'sub_categorys.index',
        "permissions" => "subcategorys_read",
        'slug' => 'sub_categorys',
        'submenu' => [
            (object)[
                'name' => 'Sub Category',
                'url' => 'sub_categorys.index',
                "permissions" => "subcategorys_read",
                'slug' => 'sub_categorys',
            ],
           
        ]

    
],
        (object)[
        'name' => 'Course',
        'icon' => 'bx bx-user',
        'url' => 'courses.index',
        "permissions" => "courses_read",
        'slug' => 'courses',
        'submenu' => [
            (object)[
                'name' => 'Course',
                'url' => 'courses.index',
                "permissions" => "courses_read",
                'slug' => 'courses',
            ],
         
        ]

    
],
        (object)[
        'name' => 'Lesson',
        'icon' => 'bx bx-user',
        'url' => 'lessons.index',
        "permissions" => "lessons_read",
        'slug' => 'lessons',
        'submenu' => [
            (object)[
                'name' => 'Lesson',
                'url' => 'lessons.index',
                "permissions" => "lessons_read",
                'slug' => 'lessons',
            ],
          
        ]

    
],
        (object)[
        'name' => 'Quiz',
        'icon' => 'bx bx-user',
        'url' => 'quizs.index',
        "permissions" => "quizs_read",
        'slug' => 'quizs',
        'submenu' => [
            (object)[
                'name' => 'Quiz',
                'url' => 'quizs.index',
                "permissions" => "quizs_read",
                'slug' => 'quizs',
            ],
        ]

    
],
        (object)[
        'name' => 'Order',
        'icon' => 'bx bx-user',
        'url' => 'orders.index',
        "permissions" => "orders_read",
        'slug' => 'orders',
        'submenu' => [
            (object)[
                'name' => 'Order',
                'url' => 'orders.index',
                "permissions" => "orders_read",
                'slug' => 'orders',
            ],
           
        ]

    
],
        (object)[
        'name' => 'Transaction',
        'icon' => 'bx bx-user',
        'url' => 'transactions.index',
        "permissions" => "transactions_read",
        'slug' => 'transactions',
        'submenu' => [
            (object)[
                'name' => 'Transaction',
                'url' => 'transactions.index',
                "permissions" => "transactions_read",
                'slug' => 'transactions',
            ],
           
        ]

    
]];


