<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Theme Preset
    |--------------------------------------------------------------------------
    | Available presets: default, dark, light, minimal, corporate
    */
    'preset' => 'default',

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    | Displayed in the navbar and footer of the theme.
    */
    'app_name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Primary Brand Color
    |--------------------------------------------------------------------------
    | Hex color used as the primary color across the theme.
    */
    'primary_color' => '#3490dc',

    /*
    |--------------------------------------------------------------------------
    | Load Views
    |--------------------------------------------------------------------------
    | Set to true to auto-load the package theme views.
    */
    'load_views' => true,

    /*
    |--------------------------------------------------------------------------
    | Sidebar Navigation Links
    |--------------------------------------------------------------------------
    | Populate the sidebar with your resource links.
    |
    | Example:
    |   ['label' => 'Posts', 'route' => '/posts', 'icon' => 'fas fa-file-alt'],
    */
    'sidebar_links' => [
        // ['label' => 'Dashboard', 'route' => '/',       'icon' => 'fas fa-tachometer-alt'],
        // ['label' => 'Posts',     'route' => '/posts',  'icon' => 'fas fa-file-alt'],
        // ['label' => 'Users',     'route' => '/users',  'icon' => 'fas fa-users'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Assets
    |--------------------------------------------------------------------------
    | Paths to published theme CSS and JS assets.
    */
    'assets' => [
        'css' => [
            'vendor/crud-theme/css/variables.css',
            'vendor/crud-theme/css/theme.css',
        ],
        'js' => [
            'vendor/crud-theme/js/theme.js',
        ],
    ],

];
