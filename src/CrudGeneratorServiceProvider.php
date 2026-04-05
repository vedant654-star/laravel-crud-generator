<?php

namespace CrudGenerator;

use Illuminate\Support\ServiceProvider;
use CrudGenerator\Console\Commands\InstallAdminPanel;
use CrudGenerator\Console\Commands\InstallAuth;
use CrudGenerator\Console\Commands\GenerateCrud;
use CrudGenerator\Console\Commands\GenerateTheme;
use CrudGenerator\Console\Commands\GenerateWordpressTheme;
use CrudGenerator\Console\Commands\IntegrateReact;

class CrudGeneratorServiceProvider extends ServiceProvider
{
    /**
     * All Artisan commands provided by the package.
     *
     * @var array
     */
    protected array $commands = [
        InstallAdminPanel::class,
        InstallAuth::class,
        GenerateCrud::class,
        GenerateTheme::class,
        GenerateWordpressTheme::class,
        IntegrateReact::class,
    ];

    /**
     * Bootstrap any package services.
     * Called after all providers have been registered.
     */
    public function boot(): void
    {
        $this->registerPublishables();
        $this->loadRoutesIfEnabled();
        $this->loadViewsIfEnabled();
        $this->loadMigrationsIfEnabled();
    }

    /**
     * Register any package services.
     * Called before boot() — bind things into the container here.
     */
    public function register(): void
    {
        $this->mergeConfigs();
        $this->registerCommands();
        $this->registerCoreBindings();
    }

    // -------------------------------------------------------------------------
    // Boot Helpers
    // -------------------------------------------------------------------------

    /**
     * Register all publishable assets grouped by tag so developers can
     * publish only what they need:
     *
     *   php artisan vendor:publish --tag=crud-generator-config
     *   php artisan vendor:publish --tag=crud-generator-adminlte
     *   php artisan vendor:publish --tag=crud-generator-theme
     *   php artisan vendor:publish --tag=crud-generator-wordpress
     *   php artisan vendor:publish --tag=crud-generator-react
     *   php artisan vendor:publish --tag=crud-generator-stubs
     *   php artisan vendor:publish --tag=crud-generator-migrations
     */
    protected function registerPublishables(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        // ── Config files ──────────────────────────────────────────────────────
        $this->publishes([
            $this->packagePath('config/crud-generator.php') => config_path('crud-generator.php'),
            $this->packagePath('config/theme.php')          => config_path('theme.php'),
            $this->packagePath('config/cms.php')            => config_path('cms.php'),
            $this->packagePath('config/react.php')          => config_path('react.php'),
        ], 'crud-generator-config');

        // ── AdminLTE v4 assets ────────────────────────────────────────────────
        $this->publishes([
            $this->packagePath('resources/adminlte/views') => resource_path('views/vendor/adminlte'),
            $this->packagePath('resources/adminlte/css')   => public_path('vendor/adminlte/css'),
            $this->packagePath('resources/adminlte/js')    => public_path('vendor/adminlte/js'),
        ], 'crud-generator-adminlte');

        // ── Custom theme assets ───────────────────────────────────────────────
        $this->publishes([
            $this->packagePath('resources/theme/views') => resource_path('views/vendor/crud-theme'),
            $this->packagePath('resources/theme/css')   => public_path('vendor/crud-theme/css'),
            $this->packagePath('resources/theme/js')    => public_path('vendor/crud-theme/js'),
        ], 'crud-generator-theme');

        // ── WordPress CMS-style theme ─────────────────────────────────────────
        $this->publishes([
            $this->packagePath('resources/wordpress-theme/views') => resource_path('views/vendor/cms'),
            $this->packagePath('resources/wordpress-theme/css')   => public_path('vendor/cms/css'),
            $this->packagePath('resources/wordpress-theme/js')    => public_path('vendor/cms/js'),
        ], 'crud-generator-wordpress');

        // ── React scaffolding ─────────────────────────────────────────────────
        $this->publishes([
            $this->packagePath('resources/react/components') => resource_path('js/components'),
            $this->packagePath('resources/react/hooks')      => resource_path('js/hooks'),
            $this->packagePath('resources/react/store')      => resource_path('js/store'),
        ], 'crud-generator-react');

        // ── All stubs (so developers can customise generation templates) ───────
        $this->publishes([
            $this->packagePath('stubs') => base_path('stubs/crud-generator'),
        ], 'crud-generator-stubs');

        // ── WordPress CMS migrations ──────────────────────────────────────────
        $this->publishes([
            $this->packagePath('database/migrations') => database_path('migrations'),
        ], 'crud-generator-migrations');
    }

