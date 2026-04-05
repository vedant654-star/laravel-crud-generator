<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Site Information
    |--------------------------------------------------------------------------
    */
    'site_name'        => env('APP_NAME', 'My Site'),
    'site_description' => 'A Laravel CMS powered site',

    /*
    |--------------------------------------------------------------------------
    | Theme Colors
    |--------------------------------------------------------------------------
    */
    'primary_color' => '#1a56db',
    'accent_color'  => '#ff5a1f',

    /*
    |--------------------------------------------------------------------------
    | Posts Per Page
    |--------------------------------------------------------------------------
    */
    'posts_per_page' => 10,

    /*
    |--------------------------------------------------------------------------
    | Features
    |--------------------------------------------------------------------------
    */
    'enable_comments' => true,
    'enable_tags'     => true,
    'enable_search'   => true,

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    | Set to false to use full-width content layout.
    */
    'sidebar_enabled' => true,

    /*
    |--------------------------------------------------------------------------
    | Routes & Views
    |--------------------------------------------------------------------------
    | Set load_routes to true to register CMS frontend routes automatically.
    | Set load_views  to true to auto-load CMS blade views.
    | Set auto_migrate to true to run CMS migrations automatically on boot.
    */
    'load_routes'  => false,
    'load_views'   => false,
    'auto_migrate' => false,

    /*
    |--------------------------------------------------------------------------
    | Route Prefix
    |--------------------------------------------------------------------------
    | Prefix for all CMS frontend routes.
    | '' = yoursite.com/my-post
    | 'blog' = yoursite.com/blog/my-post
    */
    'route_prefix' => '',

    /*
    |--------------------------------------------------------------------------
    | Media
    |--------------------------------------------------------------------------
    */
    'media' => [
        'disk'          => 'public',
        'directory'     => 'cms/media',
        'max_size'      => 10240,
        'allowed_types' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache
    |--------------------------------------------------------------------------
    | Duration in seconds for caching menus and widgets.
    */
    'cache' => [
        'enabled'  => true,
        'duration' => 300,
    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Locations
    |--------------------------------------------------------------------------
    */
    'menu_locations' => [
        'primary' => 'Primary Navigation',
        'footer'  => 'Footer Menu',
    ],

    /*
    |--------------------------------------------------------------------------
    | Widget Locations
    |--------------------------------------------------------------------------
    */
    'widget_locations' => [
        'sidebar' => 'Main Sidebar',
        'footer'  => 'Footer Area',
    ],

];
