<?php

namespace CrudGenerator\Generators;

use CrudGenerator\Helpers\FileHelper;
use CrudGenerator\Helpers\StubHelper;
use Illuminate\Support\Str;

class RequestGenerator
{
    /**
     * Map field types to default Laravel validation rules.
     */
    protected array $ruleMap = [
        'string'    => 'string|max:255',
        'text'      => 'string',
        'longtext'  => 'string',
        'integer'   => 'integer',
        'int'       => 'integer',
        'bigint'    => 'integer',
        'boolean'   => 'boolean',
        'bool'      => 'boolean',
        'float'     => 'numeric',
        'double'    => 'numeric',
        'decimal'   => 'numeric',
        'date'      => 'date',
        'datetime'  => 'date',
        'timestamp' => 'date',
        'email'     => 'email|max:255',
        'url'       => 'url|max:255',
        'image'     => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        'file'      => 'file|max:10240',
        'password'  => 'string|min:8',
        'json'      => 'array',
        'enum'      => 'string',
        'uuid'      => 'uuid',
        'foreignId' => 'required|integer|exists',
    ];

    public function __construct(
        protected FileHelper $fileHelper,
        protected StubHelper $stubHelper
    ) {}

    /**
     * Generate StoreRequest and UpdateRequest form-request classes.
     *
     * @param  string  $name    PascalCase resource name
     * @param  array   $fields  Associative: field => type string
     * @return array   Paths of generated files [storeRequestPath, updateRequestPath]
     */
    public function generate(string $name, array $fields = []): array
    {
        $modelName = Str::studly($name);
        $namespace = config('crud-generator.request_namespace', 'App\\Http\\Requests');
        $subDir    = str_replace('\\', '/', $namespace);
        $basePath  = base_path(lcfirst(str_replace('App/', 'app/', $subDir)));

        $storeRules  = $this->buildRules($fields, isUpdate: false);
        $updateRules = $this->buildRules($fields, isUpdate: true);

        $storePath  = $this->writeRequest(
            "Store{$modelName}Request",
            $namespace,
            $storeRules,
            $basePath
        );

        $updatePath = $this->writeRequest(
            "Update{$modelName}Request",
            $namespace,
            $updateRules,
            $basePath,
            isUpdate: true,
            modelVariable: Str::camel($modelName)
        );

        return [$storePath, $updatePath];
    }

    // -------------------------------------------------------------------------

    protected function writeRequest(
        string $className,
        string $namespace,
        string $rules,
        string $basePath,
        bool   $isUpdate       = false,
        string $modelVariable  = ''
    ): string {
        $stub = $isUpdate ? 'crud/request-update.stub' : 'crud/request.stub';

        $content = $this->stubHelper->render($stub, [
            'namespace'     => $namespace,
            'className'     => $className,
            'rules'         => $rules,
            'modelVariable' => $modelVariable,
        ]);

        $path = "{$basePath}/{$className}.php";

        if (! $this->fileHelper->put($path, $content)) {
            throw new \RuntimeException("Request [{$className}] already exists at [{$path}].");
        }

        return $path;
    }

    /**
     * Convert fields array into indented validation rule lines.
     *
     * For store:  required rules
     * For update: sometimes|required (partial update friendly)
     */
    protected function buildRules(array $fields, bool $isUpdate = false): string
    {
        $lines = [];

        foreach ($fields as $field => $typeString) {
            $rawType  = strtolower(explode(':', $typeString)[0]);
            $baseRule = $this->ruleMap[$rawType] ?? 'string|max:255';

            $nullable = str_contains($typeString, 'nullable');
            $prefix   = $isUpdate
                ? ($nullable ? 'sometimes|nullable|' : 'sometimes|required|')
                : ($nullable ? 'nullable|'           : 'required|');

            $lines[] = "            '{$field}' => '{$prefix}{$baseRule}',";
        }

        return implode("\n", $lines);
    }
}
