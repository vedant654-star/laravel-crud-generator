<?php

namespace CrudGenerator\Helpers;

use Illuminate\Filesystem\Filesystem;

class StubHelper
{
    public function __construct(protected Filesystem $files) {}

    /**
     * Load a stub file and replace all {{ placeholder }} tokens.
     *
     * Resolution order:
     *   1. Published stubs at  base_path('stubs/crud-generator/<stub>')
     *   2. Package default at  <package-root>/stubs/<stub>
     *
     * @param  string  $stub         Relative stub path, e.g. 'crud/model.stub'
     * @param  array   $replacements Keyed by placeholder name (without braces)
     */
    public function render(string $stub, array $replacements = []): string
    {
        $content = $this->files->get($this->resolvePath($stub));

        foreach ($replacements as $key => $value) {
            $content = str_replace(
                ['{{ ' . $key . ' }}', '{{' . $key . '}}'],
                $value,
                $content
            );
        }

        return $content;
    }

    /**
     * Resolve the stub path, preferring published (customised) stubs.
     */
    public function resolvePath(string $stub): string
    {
        $published = base_path('stubs/crud-generator/' . $stub);

        if ($this->files->exists($published)) {
            return $published;
        }

        $default = $this->packageStubsPath($stub);

        if (! $this->files->exists($default)) {
            throw new \RuntimeException("Stub not found: [{$stub}]");
        }

        return $default;
    }

    /**
     * Absolute path to the package's own stubs directory.
     */
    protected function packageStubsPath(string $relative = ''): string
    {
        $base = dirname(__DIR__, 2) . '/stubs';

        return $relative ? $base . '/' . ltrim($relative, '/') : $base;
    }
}
