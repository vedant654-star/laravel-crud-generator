<?php

namespace CrudGenerator\Generators;

use CrudGenerator\Helpers\FileHelper;
use CrudGenerator\Helpers\StubHelper;
use Illuminate\Support\Str;

class ThemeGenerator
{
    /** All theme stub files to process. */
    protected array $themeFiles = [
        'layouts/app.blade.stub'              => 'resources/views/layouts/app.blade.php',
        'layouts/guest.blade.stub'            => 'resources/views/layouts/guest.blade.php',
        'layouts/partials/navbar.blade.stub'  => 'resources/views/layouts/partials/navbar.blade.php',
        'layouts/partials/sidebar.blade.stub' => 'resources/views/layouts/partials/sidebar.blade.php',
        'layouts/partials/footer.blade.stub'  => 'resources/views/layouts/partials/footer.blade.php',
        'css/theme.css.stub'                  => 'public/vendor/crud-theme/css/theme.css',
        'css/variables.css.stub'              => 'public/vendor/crud-theme/css/variables.css',
        'js/theme.js.stub'                    => 'public/vendor/crud-theme/js/theme.js',
        'config/theme.stub'                   => 'config/theme.php',
    ];

    /** Supported built-in theme presets. */
    protected array $presets = ['default', 'dark', 'light', 'minimal', 'corporate'];

    public function __construct(
        protected FileHelper $fileHelper,
        protected StubHelper $stubHelper
    ) {}

    /**
     * Scaffold the custom theme into the host application.
     *
     * @param  array  $options {
     *     preset: string,        // 'default'|'dark'|'light'|'minimal'|'corporate'
     *     primaryColor: string,  // hex, e.g. '#3490dc'
     *     appName: string,       // displayed in navbar
     *     force: bool,           // overwrite existing files
     * }
     * @return array  Map of stub key => generated absolute path
     */
    public function generate(array $options = []): array
    {
        $preset       = $options['preset']       ?? 'default';
        $primaryColor = $options['primaryColor'] ?? '#3490dc';
        $appName      = $options['appName']      ?? config('app.name', 'Laravel');
        $force        = $options['force']        ?? false;

        if (! in_array($preset, $this->presets, true)) {
            throw new \InvalidArgumentException(
                "Unknown theme preset [{$preset}]. Available: " . implode(', ', $this->presets)
            );
        }

        $replacements = [
            'appName'      => $appName,
            'primaryColor' => $primaryColor,
            'preset'       => $preset,
            'year'         => date('Y'),
        ];

        $generated = [];

        foreach ($this->themeFiles as $stubKey => $destination) {
            $stubPath    = "theme/{$stubKey}";
            $destPath    = base_path($destination);
            $content     = $this->stubHelper->render($stubPath, $replacements);

            $written = $this->fileHelper->put($destPath, $content, $force);

            if (! $written && ! $force) {
                // Skip silently — file already exists and force is off
                $generated[$stubKey] = "[skipped] {$destPath}";
                continue;
            }

            $generated[$stubKey] = $destPath;
        }

        return $generated;
    }

    /**
     * Return the list of available preset names.
     */
    public function availablePresets(): array
    {
        return $this->presets;
    }
}
