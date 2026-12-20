# Kirby Page Options

Hides the options in the menu of a page that its blueprint or the role of the user turns off. Kirby shows them disabled.

## Requirements

- Kirby 6.0.1 or later, below 7. Checked against Kirby 6.0.2
- PHP 8.3 or later

## Installation

The repository is private for now. Add it to the `composer.json` of the site and require the plugin:

```bash
composer config repositories.kirby-page-options vcs https://github.com/grommasdietz/kirby-page-options
composer require grommasdietz/kirby-page-options:dev-main
```

---

## Usage

There is nothing to configure. Use the `options` of Kirby in a page blueprint:

```yaml
# site/blueprints/pages/note.yml
title: Note

options:
  preview: false
  duplicate: false
  delete:
    "*": false
    admin: true
```

The menu opens with the three dots in lists and with the button `settings` in the header of a page. It has these options:

| Option in the blueprint | Entries in the menu        |
| ----------------------- | -------------------------- |
| `preview`               | Open and Preview, in lists |
| `changeTitle`           | Rename                     |
| `changeSlug`            | Change URL                 |
| `changeStatus`          | Change status              |
| `sort`                  | Change position            |
| `changeTemplate`        | Change template            |
| `move`                  | Move page                  |
| `duplicate`             | Duplicate                  |
| `delete`                | Delete                     |

---

## Behavior

- An option that the blueprint or the role turns off is hidden
- An option that is allowed but not possible at the moment stays disabled, e.g. while another user edits the page
- A disabled option shows the reason as its title if the page itself is the cause, e.g. the position of a page that is not listed
- If nothing is left, the menu shows all options disabled, as in Kirby

This applies to all pages in the Panel, also to those of the website. Menus of files and users stay as they are.

---

## How it works

`PageSettingsDropdownController` extends the controller of Kirby and replaces it in the dropdown `page` of the area `site`. It asks `$page->guards()`: `permissions()` decides what is hidden, `abilities()` gives the reason. There is no Panel script.

---

## Tests

`composer test:checks` runs [tests/options.php](tests/options.php), which is part of `composer verify`. It creates a temporary site and checks hidden, disabled, role-based and empty menus.

---

## Limitations

> [!IMPORTANT]
> Kirby marks the controller as unstable. Test the menu again after every Kirby update.

- Kirby translates only some of the reasons, the others are in English

## License

[GD Commercial Plugin License](LICENSE.md) © 2026 Grommas Dietz
