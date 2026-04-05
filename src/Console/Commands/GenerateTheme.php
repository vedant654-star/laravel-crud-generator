<?php

namespace CrudGenerator\Console\Commands;

use Illuminate\Console\Command;
use CrudGenerator\Generators\ThemeGenerator;

class GenerateTheme extends Command
{
    protected $signature = 'crud:theme
                            {--preset=default : Theme preset to use (default|dark|light|minimal|corporate)}
                            {--primary-color= : Primary brand color as a hex value, e.g. #3490dc}
                            {--app-name= : Application name shown in the navbar}
                            {--force : Overwrite existing theme files}';

    protected $description = 'Generate and publish a customisable frontend theme into your application';

    public function __construct(protected ThemeGenerator $themeGenerator)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $preset       = $this->option('preset');
        $primaryColor = $this->option('primary-color') ?? '#3490dc';
        $appName      = $this->option('app-name')      ?? config('app.name', 'Laravel');
        $force        = $this->option('force');

        // Validate preset
        $validPresets = $this->themeGenerator->availablePresets();
        if (! in_array($preset, $validPresets, true)) {
            $this->components->error("Invalid preset [{$preset}]. Choose from: " . implode(', ', $validPresets));
            return self::FAILURE;
        }

        $this->components->info("Generating [{$preset}] theme for [{$appName}]...");
        $this->newLine();

        try {
            $generated = $this->themeGenerator->generate([
                'preset'       => $preset,
                'primaryColor' => $primaryColor,
                'appName'      => $appName,
                'force'        => $force,
            ]);
        } catch (\Throwable $e) {
            $this->components->error("Theme generation failed: {$e->getMessage()}");
            return self::FAILURE;
        }

        $this->printResults($generated);

        $this->newLine();
        $this->components->success("Theme [{$preset}] generated successfully!");
        $this->printNextSteps();

        return self::SUCCESS;
    }

    // -------------------------------------------------------------------------

    protected function printResults(array $generated): void
    {
        foreach ($generated as $stub => $path) {
            $skipped  = str_starts_with($path, '[skipped]');
            $relative = str_replace(base_path() . '/', '', $path);

            if ($skipped) {
                $this->components->twoColumnDetail(
                    "  <fg=yellow>skipped</> {$stub}",
                    str_replace('[skipped] ', '', $relative)
                );
            } else {
                $this->components->twoColumnDetail(
                    "  <fg=green>created</> {$stub}",
                    $relative
                );
            }
        }
    }

    protected function printNextSteps(): void
    {
        $this->newLine();
        $this->line('  <fg=yellow>To customise your theme further:</>');
        $this->line('  • Edit <fg=cyan>public/vendor/crud-theme/css/variables.css</> for color/font overrides');
        $this->line('  • Edit <fg=cyan>resources/views/layouts/app.blade.php</> for layout changes');
        $this->line('  • Publish stubs to customise templates: <fg=cyan>php artisan vendor:publish --tag=crud-generator-stubs</>');
        $this->newLine();
    }
}
