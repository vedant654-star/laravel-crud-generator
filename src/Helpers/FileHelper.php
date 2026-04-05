<?php

namespace CrudGenerator\Helpers;

use Illuminate\Filesystem\Filesystem;

class FileHelper
{
    public function __construct(protected Filesystem $files) {}

    /**
     * Ensure a directory exists; create it recursively if not.
     */
    public function ensureDirectory(string $path): void
    {
        if (! $this->files->isDirectory($path)) {
            $this->files->makeDirectory($path, 0755, true, true);
        }
    }

    /**
     * Write content to a file, creating parent dirs automatically.
     * Returns false if the file already exists and $overwrite is false.
     */
    public function put(string $path, string $content, bool $overwrite = false): bool
    {
        if (! $overwrite && $this->files->exists($path)) {
            return false;
        }

        $this->ensureDirectory(dirname($path));
        $this->files->put($path, $content);

        return true;
    }

    /**
     * Check whether a file already exists.
     */
    public function exists(string $path): bool
    {
        return $this->files->exists($path);
    }

    /**
     * Read a file's contents.
     */
    public function get(string $path): string
    {
        return $this->files->get($path);
    }

    /**
     * Append content to an existing file.
     */
    public function append(string $path, string $content): void
    {
        $this->files->append($path, $content);
    }

    /**
     * Delete a file if it exists.
     */
    public function delete(string $path): bool
    {
        return $this->files->exists($path) ? $this->files->delete($path) : false;
    }

    /**
     * Copy a file to a new destination, creating dirs as needed.
     */
    public function copy(string $from, string $to): void
    {
        $this->ensureDirectory(dirname($to));
        $this->files->copy($from, $to);
    }

    /**
     * Recursively copy an entire directory.
     */
    public function copyDirectory(string $from, string $to): void
    {
        $this->files->copyDirectory($from, $to);
    }

    /**
     * Return all files within a directory (non-recursive).
     */
    public function filesIn(string $directory): array
    {
        return $this->files->files($directory);
    }
}
