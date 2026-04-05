<?php

namespace CrudGenerator\Generators;

use CrudGenerator\Helpers\FileHelper;
use CrudGenerator\Helpers\StubHelper;
use Illuminate\Support\Str;

class ViewGenerator
{
    /** Views to generate for each CRUD resource. */
    protected array $views = ['index', 'create', 'edit', 'show'];

    public function __construct(
        protected FileHelper $fileHelper,
        protected StubHelper $stubHelper
    ) {}

    /**
     * Generate all four Blade views for the given resource.
     *
     * @param  string  $name    PascalCase resource name
     * @param  array   $fields  Associative: field => type
     * @return array   Map of view name => generated file path
     */
    public function generate(string $name, array $fields = []): array
    {
        $modelName      = Str::studly($name);
        $routePrefix    = Str::kebab(Str::plural($name));
        $modelVariable  = Str::camel($name);
        $modelVariables = Str::camel(Str::plural($name));
        $titleSingular  = Str::headline($name);
        $titlePlural    = Str::headline(Str::plural($name));
        $viewDirectory  = resource_path("views/{$routePrefix}");
        $generated      = [];

        // Auto-create layouts/app.blade.php if it does not exist
        $this->ensureLayoutExists();

        foreach ($this->views as $view) {
            $tableHeaders  = $this->buildTableHeaders($fields);
            $tableRows     = $this->buildTableRows($fields, $modelVariable);
            $formFields    = $this->buildFormFields($fields, $view, $modelVariable);

            $content = $this->stubHelper->render("crud/views/{$view}.stub", [
                'modelName'      => $modelName,
                'modelVariable'  => $modelVariable,
                'modelVariables' => $modelVariables,
                'routePrefix'    => $routePrefix,
                'titleSingular'  => $titleSingular,
                'titlePlural'    => $titlePlural,
                'tableHeaders'   => $tableHeaders,
                'tableRows'      => $tableRows,
                'formFields'     => $formFields,
            ]);

            $path = "{$viewDirectory}/{$view}.blade.php";

            if (! $this->fileHelper->put($path, $content)) {
                throw new \RuntimeException("View [{$view}] already exists at [{$path}].");
            }

            $generated[$view] = $path;
        }

        return $generated;
    }

    // -------------------------------------------------------------------------

    /**
     * Create resources/views/layouts/app.blade.php if it does not exist.
     */
    protected function ensureLayoutExists(): void
    {
        $layoutPath = resource_path('views/layouts/app.blade.php');

        if ($this->fileHelper->exists($layoutPath)) {
            return;
        }

        $lines   = [];
        $lines[] = '<!DOCTYPE html>';
        $lines[] = '<html lang="{{ str_replace(\'_\', \'-\', app()->getLocale()) }}">';
        $lines[] = '<head>';
        $lines[] = '    <meta charset="utf-8">';
        $lines[] = '    <meta name="viewport" content="width=device-width, initial-scale=1">';
        $lines[] = '    <meta name="csrf-token" content="{{ csrf_token() }}">';
        $lines[] = '    <title>@yield(\'title\', config(\'app.name\'))</title>';
        $lines[] = '    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">';
        $lines[] = '    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">';
        $lines[] = '    @stack(\'styles\')';
        $lines[] = '</head>';
        $lines[] = '<body class="bg-light">';
        $lines[] = '';
        $lines[] = '<nav class="navbar navbar-expand-lg bg-primary navbar-dark px-4 mb-4">';
        $lines[] = '    <a class="navbar-brand fw-bold" href="{{ url(\'/\') }}">{{ config(\'app.name\') }}</a>';
        $lines[] = '    <div class="ms-auto">';
        $lines[] = '        @auth';
        $lines[] = '        <form method="POST" action="{{ route(\'logout\') }}" class="d-inline">';
        $lines[] = '            @csrf';
        $lines[] = '            <button type="submit" class="btn btn-sm btn-outline-light">';
        $lines[] = '                <i class="fas fa-sign-out-alt me-1"></i> Logout';
        $lines[] = '            </button>';
        $lines[] = '        </form>';
        $lines[] = '        @endauth';
        $lines[] = '    </div>';
        $lines[] = '</nav>';
        $lines[] = '';
        $lines[] = '<main class="container py-3">';
        $lines[] = '    @yield(\'content\')';
        $lines[] = '</main>';
        $lines[] = '';
        $lines[] = '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>';
        $lines[] = '@stack(\'scripts\')';
        $lines[] = '</body>';
        $lines[] = '</html>';

        $this->fileHelper->put($layoutPath, implode("\n", $lines) . "\n");
    }

    protected function buildTableHeaders(array $fields): string
    {
        $headers = array_map(
            fn($f) => '                        <th>' . Str::headline($f) . '</th>',
            array_keys($fields)
        );

        return implode("\n", $headers);
    }

    protected function buildTableRows(array $fields, string $variable): string
    {
        $cells = array_map(
            fn($f) => "                row += '<td>' + (item.{$f} !== null && item.{$f} !== undefined ? item.{$f} : '') + '</td>';",
            array_keys($fields)
        );

        return implode("\n", $cells);
    }

