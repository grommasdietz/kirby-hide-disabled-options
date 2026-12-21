# Usage

Hides the options in the menu of a page or file that its blueprint or the role of the user turns off. Kirby shows them disabled. Each blueprint decides whether its menu hides them.

---

## Page options

Use the `options` of Kirby in a page blueprint and add `hideDisabledOptions`:

```yaml
# site/blueprints/pages/note.yml
title: Note

options:
  preview: false
  duplicate: false
  delete:
    "*": false
    admin: true

hideDisabledOptions: true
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

To hide them in several blueprints, put the option in a mixin that they extend.

---

## File options

A file blueprint takes the same option:

```yaml
# site/blueprints/files/invoice.yml
title: Invoice

options:
  changeName: false
  replace: false

hideDisabledOptions: true
```

| Option in the blueprint | Entries in the menu        |
| ----------------------- | -------------------------- |
| `changeName`            | Rename                     |
| `sort`                  | Change position, in lists  |
| `changeTemplate`        | Change template            |
| `replace`               | Replace                    |
| `delete`                | Delete                     |

**Open** stays, as Kirby never disables it. This applies to the files of pages, of the site and of users.

---

## Behavior

- An option that the blueprint or the role turns off is hidden
- An option that is allowed but not possible at the moment stays disabled, e.g. while another user edits the page
- A disabled option shows the reason as its title if the page or file itself is the cause, e.g. the position of a page that is not listed
- If nothing is left, the menu shows all options disabled, as in Kirby
- Without `hideDisabledOptions: true`, the menu stays as in Kirby. Menus of users always do

---

## Limitations

> [!IMPORTANT]
> Kirby marks the controllers of the menus as unstable. Test the menus again after every Kirby update.

- Kirby translates only some of the reasons, the others are in English
- Entries that Kirby adds in a later version stay visible until the plugin knows their option

---

Next: Read the [architecture](./architecture.md)
