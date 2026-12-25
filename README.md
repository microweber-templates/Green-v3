# Green — Microweber template (v3)

Standalone Microweber template: a child of the **Base** template. The home
layout is a full static HTML document (`resources/views/index.blade.php`, no
`@extends`) that composes the Base shared layout/module skins; Base injects the
editor and frontend assets via its output filter.

## Install (git-clone into a Microweber site)

```bash
git clone https://github.com/microweber-templates/green.git ExtraTemplates/Green
php artisan microweber:install --template=Green --default-content=1   # fresh site
# or activate from Admin → Templates on an existing site
```

Microweber discovers templates in `ExtraTemplates/` automatically
(`config('microweber.extra_templates_paths')`).

- Package: `microweber-templates/green` (type `microweber-template`), a child of **Base**.
- Identity: Jost typeface + a warm peach/terracotta palette (`#f4a261` / `#e76f51`),
  pill-shaped buttons. Tokens in `resources/assets/design-styles/design-vars.css`,
  ported presentation in `resources/assets/css/green.css` (scoped under `body.Green`).
- Default content bundled in `mw_default_content.zip`.