    /**
     * Build Blade form input blocks for create/edit views.
     * For show, generate read-only display blocks.
     */
    protected function buildFormFields(array $fields, string $view, string $modelVariable = 'record'): string
    {
        if ($view === 'show') {
            return $this->buildShowFields($fields, $modelVariable);
        }

        $blocks = [];

        foreach ($fields as $field => $typeString) {
            $rawType  = strtolower(explode(':', $typeString)[0]);
            $label    = Str::headline($field);
            $blocks[] = $this->inputBlock($field, $rawType, $label, $modelVariable);
        }

        return implode("\n\n", $blocks);
    }

    protected function buildShowFields(array $fields, string $modelVariable = 'record'): string
    {
        $blocks = [];

        foreach ($fields as $field => $_) {
            $label    = Str::headline($field);
            $lines    = [];
            $lines[]  = '            <div class="mb-3 pb-3 border-bottom">';
            $lines[]  = "                <label class=\"fw-semibold text-muted small text-uppercase\">{$label}</label>";
            $lines[]  = "                <p class=\"mb-0 mt-1\">{{ \${$modelVariable}->{$field} ?? '—' }}</p>";
            $lines[]  = '            </div>';
            $blocks[] = implode("\n", $lines);
        }

        return implode("\n", $blocks);
    }

    protected function inputBlock(string $field, string $type, string $label, string $modelVariable = 'record'): string
    {
        $lines = [];

        if (in_array($type, ['text', 'longtext'])) {
            $lines[] = '            <div class="mb-3">';
            $lines[] = "                <label for=\"{$field}\" class=\"form-label\">{$label}</label>";
            $lines[] = "                <textarea name=\"{$field}\" id=\"{$field}\" class=\"form-control @error('{$field}') is-invalid @enderror\" rows=\"4\">{{ old('{$field}', \${$modelVariable}->{$field} ?? '') }}</textarea>";
            $lines[] = "                @error('{$field}') <div class=\"invalid-feedback\">{{ \$message }}</div> @enderror";
            $lines[] = '            </div>';

        } elseif (in_array($type, ['boolean', 'bool'])) {
            $lines[] = '            <div class="mb-3 form-check">';
            $lines[] = "                <input type=\"checkbox\" name=\"{$field}\" id=\"{$field}\" value=\"1\" class=\"form-check-input\" {{ old('{$field}', \${$modelVariable}->{$field} ?? false) ? 'checked' : '' }}>";
            $lines[] = "                <label class=\"form-check-label\" for=\"{$field}\">{$label}</label>";
            $lines[] = "                @error('{$field}') <div class=\"invalid-feedback\">{{ \$message }}</div> @enderror";
            $lines[] = '            </div>';

        } elseif (in_array($type, ['date', 'datetime', 'timestamp'])) {
            $lines[] = '            <div class="mb-3">';
            $lines[] = "                <label for=\"{$field}\" class=\"form-label\">{$label}</label>";
            $lines[] = "                <input type=\"{$type}\" name=\"{$field}\" id=\"{$field}\" value=\"{{ old('{$field}', \${$modelVariable}->{$field} ?? '') }}\" class=\"form-control @error('{$field}') is-invalid @enderror\">";
            $lines[] = "                @error('{$field}') <div class=\"invalid-feedback\">{{ \$message }}</div> @enderror";
            $lines[] = '            </div>';

        } elseif (in_array($type, ['image', 'file'])) {
            $lines[] = '            <div class="mb-3">';
            $lines[] = "                <label for=\"{$field}\" class=\"form-label\">{$label}</label>";
            $lines[] = "                <input type=\"file\" name=\"{$field}\" id=\"{$field}\" class=\"form-control @error('{$field}') is-invalid @enderror\">";
            $lines[] = "                @error('{$field}') <div class=\"invalid-feedback\">{{ \$message }}</div> @enderror";
            $lines[] = '            </div>';

        } elseif ($type === 'email') {
            $lines[] = '            <div class="mb-3">';
            $lines[] = "                <label for=\"{$field}\" class=\"form-label\">{$label}</label>";
            $lines[] = "                <input type=\"email\" name=\"{$field}\" id=\"{$field}\" value=\"{{ old('{$field}', \${$modelVariable}->{$field} ?? '') }}\" class=\"form-control @error('{$field}') is-invalid @enderror\">";
            $lines[] = "                @error('{$field}') <div class=\"invalid-feedback\">{{ \$message }}</div> @enderror";
            $lines[] = '            </div>';

        } else {
            $lines[] = '            <div class="mb-3">';
            $lines[] = "                <label for=\"{$field}\" class=\"form-label\">{$label}</label>";
            $lines[] = "                <input type=\"text\" name=\"{$field}\" id=\"{$field}\" value=\"{{ old('{$field}', \${$modelVariable}->{$field} ?? '') }}\" class=\"form-control @error('{$field}') is-invalid @enderror\">";
            $lines[] = "                @error('{$field}') <div class=\"invalid-feedback\">{{ \$message }}</div> @enderror";
            $lines[] = '            </div>';
        }

        return implode("\n", $lines);
    }
}
