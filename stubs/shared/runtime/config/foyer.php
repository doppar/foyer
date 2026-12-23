<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Home
    |--------------------------------------------------------------------------
    |
    | Where people arrive after they log in or register, unless they were on
    | their way to another page.
    |
    */

    'home' => '/dashboard',

    /*
    |--------------------------------------------------------------------------
    | Registration
    |--------------------------------------------------------------------------
    |
    | Turn this off when visitors must not create their own account. The
    | register page then answers with 404 and its links disappear.
    |
    */

    'registration' => env('FOYER_REGISTRATION', true),

    /*
    |--------------------------------------------------------------------------
    | Email Verification
    |--------------------------------------------------------------------------
    |
    | Ask people to confirm their email address before they can use pages
    | behind the "verified" middleware.
    |
    */

    'verify_email' => env('FOYER_VERIFY_EMAIL', false),

    /*
    |--------------------------------------------------------------------------
    | Logo
    |--------------------------------------------------------------------------
    |
    | The image above the login forms and in the sidebar. A collapsed sidebar
    | shows the left end of it, where the symbol of most logos is.
    |
    */

    'logo' => '/logo.png',

    /*
    |--------------------------------------------------------------------------
    | Appearance
    |--------------------------------------------------------------------------
    |
    | Supported: "light", "dark", "system"
    |
    */

    'appearance' => 'light',

    /*
    |--------------------------------------------------------------------------
    | Navigation
    |--------------------------------------------------------------------------
    |
    | The links in the sidebar, which quick search finds too. Icons are the
    | names in the icon file of your frontend.
    |
    */

    'navigation' => [
        [
            'label' => null,
            'items' => [
                ['label' => 'Dashboard', 'href' => '/dashboard', 'icon' => 'house'],
            ],
        ],
        [
            'label' => 'Account',
            'items' => [
                ['label' => 'Profile', 'href' => '/profile', 'icon' => 'user'],
                ['label' => 'Security', 'href' => '/security', 'icon' => 'shield-check'],
            ],
        ],
    ],
];
