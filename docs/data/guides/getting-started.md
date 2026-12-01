---
title: Getting started
description: The installation, the configuration and the publication of the views, the translations and the config.
sidebar:
  order: 1
---

## Install

```bash
composer require zairakai/laravel-blade-components
```

No service provider registration needed - the package auto-discovers via Laravel's package discovery.

## Configuration

Publish and customize the package config:

```bash
php artisan vendor:publish --tag=zairakai-config
```

`config/blade-components.php`:

```php
return [
    'password' => [
        'min_characters' => 8,  // minimum password length validation hint
    ],
    'select' => [
        'icon_after' => 'keyboard_arrow_down',  // dropdown icon
    ],
];
```

## Publishing

Customize views, translations, or config individually:

```bash
# Blade views (customize any component template)
php artisan vendor:publish --tag=zairakai-components

# Scripts and styles of the library, to bundle them yourself
php artisan vendor:publish --tag=zairakai-assets

# Translations (21 locales)
php artisan vendor:publish --tag=zairakai-lang

# Config
php artisan vendor:publish --tag=zairakai-config

# Everything at once
php artisan vendor:publish --tag=zairakai-all
```

Published views land in `resources/views/vendor/zairakai/` and can be freely modified.
