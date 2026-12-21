<?php

namespace GrommasDietz\PageOptions\Dropdown;

use Kirby\Panel\Controller\Dropdown\PageSettingsDropdownController as NativePageSettingsDropdownController;

/**
 * The native menu of a page, without the options that its blueprint
 * or the role of the user turns off
 */
final class PageSettingsDropdownController extends NativePageSettingsDropdownController
{
    use HidesDisabledOptions;

    /**
     * Entries of the menu and their actions
     */
    private const array ACTIONS = [
        'open'           => 'preview',
        'preview'        => 'preview',
        'changeTitle'    => 'changeTitle',
        'changeSlug'     => 'changeSlug',
        'changeStatus'   => 'changeStatus',
        'changeSort'     => 'sort',
        'changeTemplate' => 'changeTemplate',
        'move'           => 'move',
        'duplicate'      => 'duplicate',
        'delete'         => 'delete',
    ];

    public function load(): array
    {
        return $this->withoutDisabled(parent::load());
    }

    protected function action(int|string $name, array $option): string|null
    {
        return self::ACTIONS[$name] ?? null;
    }
}
