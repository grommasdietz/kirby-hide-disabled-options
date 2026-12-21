# Architecture

`PageSettingsDropdownController` and `FileSettingsDropdownController` extend the controllers of Kirby. They replace them in the dropdowns `page`, `page.file` and `site.file` of the area `site` and `user.file` of the area `users`.

Both use the trait `HidesDisabledOptions`. It returns Kirby's menu unchanged unless the blueprint of the model has `hideDisabledOptions: true`. Otherwise it asks `$model->guards()`: `permissions()` decides what is hidden, `abilities()` gives the reason. The entries of a page menu have names. Those of a file menu do not, so the last part of their dialog identifies them. Entries without a known option stay as they are. There is no Panel script.

---

Next: Continue with [Contributions](../contributions/index.md)
