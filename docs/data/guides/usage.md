---
title: Usage
description: "Examples of the components, family by family: form, layout, content, display, feedback, navigation, overlay and media."
sidebar:
  order: 2
---

## Overview

All the components are written as `<x-zk-*>`. The pages of each component, with its props, are in the Components group of the menu.

## Form

```blade
{{-- Labeled field with input --}}
<x-zk-field label="Email address" :required="true">
    <x-zk-input type="email" name="email" :value="old('email')" />
</x-zk-field>

{{-- Select --}}
<x-zk-select name="role" :options="$roles" />

{{-- Password --}}
<x-zk-password name="password" />

{{-- Submit button --}}
<x-zk-submit>Save changes</x-zk-submit>
```

## Layout

```blade
<x-zk-container>
    <x-zk-grid>
        <x-zk-grid-item :span="4">
            <x-zk-aside>Sidebar</x-zk-aside>
        </x-zk-grid-item>
        <x-zk-grid-item :span="8">
            <x-zk-main>Main content</x-zk-main>
        </x-zk-grid-item>
    </x-zk-grid>
</x-zk-container>

{{-- Navigation --}}
<x-zk-nav>
    <x-zk-link :href="route('home')">Home</x-zk-link>
    <x-zk-link :href="route('about')">About</x-zk-link>
</x-zk-nav>

{{-- Breadcrumb --}}
<x-zk-breadcrumb :items="$breadcrumbs" />

{{-- Pagination --}}
<x-zk-pagination :paginator="$users" />
```

## Content

```blade
<x-zk-heading level="2">Section title</x-zk-heading>
<x-zk-paragraph>Introductory text.</x-zk-paragraph>
<x-zk-blockquote>A quoted passage.</x-zk-blockquote>

<x-zk-list :items="$features" />

<x-zk-callout variant="warning" title="Careful">This resets your settings.</x-zk-callout>
<x-zk-kbd :keys="['Ctrl', 'K']" />
```

## Display and feedback

The new components are unstyled: they give the markup, the accessibility and the same class hooks and `data-*` attributes as [`@zairakai/vue-components`](https://www.npmjs.com/package/@zairakai/vue-components) (`.badge[data-variant="success"]`, `.alert[data-variant="error"]`), so one style sheet serves both.

```blade
<x-zk-card title="Profile">
    <x-zk-avatar name="Ada Lovelace" />
    <x-zk-badge variant="success">Active</x-zk-badge>
</x-zk-card>

<x-zk-alert variant="error" title="Payment failed" :dismissible="true">Your card was declined.</x-zk-alert>
<x-zk-progress :value="40" label="Upload" />
```

## Content security policy

Most components need no script. The few that do (dismiss, copy, carousel buttons and autoplay, countdown, share, theme, cookie consent, opening a modal on older browsers) are written as data attributes, and they ask for their script while they render. Put these after your content, and only what the page uses is printed, with your nonce:

```blade
@yield('content')

<x-zk-styles />
<x-zk-scripts />                    {{-- the nonce of Vite::cspNonce(), when there is one --}}
<x-zk-scripts :nonce="$nonce" />    {{-- or yours --}}
```

A page with no such component gets no `<script>` and no `<style>`. Publish the files (`php artisan vendor:publish --tag=zairakai-assets`) to import the ones you want in your own bundle.

## Overlays

```blade
<button commandfor="confirm" command="show-modal">Delete</button>

<x-zk-modal id="confirm" title="Delete this project?">
    This cannot be undone.
</x-zk-modal>

<x-zk-dropdown id="account" label="Account">
    <x-slot:trigger>Account</x-slot>
    <x-zk-dropdown-item href="/profile">Profile</x-zk-dropdown-item>
</x-zk-dropdown>
```

A closing `</x-slot>` must be followed by a line break, or Blade reads the next word as part of the directive.

## Media

```blade
<x-zk-figure>
    <x-zk-image src="/img/photo.jpg" alt="Photo" />
    <x-zk-figcaption>Caption text</x-zk-figcaption>
</x-zk-figure>

<x-zk-video src="/media/clip.mp4" controls />
```
