<?php

use GrommasDietz\PageOptions\Dropdown\FileSettingsDropdownController;
use Kirby\Cms\App;
use Kirby\Filesystem\Dir;
use Kirby\Filesystem\F;

// Runs the plugin with the plugins it is installed with for development
require dirname(__DIR__) . '/vendor/autoload.php';
$plugins = require __DIR__ . '/Support/plugins.php';
$root = sys_get_temp_dir() . '/page-options-' . bin2hex(random_bytes(6));

$check = static function (bool $condition, string $message): void {
    if ($condition === false) {
        throw new RuntimeException($message);
    }
};

$disabled = static fn (string ...$options): array => array_fill_keys($options, false);

$recordOptions = [
    ...$disabled('preview', 'changeTitle', 'changeSlug', 'changeTemplate', 'duplicate', 'move'),
    'delete' => ['*' => false, 'admin' => true],
];

$fileOptions = [
    ...$disabled('changeName', 'changeTemplate', 'replace'),
    'delete' => ['*' => false, 'admin' => true],
];

// a fresh app for each request
$boot = static function (array $query = []) use ($plugins, $root, $disabled, $recordOptions, $fileOptions): App {
    $app = new App([
        'roots' => ['index' => $root, 'plugins' => $plugins, 'runtime' => $root . '/runtime'],
        'blueprints' => [
            'pages/free'   => ['title' => 'Free', 'hideDisabledOptions' => true],
            'pages/native' => ['title' => 'Native', 'options' => $recordOptions],
            'pages/record' => ['title' => 'Record', 'options' => $recordOptions, 'hideDisabledOptions' => true],
            'pages/closed' => ['title' => 'Closed', 'hideDisabledOptions' => true, 'options' => $disabled(
                'preview',
                'changeTitle',
                'changeSlug',
                'changeStatus',
                'sort',
                'changeTemplate',
                'move',
                'duplicate',
                'delete'
            )],
            'files/native'   => ['title' => 'Native', 'options' => $fileOptions],
            'files/document' => ['title' => 'Document', 'options' => $fileOptions, 'hideDisabledOptions' => true],
        ],
        'request' => ['query' => $query],
        'roles'   => [['name' => 'admin'], ['name' => 'editor']],
        'users'   => [
            ['id' => 'admin', 'email' => 'admin@example.test', 'role' => 'admin'],
            ['id' => 'editor', 'email' => 'editor@example.test', 'role' => 'editor'],
        ],
    ]);
    $app->impersonate('kirby');

    return $app;
};

// the menu of a page or file, from the dropdown that is registered in the Panel
$menu = static function (string $slug, string $user = 'admin', array $query = ['view' => 'list'], string|null $file = null) use ($boot): array {
    $app = $boot($query);
    $app->impersonate($user);
    $dropdowns = $app->panel()->areas()->get('site')->dropdowns();

    return $file === null
        ? $dropdowns['page']['options']::factory($slug)->load()
        : $dropdowns['page.file']['options']::factory('pages/' . $slug, $file)->load();
};

$names = static fn (array $options): array => array_map(
    static fn (int|string $name, array|string $option): string => $option === '-' ? '-' : (string)$name,
    array_keys($options),
    $options
);

// the entries of a file menu have no names, only icons
$icons = static fn (array $options): array => array_map(
    static fn (array|string $option): string => $option === '-' ? '-' : (string)$option['icon'],
    $options
);

try {
    foreach (['free' => 'free', 'native' => 'native', 'record' => 'record', 'record-2' => 'record', 'closed' => 'closed'] as $slug => $template) {
        $page = $boot()->site()->createChild(['slug' => $slug, 'template' => $template, 'content' => ['title' => $slug]]);
        $template === 'record' ? $page->changeStatus('listed') : $page->changeStatus('unlisted');
    }

    F::write($source = $root . '/source.csv', 'a,b');

    foreach (['native', 'document'] as $template) {
        $boot()->page('record')->createFile(['source' => $source, 'filename' => $template . '.csv', 'template' => $template]);
    }

    $all = ['open', 'preview', '-', 'changeTitle', 'changeSlug', 'changeStatus', 'changeSort', 'changeTemplate', '-', 'move', 'duplicate', '-', 'delete'];

    $check($names($menu('native')) === $all, 'A page whose blueprint does not ask for it must keep the native menu');

    $free = $menu('free');
    $check($names($free) === $all, 'A page without options must keep all of them');
    $check($free['changeSort']['disabled'] === true && ($free['changeSort']['title'] ?? '') !== '', 'An impossible option must stay disabled and name the reason');
    $check($names($menu('free', query: []))[0] === 'changeTitle', 'The menu in the header of a view must not start with a separator');

    $record = $menu('record');
    $check($names($record) === ['changeStatus', 'changeSort', '-', 'delete'], 'Options that the blueprint turns off must be hidden, with their separators');
    $check($record['changeSort']['disabled'] === false && $record['changeSort']['title'] === null, 'A possible option must stay enabled');
    $check($menu('record', query: ['view' => 'list', 'delete' => 'false'])['delete']['disabled'] === true, 'An option that the list does not allow must stay disabled');
    $check($names($menu('record', 'editor')) === ['changeStatus', 'changeSort'], 'Options that the role turns off must be hidden');

    $check(count($menu('closed')) === 13, 'A menu without any option must fall back to the native one');

    $check(count($menu('record', file: 'native.csv')) === 9, 'A file whose blueprint does not ask for it must keep the native menu');

    $document = $menu('record', file: 'document.csv');
    $check($icons($document) === ['open', '-', 'sort', '-', 'trash'], 'Options that the file blueprint turns off must be hidden, with their separators');
    $check(array_is_list($document) === true, 'The menu of a file must stay a list');
    $check($icons($menu('record', 'editor', file: 'document.csv')) === ['open', '-', 'sort'], 'Options that the role turns off must be hidden in a file menu');
    $check($icons($menu('record', query: [], file: 'document.csv')) === ['trash'], 'The menu in the header of a file view must not start with a separator');

    $areas = $boot()->panel()->areas();
    $check($areas->get('site')->dropdowns()['site.file']['options'] === FileSettingsDropdownController::class, 'The files of the site must use the menu of the plugin');
    $check($areas->get('users')->dropdowns()['user.file']['options'] === FileSettingsDropdownController::class, 'The files of users must use the menu of the plugin');
} finally {
    Dir::remove($root);
}

echo "Page and file options: native, opt-in, hidden, disabled, role-based and empty menus passed.\n";
