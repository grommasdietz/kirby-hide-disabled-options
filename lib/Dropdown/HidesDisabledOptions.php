<?php

namespace GrommasDietz\PageOptions\Dropdown;

use Kirby\Exception\AbilityException;

/**
 * Removes the options of a native menu that the blueprint or the role
 * of the user turns off, if the blueprint asks for it with
 * `hideDisabledOptions: true`. Options that are only impossible at the
 * moment stay disabled and name the reason.
 */
trait HidesDisabledOptions
{
    /**
     * The action of an entry in the menu, or null for an entry
     * that stays as it is
     *
     * @param array<string, mixed> $option
     */
    abstract protected function action(int|string $name, array $option): string|null;

    /**
     * @param array<int|string, mixed> $native
     * @return array<int|string, mixed>
     */
    protected function withoutDisabled(array $native): array
    {
        if ($this->model->blueprint()->hideDisabledOptions() !== true) {
            return $native;
        }

        $permissions = $this->model->guards()->permissions();
        $options     = [];

        foreach ($native as $name => $option) {
            // a separator needs an option above it
            if (is_array($option) === false) {
                if ($options !== [] && is_array(end($options)) === true) {
                    $options[] = $option;
                }

                continue;
            }

            $action = $this->action($name, $option);

            if ($action === null) {
                $options[$name] = $option;
            } elseif ($permissions->may($action) === true) {
                $options[$name] = [...$option, 'title' => $this->reason($action)];
            }
        }

        // and one below it
        if ($options !== [] && is_array(end($options)) === false) {
            array_pop($options);
        }

        // the Panel would open an empty menu
        if ($options === []) {
            return $native;
        }

        return array_is_list($native) === true ? array_values($options) : $options;
    }

    /**
     * Why the model does not allow the action at the moment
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