    /**
     * Load package routes only when the feature is enabled in config.
     */
    protected function loadRoutesIfEnabled(): void
    {
        if (config('crud-generator.load_routes', true)) {
            $this->loadRoutesFrom($this->packagePath('routes/admin.php'));
        }

        if (config('cms.load_routes', false)) {
            $this->loadRoutesFrom($this->packagePath('routes/cms.php'));
        }

        if (config('react.load_api_routes', false)) {
            $this->loadRoutesFrom($this->packagePath('routes/api.php'));
        }
    }

    /**
     * Load package views only when the feature is enabled in config.
     */
    protected function loadViewsIfEnabled(): void
    {
        if (config('crud-generator.load_views', true)) {
            $this->loadViewsFrom($this->packagePath('resources/adminlte/views'), 'adminlte');
            $this->loadViewsFrom($this->packagePath('resources/theme/views'),    'crud-theme');
        }

        if (config('cms.load_views', false)) {
            $this->loadViewsFrom($this->packagePath('resources/wordpress-theme/views'), 'cms');
        }
    }

    /**
     * Auto-load WordPress CMS migrations when enabled.
     */
    protected function loadMigrationsIfEnabled(): void
    {
        if (config('cms.auto_migrate', false) === true) {
            $this->loadMigrationsFrom($this->packagePath('database/migrations'));
        }
    }

    // -------------------------------------------------------------------------
    // Register Helpers
    // -------------------------------------------------------------------------

    /**
     * Deep-merge all package config files so the host app can override
     * individual keys without replacing the whole file.
     */
    protected function mergeConfigs(): void
    {
        $this->mergeConfigFrom($this->packagePath('config/crud-generator.php'), 'crud-generator');
        $this->mergeConfigFrom($this->packagePath('config/theme.php'),          'theme');
        $this->mergeConfigFrom($this->packagePath('config/cms.php'),            'cms');
        $this->mergeConfigFrom($this->packagePath('config/react.php'),          'react');
    }

    /**
     * Register all Artisan commands with the application.
     */
    protected function registerCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands($this->commands);
        }
    }

    /**
     * Bind core generator classes into the service container so they can be
     * resolved via dependency injection or app()->make().
     */
    protected function registerCoreBindings(): void
    {
        // Generators
        $this->app->singleton(\CrudGenerator\Generators\ModelGenerator::class);
        $this->app->singleton(\CrudGenerator\Generators\ControllerGenerator::class);
        $this->app->singleton(\CrudGenerator\Generators\MigrationGenerator::class);
        $this->app->singleton(\CrudGenerator\Generators\RequestGenerator::class);
        $this->app->singleton(\CrudGenerator\Generators\ViewGenerator::class);
        $this->app->singleton(\CrudGenerator\Generators\RouteGenerator::class);
        $this->app->singleton(\CrudGenerator\Generators\ThemeGenerator::class);
        $this->app->singleton(\CrudGenerator\Generators\WordpressThemeGenerator::class);
        $this->app->singleton(\CrudGenerator\Generators\ReactIntegrationGenerator::class);

        // Helpers
        $this->app->singleton(\CrudGenerator\Helpers\FileHelper::class);
        $this->app->singleton(\CrudGenerator\Helpers\StubHelper::class);
    }

    // -------------------------------------------------------------------------
    // Utility
    // -------------------------------------------------------------------------

    /**
     * Resolve an absolute path relative to the package root.
     */
    protected function packagePath(string $relativePath): string
    {
        return dirname(__DIR__) . DIRECTORY_SEPARATOR . $relativePath;
    }

    /**
     * Return the list of provided services — useful for deferred loading
     * if the package is ever converted to a deferred provider.
     */
    public function provides(): array
    {
        return $this->commands;
    }
}
