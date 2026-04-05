<?php

namespace CrudGenerator\Console\Commands;

use Illuminate\Console\Command;
use CrudGenerator\Generators\ReactIntegrationGenerator;
use Illuminate\Support\Str;

class IntegrateReact extends Command
{
    protected $signature = 'crud:react
                            {--resource= : Also generate React CRUD pages for this resource, e.g. BlogPost}
                            {--fields= : Fields for the resource (used with --resource), e.g. "title:string,body:text"}
                            {--api-prefix=/api : Base API prefix for Axios requests}
                            {--no-redux : Skip Redux store boilerplate}
                            {--no-router : Skip React Router boilerplate}
                            {--no-tailwind : Skip Tailwind CSS config generation}
                            {--force : Overwrite existing files}';

    protected $description = 'Scaffold React integration (Vite, components, Axios, hooks, optional Redux & Router) into your Laravel app';

    public function __construct(protected ReactIntegrationGenerator $generator)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $resource   = $this->option('resource');
        $apiPrefix  = $this->option('api-prefix');
        $force      = $this->option('force');

        $this->components->info('Scaffolding React integration...');
        $this->newLine();

        // ── Base scaffold ─────────────────────────────────────────────────────
        $generated = [];

        $this->components->task('Generating React scaffold', function () use (
            $apiPrefix, $force, &$generated
        ) {
            $generated = $this->generator->generate([
                'appName'    => config('app.name', 'Laravel'),
                'apiPrefix'  => $apiPrefix,
                'useRedux'   => ! $this->option('no-redux'),
                'useRouter'  => ! $this->option('no-router'),
                'useTailwind'=> ! $this->option('no-tailwind'),
                'force'      => $force,
            ]);
        });

        // ── Optional per-resource React pages ─────────────────────────────────
        $resourceGenerated = [];
        if ($resource) {
            $modelName = Str::studly($resource);
            $fields    = $this->parseFields();

            $this->components->task("Generating React pages for [{$modelName}]", function () use (
                $modelName, $fields, $force, &$resourceGenerated
            ) {
                $resourceGenerated = $this->generator->generateForResource($modelName, $fields, $force);
            });
        }

        $this->newLine();
        $this->printResults(array_merge($generated, $resourceGenerated));

        $this->newLine();
        $this->components->success('React integration scaffolded successfully!');
        $this->printNextSteps();

        return self::SUCCESS;
    }

    // -------------------------------------------------------------------------

    protected function parseFields(): array
    {
        $raw = $this->option('fields') ?? '';

        if (empty($raw)) {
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

    protected function printResults(array $generated): void
    {
        $counts = ['created' => 0, 'skipped' => 0];

        foreach ($generated as $stub => $path) {
            $skipped  = str_starts_with($path, '[skipped]');
            $relative = str_replace(base_path() . '/', '', ltrim(str_replace('[skipped] ', '', $path)));

            if ($skipped) {
                $this->components->twoColumnDetail("  <fg=yellow>skipped</> {$stub}", $relative);
                $counts['skipped']++;
            } else {
                $this->components->twoColumnDetail("  <fg=green>created</> {$stub}", $relative);
                $counts['created']++;
            }
        }

        $this->newLine();
        $this->line("  <fg=green>{$counts['created']}</> files created, <fg=yellow>{$counts['skipped']}</> skipped.");
    }

    protected function printNextSteps(): void
    {
        $this->newLine();
        $this->line('  <fg=yellow>Next steps:</>');
        $this->line('  1. Install Node dependencies:');
        $this->line('     <fg=cyan>npm install</>');
        $this->newLine();
        $this->line('  2. Start Vite dev server:');
        $this->line('     <fg=cyan>npm run dev</>');
        $this->newLine();
        $this->line('  3. Include the React root view in your Blade template:');
        $this->line('     <fg=cyan>@include(\'react-root\')</>');
        $this->newLine();
        $this->line('  4. Generate React pages for a resource:');
        $this->line('     <fg=cyan>php artisan crud:react --resource=BlogPost --fields="title:string,body:text"</>');
        $this->newLine();
    }
}
