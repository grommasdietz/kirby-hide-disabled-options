# Usage

Hides the options in the menu of a page that its blueprint or the role of the user turns off. Kirby shows them disabled.

---

## Page options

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

## Limitations

> [!IMPORTANT]
> Kirby marks the controller as unstable. Test the menu again after every Kirby update.

- Kirby translates only some of the reasons, the others are in English

---

Next: Read the [architecture](./architecture.md)
