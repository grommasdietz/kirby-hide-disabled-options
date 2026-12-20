<?php

use Kirby\Cms\App;
use Kirby\Filesystem\Dir;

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

// a fresh app for each request
$boot = static function (array $query = []) use ($plugins, $root, $disabled): App {
    $app = new App([
        'roots' => ['index' => $root, 'plugins' => $plugins, 'runtime' => $root . '/runtime'],
        'blueprints' => [
            'pages/free'   => ['title' => 'Free'],
            'pages/record' => ['title' => 'Record', 'options' => [
                ...$disabled('preview', 'changeTitle', 'changeSlug', 'changeTemplate', 'duplicate', 'move'),
                'delete' => ['*' => false, 'admin' => true],
            ]],
            'pages/closed' => ['title' => 'Closed', 'options' => $disabled(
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

// the menu of a page, from the dropdown that is registered in the Panel
$menu = static function (string $slug, string $user = 'admin', array $query = ['view' => 'list']) use ($boot): array {
    $app = $boot($query);
    $app->impersonate($user);
    $dropdown = $app->panel()->areas()->get('site')->dropdowns()['page'];

    return $dropdown['options']::factory($slug)->load();
};

$names = static fn (array $options): array => array_map(
    static fn (int|string $name, array|string $option): string => $option === '-' ? '-' : (string)$name,
    array_keys($options),
    $options
);

try {
    foreach (['free' => 'free', 'record' => 'record', 'record-2' => 'record', 'closed' => 'closed'] as $slug => $template) {
        $page = $boot()->site()->createChild(['slug' => $slug, 'template' => $template, 'content' => ['title' => $slug]]);
        $template === 'record' ? $page->changeStatus('listed') : $page->changeStatus('unlisted');
    }

    $free = $menu('free');
    $check($names($free) === [
        'open', 'preview', '-', 'changeTitle', 'changeSlug', 'changeStatus', 'changeSort', 'changeTemplate', '-', 'move', 'duplicate', '-', 'delete',
    ], 'A page without options must keep the native menu');
    $check($free['changeSort']['disabled'] === true && ($free['changeSort']['title'] ?? '') !== '', 'An impossible option must stay disabled and name the reason');
    $check($names($menu('free', query: []))[0] === 'changeTitle', 'The menu in the header of a view must not start with a separator');

    $record = $menu('record');
    $check($names($record) === ['changeStatus', 'changeSort', '-', 'delete'], 'Options that the blueprint turns off must be hidden, with their separators');
    $check($record['changeSort']['disabled'] === false && $record['changeSort']['title'] === null, 'A possible option must stay enabled');
    $check($menu('record', query: ['view' => 'list', 'delete' => 'false'])['delete']['disabled'] === true, 'An option that the list does not allow must stay disabled');
    $check($names($menu('record', 'editor')) === ['changeStatus', 'changeSort'], 'Options that the role turns off must be hidden');

    $check(count($menu('closed')) === 13, 'A menu without any option must fall back to the native one');
} finally {
    Dir::remove($root);
}

echo "Page options: native, hidden, disabled, role-based and empty menus passed.\n";
