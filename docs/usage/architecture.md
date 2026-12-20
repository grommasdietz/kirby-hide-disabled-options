# Architecture

`PageSettingsDropdownController` extends the controller of Kirby and replaces it in the dropdown `page` of the area `site`. It asks `$page->guards()`: `permissions()` decides what is hidden, `abilities()` gives the reason. There is no Panel script.

---

Next: Continue with [Contributions](../contributions/index.md)
