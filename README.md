<p align="center">
  <img src="https://gitlab.com/zairakai/php-packages/laravel-blade-components/-/raw/main/assets/banner.png" width="720" alt="Laravel Blade Components: 129 Blade components for Laravel" style="display: block; width: 100%; max-width: 720px; margin: 0 auto;">
</p>

# Laravel Blade Components

[![Main][pipeline-main-badge]][pipeline-main-link]
[![Develop][pipeline-develop-badge]][pipeline-develop-link]
[![Coverage][coverage-badge]][coverage-link]

[![GitLab Release][gitlab-release-badge]][gitlab-release]
[![Packagist][packagist-badge]][packagist]
[![Docs][docs-badge]][docs]
[![Downloads][downloads-badge]][packagist]
[![License][license-badge]][license]

[![PHP][php-badge]][php]
[![Laravel][laravel-badge]][laravel]
[![Static Analysis][phpstan-badge]][phpstan]
[![Code Style][pint-badge]][pint]

129 reusable Blade components for forms, layouts, content, display, feedback, navigation, overlays, and media - auto-registered with the `zk-` prefix, with full i18n support for 21 languages.

## Features

- **129 components** auto-registered as `<x-zk-*>` - no manual setup required
- **Form components** (34) - input, select, textarea, checkbox, radio, field, label, button, file, password, switch, and more
- **Layout components** (21) - container, grid, row, column, section, nav, breadcrumb, pagination, tabs, wrapper, and more
- **Content components** (15) - heading, paragraph, link, list, blockquote, msr, code, kbd, callout, code-block, code-group, terminal, diff, json-viewer, markdown
- **Display components** (20) - card, badge, avatar, divider, accordion, chip, stat, empty-state, rating, timeline, meter, description-list, tree, carousel (with indicators, buttons and autoplay), chip-group, list-item
- **Feedback components** (7) - alert, banner, progress, skeleton, toast, cookie-banner
- **Navigation components** (6) - stepper, skip-link, back-to-top, app-bar, bottom-navigation
- **Overlay components** (7) - modal, drawer, confirm-dialog, tooltip, popover, dropdown, on native `dialog` and `popover`, no script
- **Data components** (1) - table, with sort links and pagination (a Laravel paginator, or a list and `perPage`)
- **Only what the page needs** - `<x-zk-scripts />` and `<x-zk-styles />` print only the scripts and styles of the components that were rendered, in one tag each that takes a CSP nonce; no component uses an inline handler or an inline style
- **Media components** (12) - image, video, audio, figure, iframe, canvas, source, track, and more
- **The names of `@zairakai/vue-components`** where a component exists here under another one: `toggle`, `group`, `dialog`, `tree-view`, `tree-node`, `range-slider`, `color-picker`, `date-picker`, `time-picker`, and `multi-select`
- **Internal cross-component aliases** - `form.field`, `form.input`, `layout.container`, etc.
- **Publishable assets** - views, translations, and config per individual tags
- **i18n** - 21 supported locales: `en`, `fr`, `es`, `de`, `it`, `pt`, `nl`, `ar`, `zh`, `ja`, `ko`, `ru`, `uk`, `pl`, `cs`, `ro`, `tr`, `sv`, `da`, `fi`, `no`
- **Config** - password minimum length, select icon configurable without publishing views

## Documentation

The [documentation site][docs] has the guides (the installation, the configuration, the publication and examples of every family) and one page for each of the 129 components, with its props, and the reference of the classes, read from the source.

## Install

```bash
composer require zairakai/laravel-blade-components
```

No service provider registration needed - the package auto-discovers via Laravel's package discovery.

## Development

```bash
make quality        # pint + phpstan + rector + insights + markdownlint + shellcheck
make quality-fast   # pint + phpstan + markdownlint
make test           # phpunit with coverage
```

## Getting Help

[![License][license-badge]][license]
[![Security Policy][security-badge]][security]
[![Issues][issues-badge]][issues]

**Made by [Zairakai][ecosystem]**

<!-- Reference Links -->

## Statistics

<details>
<summary>Show the statistics</summary>

<p style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 8px; max-width: 888px; margin: 0 auto;">
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/projects/laravel-blade-components.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Statistics of laravel-blade-components" />
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/charts/projects/laravel-blade-components/activity.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Activity of laravel-blade-components" />
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/charts/projects/laravel-blade-components/punch-card.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Punch card of laravel-blade-components" />
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/charts/projects/laravel-blade-components/releases.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Releases of laravel-blade-components" />
</p>

</details>

[pipeline-main-badge]: https://gitlab.com/zairakai/php-packages/laravel-blade-components/badges/main/pipeline.svg?ignore_skipped=true&key_text=Main
[pipeline-main-link]: https://gitlab.com/zairakai/php-packages/laravel-blade-components/commits/main
[pipeline-develop-badge]: https://gitlab.com/zairakai/php-packages/laravel-blade-components/badges/develop/pipeline.svg?ignore_skipped=true&key_text=Develop
[pipeline-develop-link]: https://gitlab.com/zairakai/php-packages/laravel-blade-components/commits/develop
[coverage-badge]: https://gitlab.com/zairakai/php-packages/laravel-blade-components/badges/main/coverage.svg
[coverage-link]: https://gitlab.com/zairakai/php-packages/laravel-blade-components/-/commits/main
[gitlab-release-badge]: https://img.shields.io/gitlab/v/release/zairakai/php-packages/laravel-blade-components?logo=gitlab
[gitlab-release]: https://gitlab.com/zairakai/php-packages/laravel-blade-components/-/releases
[packagist-badge]: https://img.shields.io/packagist/v/zairakai/laravel-blade-components
[packagist]: https://packagist.org/packages/zairakai/laravel-blade-components
[downloads-badge]: https://img.shields.io/packagist/dt/zairakai/laravel-blade-components
[license-badge]: https://img.shields.io/badge/license-MIT-blue.svg
[license]: ./LICENSE
[security-badge]: https://img.shields.io/badge/security-scanned-green.svg
[security]: ./SECURITY.md
[issues-badge]: https://img.shields.io/gitlab/issues/open-raw/zairakai%2Fphp-packages%2Flaravel-blade-components?logo=gitlab&label=Issues
[issues]: https://gitlab.com/zairakai/php-packages/laravel-blade-components/-/issues
[php-badge]: https://img.shields.io/badge/php-8.4-blue?logo=php
[php]: https://www.php.net
[laravel-badge]: https://img.shields.io/badge/Laravel-12%20%7C%2013-red?logo=laravel
[laravel]: https://laravel.com
[phpstan-badge]: https://img.shields.io/badge/static%20analysis-phpstan-5B2C6F.svg?logo=php
[phpstan]: https://phpstan.org
[pint-badge]: https://img.shields.io/badge/code%20style-pint-22C55E.svg
[pint]: https://laravel.com/docs/pint
[ecosystem]: https://gitlab.com/zairakai
[docs]: https://laravel-blade-components-c26c8e.gitlab.io
[docs-badge]: https://img.shields.io/badge/docs-online-blue
