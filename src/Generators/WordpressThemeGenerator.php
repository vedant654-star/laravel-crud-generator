<?php

namespace CrudGenerator\Generators;

use CrudGenerator\Helpers\FileHelper;
use CrudGenerator\Helpers\StubHelper;
use Illuminate\Support\Str;

class WordpressThemeGenerator
{
    /**
     * All stubs → destination paths for the WordPress CMS-style theme.
     * Keys are stub paths relative to stubs/wordpress-theme/
     * Values are destination paths relative to base_path()
     */
    protected array $fileMap = [
        // Layouts
        'layouts/master.blade.stub'              => 'resources/views/cms/layouts/master.blade.php',
        'layouts/partials/header.blade.stub'     => 'resources/views/cms/layouts/partials/header.blade.php',
        'layouts/partials/footer.blade.stub'     => 'resources/views/cms/layouts/partials/footer.blade.php',
        'layouts/partials/sidebar.blade.stub'    => 'resources/views/cms/layouts/partials/sidebar.blade.php',
        'layouts/partials/navigation.blade.stub' => 'resources/views/cms/layouts/partials/navigation.blade.php',
        // Pages
        'pages/home.blade.stub'                  => 'resources/views/cms/home.blade.php',
        'pages/single.blade.stub'                => 'resources/views/cms/single.blade.php',
        'pages/archive.blade.stub'               => 'resources/views/cms/archive.blade.php',
        'pages/page.blade.stub'                  => 'resources/views/cms/page.blade.php',
        'pages/search.blade.stub'                => 'resources/views/cms/search.blade.php',
        'pages/404.blade.stub'                   => 'resources/views/cms/404.blade.php',
        // Controllers
        'cms/PostController.stub'                => 'app/Http/Controllers/Cms/PostController.php',
        'cms/PageController.stub'                => 'app/Http/Controllers/Cms/PageController.php',
        'cms/CategoryController.stub'            => 'app/Http/Controllers/Cms/CategoryController.php',
        'cms/TagController.stub'                 => 'app/Http/Controllers/Cms/TagController.php',
        'cms/MediaController.stub'               => 'app/Http/Controllers/Cms/MediaController.php',
        'cms/MenuController.stub'                => 'app/Http/Controllers/Cms/MenuController.php',
        'cms/WidgetController.stub'              => 'app/Http/Controllers/Cms/WidgetController.php',
        'cms/ThemeOptionsController.stub'        => 'app/Http/Controllers/Cms/ThemeOptionsController.php',
        // Models
        'models/Post.stub'                       => 'app/Models/Cms/Post.php',
        'models/Page.stub'                       => 'app/Models/Cms/Page.php',
        'models/Category.stub'                   => 'app/Models/Cms/Category.php',
        'models/Tag.stub'                        => 'app/Models/Cms/Tag.php',
        'models/Media.stub'                      => 'app/Models/Cms/Media.php',
        'models/Menu.stub'                       => 'app/Models/Cms/Menu.php',
        'models/MenuItem.stub'                   => 'app/Models/Cms/MenuItem.php',
        'models/Widget.stub'                     => 'app/Models/Cms/Widget.php',
        // Assets
        'css/style.css.stub'                     => 'public/vendor/cms/css/style.css',
        'css/editor-style.css.stub'              => 'public/vendor/cms/css/editor-style.css',
        'css/variables.css.stub'                 => 'public/vendor/cms/css/variables.css',
        'js/theme.js.stub'                       => 'public/vendor/cms/js/theme.js',
        'js/editor.js.stub'                      => 'public/vendor/cms/js/editor.js',
        // Config
        'config/cms.stub'                        => 'config/cms.php',
    ];

    public function __construct(
        protected FileHelper $fileHelper,
        protected StubHelper $stubHelper
    ) {}

    /**
     * Scaffold the full WordPress-style CMS theme into the host application.
     *
     * @param  array  $options {
     *     siteName: string,
     *     siteDescription: string,
     *     primaryColor: string,
     *     accentColor: string,
     *     postsPerPage: int,
     *     enableComments: bool,
     *     enableTags: bool,
     *     enableSearch: bool,
     *     force: bool,
     * }
     * @return array  Map of stub key => absolute generated path
     */
    public function generate(array $options = []): array
    {
        $siteName        = $options['siteName']        ?? config('app.name', 'My Site');
        $siteDescription = $options['siteDescription'] ?? 'A Laravel CMS';
        $primaryColor    = $options['primaryColor']    ?? '#1a56db';
        $accentColor     = $options['accentColor']     ?? '#ff5a1f';
        $postsPerPage    = $options['postsPerPage']    ?? 10;
        $enableComments  = $options['enableComments']  ?? true;
        $enableTags      = $options['enableTags']      ?? true;
        $enableSearch    = $options['enableSearch']    ?? true;
        $force           = $options['force']           ?? false;

        $replacements = [
            'siteName'        => $siteName,
            'siteDescription' => $siteDescription,
            'primaryColor'    => $primaryColor,
            'accentColor'     => $accentColor,
            'postsPerPage'    => $postsPerPage,
            'enableComments'  => $enableComments  ? 'true' : 'false',
            'enableTags'      => $enableTags      ? 'true' : 'false',
            'enableSearch'    => $enableSearch    ? 'true' : 'false',
            'year'            => date('Y'),
        ];

        $generated = [];

        foreach ($this->fileMap as $stubKey => $destination) {
            $content  = $this->stubHelper->render("wordpress-theme/{$stubKey}", $replacements);
            $destPath = base_path($destination);
            $written  = $this->fileHelper->put($destPath, $content, $force);

            $generated[$stubKey] = $written ? $destPath : "[skipped] {$destPath}";
        }

        return $generated;
    }

    /**
     * Generate only the migration files for CMS tables.
     */
    public function generateMigrations(bool $force = false): array
    {
        $migrationStubs = [
            'migrations/create_posts_table.stub'      => 'create_posts_table',
            'migrations/create_pages_table.stub'      => 'create_pages_table',
            'migrations/create_categories_table.stub' => 'create_categories_table',
            'migrations/create_tags_table.stub'       => 'create_tags_table',
            'migrations/create_media_table.stub'      => 'create_media_table',
            'migrations/create_menus_table.stub'      => 'create_menus_table',
            'migrations/create_widgets_table.stub'    => 'create_widgets_table',
        ];

        $generated = [];
        $timestamp = now();

        foreach ($migrationStubs as $stubKey => $tableName) {
            $content  = $this->stubHelper->render("wordpress-theme/{$stubKey}", []);
            $filename = $timestamp->format('Y_m_d_His') . "_{$tableName}.php";
            $destPath = database_path("migrations/{$filename}");
            $written  = $this->fileHelper->put($destPath, $content, $force);

            $generated[$tableName] = $written ? $destPath : "[skipped] {$destPath}";
            $timestamp->addSecond(); // ensure unique timestamps
        }

        return $generated;
    }
}
