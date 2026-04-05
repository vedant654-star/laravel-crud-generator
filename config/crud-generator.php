<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Model Namespace
    |--------------------------------------------------------------------------
    | The namespace used when generating Eloquent models.
    */
    'model_namespace' => 'App\\Models',

    /*
    |--------------------------------------------------------------------------
    | Controller Namespace
    |--------------------------------------------------------------------------
    | The namespace used when generating Controllers.
    */
    'controller_namespace' => 'App\\Http\\Controllers',

    /*
    |--------------------------------------------------------------------------
    | Request Namespace
    |--------------------------------------------------------------------------
    | The namespace used when generating Form Request classes.
    */
    'request_namespace' => 'App\\Http\\Requests',

    /*
    |--------------------------------------------------------------------------
    | Load Routes
    |--------------------------------------------------------------------------
    | Set to true to auto-load the package admin routes.
    */
    'load_routes' => true,

    /*
    |--------------------------------------------------------------------------
    | Load Views
    |--------------------------------------------------------------------------
    | Set to true to auto-load the package views.
    */
    'load_views' => true,

    /*
    |--------------------------------------------------------------------------
    | Sidebar Navigation Links
    |--------------------------------------------------------------------------
    | Add your generated CRUD resource links here to show in the sidebar.
    |
    | Example:
    |   ['label' => 'Posts', 'route' => '/posts', 'icon' => 'fas fa-file-alt'],
    */
    'sidebar_links' => [
        // ['label' => 'Posts',    'route' => '/posts',    'icon' => 'fas fa-file-alt'],
        // ['label' => 'Users',    'route' => '/users',    'icon' => 'fas fa-users'],
        // ['label' => 'Settings', 'route' => '/settings', 'icon' => 'fas fa-cog'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Route Middleware
    |--------------------------------------------------------------------------
    | Default middleware applied to generated resource routes.
    */
    'default_middleware' => ['web', 'auth'],

    /*
    |--------------------------------------------------------------------------
    | Default Route File
    |--------------------------------------------------------------------------
    | The default route file to append generated routes to.
    | Options: 'web', 'admin', 'api'
    */
    'default_route_file' => 'admin',

    /*
    |--------------------------------------------------------------------------
    | Soft Deletes
    |--------------------------------------------------------------------------
    | Set to true to add SoftDeletes to all generated models by default.
    */
    'soft_deletes' => false,

    /*
    |--------------------------------------------------------------------------
    | Timestamps
    |--------------------------------------------------------------------------
    | Set to false to disable timestamps on generated models.
    */
    'timestamps' => true,

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    | Default number of records per page in generated controllers.
    */
    'pagination' => 10,

];
