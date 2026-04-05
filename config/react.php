<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    | Displayed inside the React app navbar and browser title.
    */
    'app_name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | API Prefix
    |--------------------------------------------------------------------------
    | Base prefix for all Axios API requests from React.
    */
    'api_prefix' => '/api',

    /*
    |--------------------------------------------------------------------------
    | Features
    |--------------------------------------------------------------------------
    | Toggle which parts of the React scaffold are generated.
    */
    'use_redux'    => true,
    'use_router'   => true,
    'use_tailwind' => true,

    /*
    |--------------------------------------------------------------------------
    | Load API Routes
    |--------------------------------------------------------------------------
    | Set to true to auto-register the package API routes (routes/api.php).
    */
    'load_api_routes' => false,

    /*
    |--------------------------------------------------------------------------
    | Vite Entry Points
    |--------------------------------------------------------------------------
    | Entry files registered with Laravel Vite plugin.
    */
    'vite_entry_points' => [
        'resources/js/app.jsx',
        'resources/css/app.css',
    ],

    /*
    |--------------------------------------------------------------------------
    | Path Aliases
    |--------------------------------------------------------------------------
    | JS import aliases configured in vite.config.js and jsconfig.json.
    */
    'aliases' => [
        '@'           => 'resources/js',
        '@components' => 'resources/js/components',
        '@hooks'      => 'resources/js/hooks',
        '@api'        => 'resources/js/api',
        '@store'      => 'resources/js/store',
        '@pages'      => 'resources/js/pages',
        '@routes'     => 'resources/js/routes',
    ],

    /*
    |--------------------------------------------------------------------------
    | Blade Root View
    |--------------------------------------------------------------------------
    | The Blade view that mounts the React app (#react-root div).
    */
    'root_view' => 'react-root',

];
