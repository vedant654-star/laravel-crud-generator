<?php

namespace CrudGenerator\Console\Commands;

use Illuminate\Console\Command;
use CrudGenerator\Helpers\FileHelper;

class InstallAdminPanel extends Command
{
    protected $signature = 'crud:install
                            {--force : Overwrite files that already exist}
                            {--no-migrate : Skip running migrations after install}';

    protected $description = 'Install the AdminLTE v4 admin panel and publish all package assets';

    public function __construct(protected FileHelper $fileHelper)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->components->info('Installing Laravel CRUD Generator Admin Panel...');
        $force = $this->option('force');

        // 1. Publish config files
        $this->publishTag('crud-generator-config', 'config files', $force);

        // 2. Publish AdminLTE assets
        $this->publishTag('crud-generator-adminlte', 'AdminLTE v4 assets', $force);

        // 3. Ensure storage is linked
        $this->ensureStorageLink();

        // 4. Run migrations unless opted out
        if (! $this->option('no-migrate')) {
            $this->runMigrations();
        }

        $this->newLine();
        $this->components->success('Admin panel installed successfully!');
        $this->printNextSteps();

        return self::SUCCESS;
    }

    // -------------------------------------------------------------------------

    protected function publishTag(string $tag, string $label, bool $force): void
    {
        $this->components->task("Publishing {$label}", function () use ($tag, $force) {
            $params = ['--tag' => $tag, '--provider' => 'CrudGenerator\\CrudGeneratorServiceProvider'];
            if ($force) {
                $params['--force'] = true;
            }
            $this->callSilently('vendor:publish', $params);
        });
    }

    protected function ensureStorageLink(): void
    {
        $this->components->task('Ensuring storage link', function () {
            if (! file_exists(public_path('storage'))) {
                $this->callSilently('storage:link');
            }
        });
    }

    protected function runMigrations(): void
    {
        $this->components->task('Running migrations', function () {
            $this->callSilently('migrate');
        });
    }

    protected function printNextSteps(): void
    {
        $this->newLine();
        $this->line('  <fg=yellow>Next steps:</>');
        $this->line('  1. Generate your first CRUD resource:');
        $this->line('     <fg=cyan>php artisan crud:generate Post --fields="title:string,body:text,published:boolean"</>');
        $this->newLine();
        $this->line('  2. Generate a custom theme:');
        $this->line('     <fg=cyan>php artisan crud:theme --preset=dark</>');
        $this->newLine();
        $this->line('  3. Generate a WordPress CMS-style theme:');
        $this->line('     <fg=cyan>php artisan crud:wordpress-theme</>');
        $this->newLine();
        $this->line('  4. Integrate React:');
        $this->line('     <fg=cyan>php artisan crud:react</>');
        $this->newLine();
    }
}
