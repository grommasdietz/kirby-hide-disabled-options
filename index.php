<?php

use GrommasDietz\PageOptions\Dropdown\FileSettingsDropdownController;
use GrommasDietz\PageOptions\Dropdown\PageSettingsDropdownController;
use Kirby\Cms\App;

// Composer installations and the development playground already autoload the plugin and
// its dependencies. Only a manual installation loads the plugin's own vendor folder, so the development
// packages of a checkout never replace the site's.
if (!class_exists(\GrommasDietz\PageOptions\Dropdown\PageSettingsDropdownController::class)) {
    $autoload = __DIR__ . '/vendor/autoload.php';

    if (is_file($autoload)) {
        require_once $autoload;
    } else {
        spl_autoload_register(static function (string $class): void {
            $prefix = 'GrommasDietz\\PageOptions\\';

            if (!str_starts_with($class, $prefix)) {
                return;
            }

            $relative = substr($class, strlen($prefix));
            $file = __DIR__ . '/lib/' . str_replace('\\', '/', $relative) . '.php';

            if (is_file($file)) {
                require_once $file;
            }
        });
    }
}

App::plugin(
    name: 'grommasdietz/hide-disabled-options',
    extends: [
        'areas' => [
            'site' => fn (): array => [
                'dropdowns' => [
                    'page' => [
                        'pattern' => 'pages/(:any)',
                        'options' => PageSettingsDropdownController::class,
                    ],
                    'page.file' => [
                        'pattern' => '(pages/[^/]+)/files/(:any)',
                        'options' => FileSettingsDropdownController::class,
                    ],
                    'site.file' => [
                        'pattern' => '(site)/files/(:any)',
                        'options' => FileSettingsDropdownController::class,
                    ],
                ],
            ],
            'users' => fn (): array => [
                'dropdowns' => [
                    'user.file' => [
                        'pattern' => '(users/[^/]+)/files/(:any)',
                        'options' => FileSettingsDropdownController::class,
                    ],
                ],
            ],
        ],
    ]
);
