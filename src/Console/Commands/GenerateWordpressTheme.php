<?php

namespace CrudGenerator\Console\Commands;

use Illuminate\Console\Command;
use CrudGenerator\Generators\WordpressThemeGenerator;

class GenerateWordpressTheme extends Command
{
    protected $signature = 'crud:wordpress-theme
                            {--site-name= : Name of the site displayed in the theme}
                            {--site-description= : Short site tagline or description}
                            {--primary-color= : Primary brand color as hex, e.g. #1a56db}
                            {--accent-color= : Accent color as hex, e.g. #ff5a1f}
                            {--posts-per-page=10 : Number of posts per archive page}
                            {--no-comments : Disable comments support}
                            {--no-tags : Disable tags support}
                            {--no-search : Disable search support}
                            {--with-migrations : Also generate and publish CMS migration files}
                            {--force : Overwrite existing files}';

    protected $description = 'Generate a WordPress CMS-style theme with Posts, Pages, Categories, Menus and Widgets';

    public function __construct(protected WordpressThemeGenerator $generator)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $siteName        = $this->option('site-name')        ?? config('app.name', 'My Site');
        $siteDescription = $this->option('site-description') ?? 'A Laravel CMS';
        $primaryColor    = $this->option('primary-color')    ?? '#1a56db';
        $accentColor     = $this->option('accent-color')     ?? '#ff5a1f';
        $postsPerPage    = (int) $this->option('posts-per-page');
        $force           = $this->option('force');

        $this->components->info("Generating WordPress CMS-style theme for [{$siteName}]...");
        $this->newLine();

        // ── Main theme files ──────────────────────────────────────────────────
        $this->components->task('Scaffolding theme files', function () use (
            $siteName, $siteDescription, $primaryColor, $accentColor,
            $postsPerPage, $force, &$generated
        ) {
            $generated = $this->generator->generate([
                'siteName'        => $siteName,
                'siteDescription' => $siteDescription,
                'primaryColor'    => $primaryColor,
                'accentColor'     => $accentColor,
                'postsPerPage'    => $postsPerPage,
                'enableComments'  => ! $this->option('no-comments'),
                'enableTags'      => ! $this->option('no-tags'),
                'enableSearch'    => ! $this->option('no-search'),
                'force'           => $force,
            ]);
        });

        // ── Optional migrations ───────────────────────────────────────────────
        $migrations = [];
        if ($this->option('with-migrations')) {
            $this->components->task('Generating CMS migrations', function () use ($force, &$migrations) {
                $migrations = $this->generator->generateMigrations($force);
            });
        }

        $this->newLine();
        $this->printResults($generated ?? [], $migrations);

        $this->newLine();
        $this->components->success('WordPress CMS theme generated successfully!');
        $this->printNextSteps($this->option('with-migrations'));

        return self::SUCCESS;
    }

    // -------------------------------------------------------------------------

    protected function printResults(array $themeFiles, array $migrations): void
    {
        $allFiles = array_merge($themeFiles, $migrations);
        $counts   = ['created' => 0, 'skipped' => 0];

        foreach ($allFiles as $stub => $path) {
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

    protected function printNextSteps(bool $withMigrations): void
    {
        $this->newLine();
        $this->line('  <fg=yellow>Next steps:</>');

        if (! $withMigrations) {
            $this->line('  1. Run with migrations:');
            $this->line('     <fg=cyan>php artisan crud:wordpress-theme --with-migrations</>');
            $this->line('  2. Or publish migrations manually:');
            $this->line('     <fg=cyan>php artisan vendor:publish --tag=crud-generator-migrations</>');
            $this->line('     <fg=cyan>php artisan migrate</>');
        } else {
            $this->line('  1. Run your migrations:');
            $this->line('     <fg=cyan>php artisan migrate</>');
        }

        $this->newLine();
        $this->line('  3. Publish CMS assets:');
        $this->line('     <fg=cyan>php artisan vendor:publish --tag=crud-generator-wordpress</>');
        $this->newLine();
        $this->line('  4. Enable CMS routes in <fg=cyan>config/cms.php</>: set <fg=cyan>load_routes => true</>');
        $this->newLine();
    }
}
