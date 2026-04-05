<?php

namespace CrudGenerator\Generators;

use CrudGenerator\Helpers\FileHelper;
use CrudGenerator\Helpers\StubHelper;
use Illuminate\Support\Str;

class ReactIntegrationGenerator
{
    /**
     * All React scaffold files.
     * Keys: stub paths relative to stubs/react/
     * Values: destination paths relative to base_path()
     */
    protected array $scaffoldMap = [
        // Vite / build setup
        'setup/vite.config.stub'          => 'vite.config.js',
        'setup/package.json.stub'         => 'package.json',
        'setup/jsconfig.json.stub'        => 'jsconfig.json',
        'setup/tailwind.config.stub'      => 'tailwind.config.js',
        // Bootstrap
        'bootstrap/app.jsx.stub'          => 'resources/js/app.jsx',
        'bootstrap/index.jsx.stub'        => 'resources/js/index.jsx',
        // CRUD components
        'components/CrudIndex.jsx.stub'   => 'resources/js/components/CrudIndex.jsx',
        'components/CrudCreate.jsx.stub'  => 'resources/js/components/CrudCreate.jsx',
        'components/CrudEdit.jsx.stub'    => 'resources/js/components/CrudEdit.jsx',
        'components/CrudShow.jsx.stub'    => 'resources/js/components/CrudShow.jsx',
        'components/DataTable.jsx.stub'   => 'resources/js/components/DataTable.jsx',
        'components/Modal.jsx.stub'       => 'resources/js/components/Modal.jsx',
        // Form components
        'components/Form/InputField.jsx.stub'    => 'resources/js/components/Form/InputField.jsx',
        'components/Form/SelectField.jsx.stub'   => 'resources/js/components/Form/SelectField.jsx',
        'components/Form/TextareaField.jsx.stub' => 'resources/js/components/Form/TextareaField.jsx',
        'components/Form/FormWrapper.jsx.stub'   => 'resources/js/components/Form/FormWrapper.jsx',
        // Layout components
        'components/Layout/AppLayout.jsx.stub'   => 'resources/js/components/Layout/AppLayout.jsx',
        'components/Layout/Navbar.jsx.stub'      => 'resources/js/components/Layout/Navbar.jsx',
        'components/Layout/Sidebar.jsx.stub'     => 'resources/js/components/Layout/Sidebar.jsx',
        // API layer
        'api/axiosInstance.stub'          => 'resources/js/api/axiosInstance.js',
        'api/crudApi.stub'                => 'resources/js/api/crudApi.js',
        // Hooks
        'hooks/useCrud.stub'              => 'resources/js/hooks/useCrud.js',
        'hooks/useForm.stub'              => 'resources/js/hooks/useForm.js',
        // Router
        'routes/AppRoutes.jsx.stub'       => 'resources/js/routes/AppRoutes.jsx',
        // Redux store
        'store/crudSlice.stub'            => 'resources/js/store/crudSlice.js',
        'store/store.stub'                => 'resources/js/store/store.js',
        // Blade entry point
        'blade/react-root.blade.stub'     => 'resources/views/react-root.blade.php',
    ];

    public function __construct(
        protected FileHelper $fileHelper,
        protected StubHelper $stubHelper
    ) {}

