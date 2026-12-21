# Kirby Hide Disabled Options

Hide disabled options in the page and file menus of the [Kirby CMS](https://getkirby.com) Panel, where the blueprint or the user's role turns them off. Kirby shows them grayed out. Each blueprint decides whether its menu hides them.

## Requirements

- Kirby 6.0.1 or later in the Kirby 6 series
- PHP 8.3+

## Installation

```bash
composer require grommasdietz/kirby-hide-disabled-options
```

> [!TIP]
> For a manual install, download the **Source code (zip)** archive of a GitHub release and copy it to `site/plugins/kirby-hide-disabled-options`.

## Quickstart

Turn options off in a page blueprint as usual, and add `hideDisabledOptions`:

```yaml
# site/blueprints/pages/note.yml
options:
  duplicate: false
  delete:
    "*": false
    admin: true
hideDisabledOptions: true
```

The menu of a note then has no **Duplicate**, and **Delete** only for admins. Options that are allowed but not possible at the moment stay disabled. File blueprints take the same option, see [usage](docs/usage/index.md).

### Documentation

- [Usage](docs/usage/index.md): The option for pages and files, which options are hidden and which stay disabled
- [Architecture](docs/usage/architecture.md): How the plugin builds on Kirby

All guides, including [contributions](docs/contributions/index.md) and [maintenance](docs/maintenance/index.md), are listed in the [documentation](docs/index.md).

---

## Project information

- [Changelog](CHANGELOG.md)
- [Security policy and reporting](SECURITY.md)
- [Contributing](CONTRIBUTING.md)

---

## License

[MIT](LICENSE.md) © 2026 Grommas Dietz
