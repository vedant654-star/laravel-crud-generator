<?php

namespace CrudGenerator\Generators;

use CrudGenerator\Helpers\FileHelper;
use Illuminate\Support\Str;

class RouteGenerator
{
    public function __construct(protected FileHelper $fileHelper) {}

    /**
     * Append a resource route to routes/web.php (or routes/admin.php if exists).
     *
     * @param  string  $name     PascalCase resource name, e.g. 'BlogPost'
     * @param  array   $options  { file: 'web'|'admin'|'api', middleware: [], prefix: '' }
     * @return string  Path of the routes file modified
     */
    public function generate(string $name, array $options = []): string
    {
        $controllerClass = Str::studly($name) . 'Controller';
        $routePrefix     = Str::kebab(Str::plural($name));
        $routeFile       = (! isset($options['file']) || $options['file'] === 'auto')
            ? $this->resolveDefaultRouteFile()
            : $options['file'];
        $routePath       = base_path("routes/{$routeFile}.php");

        if (! $this->fileHelper->exists($routePath)) {
            throw new \RuntimeException("Route file [{$routePath}] does not exist.");
        }

        if ($this->routeAlreadyExists($routePath, $routePrefix)) {
            throw new \RuntimeException("Route [{$routePrefix}] is already registered in [{$routePath}].");
        }

        $routeLine = $this->buildRouteLine($controllerClass, $routePrefix, $options);

        $this->fileHelper->append($routePath, "\n" . $routeLine . "\n");

        return $routePath;
    }

    // -------------------------------------------------------------------------

    /**
     * Use routes/admin.php if it exists, otherwise fall back to routes/web.php.
     */
    protected function resolveDefaultRouteFile(): string
    {
        $fromConfig = config('crud-generator.default_route_file', 'admin');

        if ($this->fileHelper->exists(base_path("routes/{$fromConfig}.php"))) {
            return $fromConfig;
        }

        if ($this->fileHelper->exists(base_path('routes/admin.php'))) {
            return 'admin';
        }

        return 'web';
    }

    protected function routeAlreadyExists(string $routePath, string $prefix): bool
    {
        $contents = $this->fileHelper->get($routePath);
        return str_contains($contents, "'{$prefix}'") || str_contains($contents, "\"{$prefix}\"");
    }

    /**
     * Build the Route::resource() line, optionally wrapping in a group.
     */
    protected function buildRouteLine(string $controllerClass, string $prefix, array $options): string
    {
        $namespace   = config('crud-generator.controller_namespace', 'App\\Http\\Controllers');
        $fqController = "{$namespace}\\{$controllerClass}::class";

        $middlewares = $options['middleware'] ?? ['web', 'auth'];
        $middlewareStr = implode("', '", $middlewares);

        $routePrefix = $options['prefix'] ?? '';
        $prefixLine  = $routePrefix ? "    ->prefix('{$routePrefix}')" : '';

        return <<<PHP
        Route::middleware(['{$middlewareStr}'])
            ->group(function () {
                Route::resource('{$prefix}', {$fqController});
            });
        PHP;
    }
}