    /**
     * Scaffold the full React integration into the host application.
     *
     * @param  array  $options {
     *     appName: string,
     *     apiPrefix: string,     // default: '/api'
     *     useRedux: bool,        // include Redux store boilerplate
     *     useRouter: bool,       // include React Router boilerplate
     *     useTailwind: bool,     // include Tailwind config
     *     force: bool,
     * }
     * @return array  Map of stub key => absolute path
     */
    public function generate(array $options = []): array
    {
        $appName    = $options['appName']    ?? config('app.name', 'Laravel');
        $apiPrefix  = $options['apiPrefix']  ?? '/api';
        $useRedux   = $options['useRedux']   ?? true;
        $useRouter  = $options['useRouter']  ?? true;
        $useTailwind= $options['useTailwind']?? true;
        $force      = $options['force']      ?? false;

        $replacements = [
            'appName'    => $appName,
            'apiPrefix'  => $apiPrefix,
            'useRedux'   => $useRedux   ? 'true' : 'false',
            'useRouter'  => $useRouter  ? 'true' : 'false',
            'csrfToken'  => "document.querySelector('meta[name=\"csrf-token\"]')?.getAttribute('content')",
        ];

        // Exclude Redux files if not needed
        $fileMap = $this->scaffoldMap;
        if (! $useRedux) {
            unset($fileMap['store/crudSlice.stub'], $fileMap['store/store.stub']);
        }

        // Exclude Router file if not needed
        if (! $useRouter) {
            unset($fileMap['routes/AppRoutes.jsx.stub']);
        }

        // Exclude Tailwind config if not needed
        if (! $useTailwind) {
            unset($fileMap['setup/tailwind.config.stub']);
        }

        $generated = [];

        foreach ($fileMap as $stubKey => $destination) {
            $content  = $this->stubHelper->render("react/{$stubKey}", $replacements);
            $destPath = base_path($destination);
            $written  = $this->fileHelper->put($destPath, $content, $force);

            $generated[$stubKey] = $written ? $destPath : "[skipped] {$destPath}";
        }

        return $generated;
    }

    /**
     * Generate React CRUD component files for a specific resource.
     *
     * @param  string  $name    PascalCase resource name, e.g. 'BlogPost'
     * @param  array   $fields  Associative: field => type
     * @param  bool    $force
     * @return array   Generated file paths
     */
    public function generateForResource(string $name, array $fields = [], bool $force = false): array
    {
        $modelName     = Str::studly($name);
        $routePrefix   = Str::kebab(Str::plural($name));
        $modelVariable = Str::camel($name);
        $apiEndpoint   = '/api/' . $routePrefix;

        $replacements = [
            'modelName'     => $modelName,
            'routePrefix'   => $routePrefix,
            'modelVariable' => $modelVariable,
            'apiEndpoint'   => $apiEndpoint,
            'fieldList'     => $this->buildFieldList($fields),
            'formFields'    => $this->buildJsxFormFields($fields),
        ];

        $resourceFiles = [
            'components/CrudIndex.jsx.stub'  => "resources/js/pages/{$modelName}/Index.jsx",
            'components/CrudCreate.jsx.stub' => "resources/js/pages/{$modelName}/Create.jsx",
            'components/CrudEdit.jsx.stub'   => "resources/js/pages/{$modelName}/Edit.jsx",
            'components/CrudShow.jsx.stub'   => "resources/js/pages/{$modelName}/Show.jsx",
        ];

        $generated = [];

        foreach ($resourceFiles as $stubKey => $destination) {
            $content  = $this->stubHelper->render("react/{$stubKey}", $replacements);
            $destPath = base_path($destination);
            $written  = $this->fileHelper->put($destPath, $content, $force);

            $generated[$stubKey] = $written ? $destPath : "[skipped] {$destPath}";
        }

        return $generated;
    }

    // -------------------------------------------------------------------------

    protected function buildFieldList(array $fields): string
    {
        $items = array_map(fn($f) => "'{$f}'", array_keys($fields));
        return '[' . implode(', ', $items) . ']';
    }

    protected function buildJsxFormFields(array $fields): string
    {
        $blocks = [];

        foreach ($fields as $field => $typeString) {
            $rawType = strtolower(explode(':', $typeString)[0]);
            $label   = Str::headline($field);

            $blocks[] = match ($rawType) {
                'text', 'longtext' => <<<JSX
                <div className="mb-4">
                    <label className="block text-sm font-medium text-gray-700">{$label}</label>
                    <textarea name="{$field}" value={formData.{$field} || ''} onChange={handleChange} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm" rows={4} />
                </div>
                JSX,
                'boolean', 'bool' => <<<JSX
                <div className="mb-4 flex items-center gap-2">
                    <input type="checkbox" name="{$field}" checked={!!formData.{$field}} onChange={handleChange} className="rounded border-gray-300" />
                    <label className="text-sm font-medium text-gray-700">{$label}</label>
                </div>
                JSX,
                default => <<<JSX
                <div className="mb-4">
                    <label className="block text-sm font-medium text-gray-700">{$label}</label>
                    <input type="text" name="{$field}" value={formData.{$field} || ''} onChange={handleChange} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                </div>
                JSX,
            };
        }

        return implode("\n\n", $blocks);
    }
}
