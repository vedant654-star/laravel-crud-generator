<?php

namespace CrudGenerator\Console\Commands;

use Illuminate\Console\Command;
use CrudGenerator\Generators\ModelGenerator;
use CrudGenerator\Generators\ControllerGenerator;
use CrudGenerator\Generators\MigrationGenerator;
use CrudGenerator\Generators\RequestGenerator;
use CrudGenerator\Generators\ViewGenerator;
use CrudGenerator\Generators\RouteGenerator;

class GenerateCrud extends Command
{
    protected $signature = 'crud:generate
                            {name : The PascalCase resource name, e.g. BlogPost}
                            {--fields= : Comma-separated field definitions, e.g. "title:string,body:text,published:boolean"}
                            {--route-file=auto : Route file to append to: web|admin|api|auto}
                            {--middleware=web,auth : Comma-separated middleware for generated route}
                            {--no-migration : Skip generating a migration file}
                            {--no-request : Skip generating Form Request classes}
                            {--no-views : Skip generating Blade views}
                            {--no-route : Skip appending to routes file}
                            {--soft-deletes : Add SoftDeletes to the model}
                            {--force : Overwrite files that already exist}';

    protected $description = 'Generate a full CRUD scaffold: Model, Controller, Migration, Requests, Views and Route';

    public function __construct(
        protected ModelGenerator      $modelGen,
        protected ControllerGenerator $controllerGen,
        protected MigrationGenerator  $migrationGen,
        protected RequestGenerator    $requestGen,
        protected ViewGenerator       $viewGen,
        protected RouteGenerator      $routeGen
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $name   = $this->resolveResourceName();
        $fields = $this->parseFields();

        $this->components->info("Generating CRUD for [{$name}]...");
        $this->newLine();

        $generated = [];
        $errors    = [];

        // 1. Model
        $this->attempt('Model', $errors, function () use ($name, $fields, &$generated) {
            $generated['model'] = $this->modelGen->generate($name, $fields, [
                'softDeletes' => $this->option('soft-deletes'),
            ]);
        });

        // 2. Controller
        $this->attempt('Controller', $errors, function () use ($name, $fields, &$generated) {
            $generated['controller'] = $this->controllerGen->generate($name, $fields, ['ajax' => true]);
        });

        // 3. Migration
        if (! $this->option('no-migration')) {
            $this->attempt('Migration', $errors, function () use ($name, $fields, &$generated) {
                $generated['migration'] = $this->migrationGen->generate($name, $fields);
            });
        }

        // 4. Form Requests
        if (! $this->option('no-request')) {
            $this->attempt('Requests', $errors, function () use ($name, $fields, &$generated) {
                [$store, $update]         = $this->requestGen->generate($name, $fields);
                $generated['store_req']   = $store;
                $generated['update_req']  = $update;
            });
        }

        // 5. Views
        if (! $this->option('no-views')) {
            $this->attempt('Views', $errors, function () use ($name, $fields, &$generated) {
                $views = $this->viewGen->generate($name, $fields);
                foreach ($views as $view => $path) {
                    $generated["view_{$view}"] = $path;
                }
            });
        }

        // 6. Route
        if (! $this->option('no-route')) {
            $this->attempt('Route', $errors, function () use ($name, &$generated) {
                $generated['route'] = $this->routeGen->generate($name, [
                    'file'       => $this->option('route-file'),
                    'middleware' => explode(',', $this->option('middleware')),
                ]);
            });
        }

        $this->newLine();
        $this->printSummary($generated, $errors);

        return empty($errors) ? self::SUCCESS : self::FAILURE;
    }

    // -------------------------------------------------------------------------

    /**
     * Validate and normalise the resource name argument.
     */
    protected function resolveResourceName(): string
    {
        $name = $this->argument('name');

        if (! preg_match('/^[A-Za-z][A-Za-z0-9]*$/', $name)) {
            $this->components->error("Invalid resource name [{$name}]. Use PascalCase letters and numbers only.");
            exit(self::FAILURE);
        }

        return ucfirst($name);
    }

    /**
     * Parse the --fields option into an associative array: field => type.
     *
     * Accepts: "title:string,body:text,published:boolean:nullable"
     */
    protected function parseFields(): array
    {
        $raw = $this->option('fields');

        if (empty($raw)) {
            $this->components->warn('No --fields provided. Generating with empty fields.');
            return [];
        }

        $fields = [];

        foreach (explode(',', $raw) as $definition) {
            $parts = explode(':', trim($definition), 2);
            $field = $parts[0] ?? null;
            $type  = $parts[1] ?? 'string';

            if ($field) {
                $fields[$field] = $type;
            }
        }

        return $fields;
    }

    /**
     * Run a generation step, catching exceptions and recording them.
     */
    protected function attempt(string $label, array &$errors, callable $callback): void
    {
        $this->components->task($label, function () use ($label, &$errors, $callback) {
            try {
                $callback();
            } catch (\Throwable $e) {
                $errors[$label] = $e->getMessage();
                return false; // signals task failure in the console component
            }
        });
    }

    /**
     * Print a final summary table of generated files and any errors.
     */
    protected function printSummary(array $generated, array $errors): void
    {
        if (! empty($generated)) {
            $this->components->twoColumnDetail('<fg=green>Generated Files</>', '');

            foreach ($generated as $key => $path) {
                $this->components->twoColumnDetail(
                    "  <fg=cyan>{$key}</>",
                    str_replace(base_path() . '/', '', $path)
                );
            }
        }

        if (! empty($errors)) {
            $this->newLine();
            $this->components->error('Some steps failed:');
            foreach ($errors as $step => $message) {
                $this->line("  <fg=red>✗ {$step}:</> {$message}");
            }
        } else {
            $this->newLine();
            $this->components->success('CRUD generated successfully!');
            $this->line("  Don't forget to run: <fg=cyan>php artisan migrate</>");
        }
    }
}
