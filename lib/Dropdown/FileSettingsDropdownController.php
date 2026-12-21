<?php

namespace GrommasDietz\PageOptions\Dropdown;

use Kirby\Panel\Controller\Dropdown\FileSettingsDropdownController as NativeFileSettingsDropdownController;

/**
 * The native menu of a file, without the options that its blueprint
 * or the role of the user turns off
 */
final class FileSettingsDropdownController extends NativeFileSettingsDropdownController
{
    use HidesDisabledOptions;

    /**
     * Dialogs of the menu and their actions. The entries have no names,
     * so the last part of their dialog identifies them.
     */
    private const array ACTIONS = [
        'changeName'     => 'changeName',
        'changeSort'     => 'sort',
        'changeTemplate' => 'changeTemplate',
        'delete'         => 'delete',
    ];

    public function load(): array
    {
        return $this->withoutDisabled(parent::load());
    }

    protected function action(int|string $name, array $option): string|null
    {
        if (($option['click'] ?? null) === 'replace') {
            return 'replace';
        }

        $dialog = $option['dialog'] ?? null;

        return is_string($dialog) === true ? self::ACTIONS[basename($dialog)] ?? null : null;
    }
}
