<?php

return [
    'enabled' => (bool) env('DEMO_MODE', true),

    'accounts' => [
        [
            'role' => 'admin',
            'label' => 'Admin Demo',
            'name' => 'Admin',
            'email' => 'admin@dynamic.com',
            'phone' => '+15140000001',
            'password' => 'admin@1234',
        ],
        [
            'role' => 'client',
            'label' => 'Client Demo',
            'name' => 'Client',
            'email' => 'client@dynamic.com',
            'phone' => '+15140000002',
            'password' => 'client@1234',
        ],
        [
            'role' => 'photographer',
            'label' => 'Photographer Demo',
            'name' => 'Dynamic Photographer',
            'email' => 'photographer@dynamic.com',
            'phone' => '+15140000003',
            'password' => 'photographer@1234',
        ],
        [
            'role' => 'editor',
            'label' => 'Editor Demo',
            'name' => 'Dynamic Editor',
            'email' => 'editor@dynamic.com',
            'phone' => '+15140000004',
            'password' => 'editor@1234',
        ],
    ],

    'protected_emails' => [
        'admin@dynamic.com',
        'client@dynamic.com',
        'photographer@dynamic.com',
        'editor@dynamic.com',
    ],

    'login_cards' => [
        [
            'label' => 'Admin',
            'role' => 'admin',
            'email' => 'admin@dynamic.com',
            'password' => 'admin@1234',
        ],
        [
            'label' => 'Client',
            'role' => 'client',
            'email' => 'client@dynamic.com',
            'password' => 'client@1234',
        ],
        [
            'label' => 'Photographer',
            'role' => 'photographer',
            'email' => 'photographer@dynamic.com',
            'password' => 'photographer@1234',
        ],
        [
            'label' => 'Editor',
            'role' => 'editor',
            'email' => 'editor@dynamic.com',
            'password' => 'editor@1234',
        ],
    ],
];

