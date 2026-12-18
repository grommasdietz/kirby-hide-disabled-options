<?php

use GrommasDietz\PageOptions\Dropdown\PageSettingsDropdownController;
use Kirby\Cms\App;

load([
    'GrommasDietz\\PageOptions\\Dropdown\\PageSettingsDropdownController' => 'src/Dropdown/PageSettingsDropdownController.php',
], __DIR__);

App::plugin(
    name: 'grommasdietz/page-options',
    extends: [
        'areas' => [
            'site' => fn (): array => [
                'dropdowns' => [
                    'page' => [
                        'pattern' => 'pages/(:any)',
                        'options' => PageSettingsDropdownController::class,
                    ],
                ],
            ],
        ],
    ]
);
