<?php

namespace CrudGenerator\Generators;

use CrudGenerator\Helpers\FileHelper;
use CrudGenerator\Helpers\StubHelper;
use Illuminate\Support\Str;

class ControllerGenerator
{
    public function __construct(
        protected FileHelper $fileHelper,
        protected StubHelper $stubHelper
    ) {}

    /**
     * Generate an AJAX-based resource controller.
     *
     * @param  string  $name     PascalCase resource name, e.g. 'BlogPost'
     * @param  array   $fields   Associative array of field => type pairs
     * @param  array   $options  { ajax: bool, api: bool, namespace: string }
     */
    public function generate(string $name, array $fields = [], array $options = []): string
    {
        $modelName        = Str::studly($name);
        $controllerName   = "{$modelName}Controller";
        $modelVariable    = Str::camel($name);
        $modelVariables   = Str::camel(Str::plural($name));
        $routePrefix      = Str::kebab(Str::plural($name));
        $modelNamespace   = config('crud-generator.model_namespace', 'App\\Models');
        $requestNamespace = config('crud-generator.request_namespace', 'App\\Http\\Requests');
        $ctrlNamespace    = config('crud-generator.controller_namespace', 'App\\Http\\Controllers');
        $isAjax           = $options['ajax'] ?? true;

        $stub = $isAjax ? 'crud/controller.stub' : 'crud/controller-plain.stub';

        $content = $this->stubHelper->render($stub, [
            'namespace'           => $ctrlNamespace,
            'modelNamespace'      => $modelNamespace,
            'requestNamespace'    => $requestNamespace,
            'modelName'           => $modelName,
            'controllerName'      => $controllerName,
            'modelVariable'       => $modelVariable,
            'modelVariables'      => $modelVariables,
            'routePrefix'         => $routePrefix,
            'storeRequestClass'   => "Store{$modelName}Request",
            'updateRequestClass'  => "Update{$modelName}Request",
            'viewPrefix'          => $routePrefix,
        ]);

        $subDir  = ltrim($options['namespace'] ?? '', '\\');
        $subPath = $subDir ? str_replace('\\', '/', $subDir) . '/' : '';
        $path    = app_path("Http/Controllers/{$subPath}{$controllerName}.php");

        if (! $this->fileHelper->put($path, $content)) {
            throw new \RuntimeException("Controller [{$controllerName}] already exists at [{$path}].");
        }

        return $path;
    }
}
