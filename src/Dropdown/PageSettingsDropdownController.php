<?php

namespace GrommasDietz\PageOptions\Dropdown;

use Kirby\Exception\AbilityException;
use Kirby\Panel\Controller\Dropdown\PageSettingsDropdownController as NativePageSettingsDropdownController;

/**
 * The native menu of a page without the options that its blueprint or
 * the role of the user turns off. Options that are only impossible at
 * the moment stay disabled and name the reason.
 */
final class PageSettingsDropdownController extends NativePageSettingsDropdownController
{
    private const string SEPARATOR = '-';

    /**
     * Permissions of the options that are not named after theirs
     */
    private const array PERMISSIONS = [
        'open'       => 'preview',
        'changeSort' => 'sort',
    ];

    public function load(): array
    {
        $native      = parent::load();
        $permissions = $this->model->guards()->permissions();
        $options     = [];

        foreach ($native as $name => $option) {
            // a separator needs an option above it
            if ($option === self::SEPARATOR) {
                if ($options !== [] && end($options) !== self::SEPARATOR) {
                    $options[] = self::SEPARATOR;
                }

                continue;
            }

            $action = self::PERMISSIONS[$name] ?? $name;

            if ($permissions->may($action) === true) {
                $options[$name] = [...$option, 'title' => $this->reason($action)];
            }
        }

        // and one below it
        if (end($options) === self::SEPARATOR) {
            array_pop($options);
        }

        // the Panel would open an empty menu
        return $options !== [] ? $options : $native;
    }

    /**
     * Why the page does not allow the action at the moment
     */
    private function reason(string $action): string|null
    {
        try {
            $this->model->guards()->abilities()->ensure($action);
        } catch (AbilityException $error) {
            return $error->getMessage();
        }

        return null;
    }
}
