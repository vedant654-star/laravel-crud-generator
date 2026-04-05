<?php

namespace CrudGenerator\Generators;

use CrudGenerator\Helpers\FileHelper;
use CrudGenerator\Helpers\StubHelper;
use Illuminate\Support\Str;

class MigrationGenerator
{
    /**
     * Map from simple type aliases to full Laravel migration column methods.
     */
    protected array $typeMap = [
        'string'     => 'string',
        'text'       => 'text',
        'longtext'   => 'longText',
        'integer'    => 'integer',
        'int'        => 'integer',
        'bigint'     => 'bigInteger',
        'tinyint'    => 'tinyInteger',
        'smallint'   => 'smallInteger',
        'boolean'    => 'boolean',
        'bool'       => 'boolean',
        'float'      => 'float',
        'double'     => 'double',
        'decimal'    => 'decimal',
        'date'       => 'date',
        'datetime'   => 'dateTime',
        'timestamp'  => 'timestamp',
        'time'       => 'time',
        'json'       => 'json',
        'jsonb'      => 'jsonb',
        'uuid'       => 'uuid',
        'enum'       => 'enum',
        'file'       => 'string',
        'image'      => 'string',
        'email'      => 'string',
        'url'        => 'string',
        'password'   => 'string',
        'foreignId'  => 'foreignId',
    ];

    public function __construct(
        protected FileHelper $fileHelper,
        protected StubHelper $stubHelper
    ) {}

    /**
     * Generate a migration file for the given resource.
     *
     * @param  string  $name    PascalCase resource name, e.g. 'BlogPost'
     * @param  array   $fields  Associative: field => type (or 'type:modifier:modifier')
     */
    public function generate(string $name, array $fields = []): string
    {
        $tableName     = Str::snake(Str::pluralStudly($name));
        $className     = 'Create' . Str::studly($tableName) . 'Table';
        $columnDefs    = $this->buildColumns($fields);
        $timestamp     = date('Y_m_d_His');
        $filename      = "{$timestamp}_create_{$tableName}_table.php";

        $content = $this->stubHelper->render('crud/migration.stub', [
            'className'   => $className,
            'tableName'   => $tableName,
            'columns'     => $columnDefs,
        ]);

        $path = database_path("migrations/{$filename}");

        if (! $this->fileHelper->put($path, $content)) {
            throw new \RuntimeException("Migration for [{$tableName}] already seems to exist.");
        }

        return $path;
    }

    // -------------------------------------------------------------------------

    /**
     * Build indented $table->column() definition lines from the fields array.
     *
     * Supports modifiers appended with colons:
     *   'string:nullable'        → $table->string('field')->nullable();
     *   'decimal:8:2'            → $table->decimal('field', 8, 2);
     *   'enum:active,inactive'   → $table->enum('field', ['active', 'inactive']);
     */
    protected function buildColumns(array $fields): string
    {
        $lines = [];

        foreach ($fields as $field => $typeString) {
            $parts    = explode(':', $typeString);
            $rawType  = strtolower(array_shift($parts));
            $colType  = $this->typeMap[$rawType] ?? 'string';

            $definition = match ($colType) {
                'decimal'  => $this->decimalColumn($field, $parts),
                'enum'     => $this->enumColumn($field, $parts),
                'foreignId'=> "\$table->foreignId('{$field}')->constrained()->cascadeOnDelete()",
                default    => "\$table->{$colType}('{$field}')",
            };

            // Apply remaining modifiers (nullable, unique, default, unsigned, …)
            $definition = $this->applyModifiers($definition, $parts, $colType);

            $lines[] = "            {$definition};";
        }

        return implode("\n", $lines);
    }

    protected function decimalColumn(string $field, array $parts): string
    {
        $precision = $parts[0] ?? 8;
        $scale     = $parts[1] ?? 2;
        // Remove precision/scale from parts so they aren't treated as modifiers
        array_splice($parts, 0, 2);
        return "\$table->decimal('{$field}', {$precision}, {$scale})";
    }

    protected function enumColumn(string $field, array &$parts): string
    {
        $values = array_shift($parts) ?? 'option1,option2';
        $list   = implode(', ', array_map(fn($v) => "'{$v}'", explode(',', $values)));
        return "\$table->enum('{$field}', [{$list}])";
    }

    protected function applyModifiers(string $def, array $modifiers, string $colType): string
    {
        // Skip the numeric parts already consumed by decimal/enum
        foreach ($modifiers as $modifier) {
            $modifier = strtolower(trim($modifier));

            $def .= match (true) {
                $modifier === 'nullable'            => '->nullable()',
                $modifier === 'unique'              => '->unique()',
                $modifier === 'unsigned'            => '->unsigned()',
                $modifier === 'index'               => '->index()',
                str_starts_with($modifier, 'default:') => '->default(\'' . substr($modifier, 8) . '\')',
                is_numeric($modifier)               => '', // skip leftover numeric parts
                default                             => '',
            };
        }

        return $def;
    }
}
