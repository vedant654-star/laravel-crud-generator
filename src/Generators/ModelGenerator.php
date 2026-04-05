<?php

namespace CrudGenerator\Generators;

use CrudGenerator\Helpers\FileHelper;
use CrudGenerator\Helpers\StubHelper;
use Illuminate\Support\Str;

class ModelGenerator
{
    public function __construct(
        protected FileHelper $fileHelper,
        protected StubHelper $stubHelper
    ) {}

    /**
     * Generate an Eloquent model for the given resource name.
     *
     * @param  string  $name      PascalCase resource name, e.g. 'BlogPost'
     * @param  array   $fields    Associative array of field => type pairs
     * @param  array   $options   Additional options (softDeletes, timestamps, etc.)
     */
    public function generate(string $name, array $fields = [], array $options = []): string
    {
        $modelName  = Str::studly($name);
        $tableName  = Str::snake(Str::pluralStudly($name));
        $fillable   = $this->buildFillable($fields);
        $casts      = $this->buildCasts($fields);
        $softDelete = ! empty($options['softDeletes']);
        $namespace  = config('crud-generator.model_namespace', 'App\\Models');

        $content = $this->stubHelper->render('crud/model.stub', [
            'namespace'       => $namespace,
            'modelName'       => $modelName,
            'tableName'       => $tableName,
            'fillable'        => $fillable,
            'casts'           => $casts,
            'useSoftDeletes'  => $softDelete ? "use Illuminate\\Database\\Eloquent\\SoftDeletes;\n" : '',
            'softDeleteTrait' => $softDelete ? "    use SoftDeletes;\n" : '',
        ]);

        $path = app_path("Models/{$modelName}.php");

        if (! $this->fileHelper->put($path, $content)) {
            throw new \RuntimeException("Model [{$modelName}] already exists at [{$path}].");
        }

        return $path;
    }

    // -------------------------------------------------------------------------

    protected function buildFillable(array $fields): string
    {
        if (empty($fields)) {
            return "[]";
        }

        $items = array_map(fn($f) => "        '{$f}'", array_keys($fields));

        return "[\n" . implode(",\n", $items) . ",\n    ]";
    }

    protected function buildCasts(array $fields): string
    {
        $castMap = [
            'boolean'  => 'boolean',
            'bool'     => 'boolean',
            'integer'  => 'integer',
            'int'      => 'integer',
            'float'    => 'float',
            'double'   => 'float',
            'json'     => 'array',
            'array'    => 'array',
            'date'     => 'date',
            'datetime' => 'datetime',
            'decimal'  => 'decimal:2',
        ];

        $casts = [];
        foreach ($fields as $field => $type) {
            $baseType = strtolower(explode(':', $type)[0]);
            if (isset($castMap[$baseType])) {
                $casts[] = "        '{$field}' => '{$castMap[$baseType]}'";
            }
        }

        if (empty($casts)) {
            return "[]";
        }

        return "[\n" . implode(",\n", $casts) . ",\n    ]";
    }
}
