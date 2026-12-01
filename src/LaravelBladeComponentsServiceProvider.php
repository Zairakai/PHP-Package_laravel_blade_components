<?php

declare(strict_types=1);

namespace Zairakai\LaravelBladeComponents;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

/**
 * Registers the package: the views and the translations (namespace `zairakai`), the tags to publish them (`zairakai-components`,
 * `zairakai-lang`, `zairakai-assets`, `zairakai-config` and `zairakai-all`), the config, and every Blade component under
 * its `zk-` alias and its internal alias.
 */
class LaravelBladeComponentsServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'zairakai');
        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'zairakai');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../resources/views/content'    => resource_path('views/vendor/zairakai/content'),
                __DIR__ . '/../resources/views/display'    => resource_path('views/vendor/zairakai/display'),
                __DIR__ . '/../resources/views/feedback'   => resource_path('views/vendor/zairakai/feedback'),
                __DIR__ . '/../resources/views/form'       => resource_path('views/vendor/zairakai/form'),
                __DIR__ . '/../resources/views/layout'     => resource_path('views/vendor/zairakai/layout'),
                __DIR__ . '/../resources/views/medias'     => resource_path('views/vendor/zairakai/medias'),
                __DIR__ . '/../resources/views/navigation' => resource_path('views/vendor/zairakai/navigation'),
                __DIR__ . '/../resources/views/overlay'    => resource_path('views/vendor/zairakai/overlay'),
                __DIR__ . '/../resources/views/utility'    => resource_path('views/vendor/zairakai/utility'),
            ], 'zairakai-components');

            $this->publishes([
                __DIR__ . '/../resources/lang' => lang_path('vendor/zairakai'),
            ], 'zairakai-lang');

            $this->publishes([
                __DIR__ . '/../resources/js'  => resource_path('js/vendor/zairakai'),
                __DIR__ . '/../resources/css' => resource_path('css/vendor/zairakai'),
            ], 'zairakai-assets');

            $this->publishes([
                __DIR__ . '/../config/blade-components.php' => config_path('blade-components.php'),
            ], 'zairakai-config');

            $this->publishes([
                __DIR__ . '/../resources/views'             => resource_path('views/vendor/zairakai'),
                __DIR__ . '/../resources/lang'              => lang_path('vendor/zairakai'),
                __DIR__ . '/../config/blade-components.php' => config_path('blade-components.php'),
            ], 'zairakai-all');
        }

        $this->registerComponents();
    }

    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/blade-components.php', 'blade-components');

        $this->app->scoped(AssetRegistry::class);
    }

    /**
     * Register Blade components.
     */
    protected function registerComponents(): void
    {
        $aliases = [
            ...$this->contentAliases(),
            ...$this->dataAliases(),
            ...$this->displayAliases(),
            ...$this->feedbackAliases(),
            ...$this->formAliases(),
            ...$this->layoutAliases(),
            ...$this->mediaAliases(),
            ...$this->navigationAliases(),
            ...$this->overlayAliases(),
            ...$this->utilityAliases(),
            ...$this->vueAliases(),
            ...$this->internalAliases(),
        ];

        foreach ($aliases as [$view, $alias]) {
            Blade::component($view, $alias);
        }
    }

    /**
     * @return array<array{string, string}>
     */
    private function contentAliases(): array
    {
        return [
            ['zairakai::content.blockquote', 'zk-blockquote'],
            ['zairakai::content.callout',    'zk-callout'],
            ['zairakai::content.code',       'zk-code'],
            ['zairakai::content.heading',    'zk-heading'],
            ['zairakai::content.kbd',        'zk-kbd'],
            ['zairakai::content.link',       'zk-link'],
            ['zairakai::content.list',       'zk-list'],
            ['zairakai::content.msr',        'zk-msr'],
            ['zairakai::content.paragraph',  'zk-paragraph'],
            ['zairakai::content.code-block', 'zk-code-block'],
            ['zairakai::content.code-group', 'zk-code-group'],
            ['zairakai::content.diff', 'zk-diff'],
            ['zairakai::content.json-viewer', 'zk-json-viewer'],
            ['zairakai::content.markdown', 'zk-markdown'],
            ['zairakai::content.terminal', 'zk-terminal'],
        ];
    }

    /**
     * @return array<array{string, string}>
     */
    private function dataAliases(): array
    {
        return [
            ['zairakai::data.table', 'zk-table'],
        ];
    }

    /**
     * @return array<array{string, string}>
     */
    private function displayAliases(): array
    {
        return [
            ['zairakai::display.accordion',      'zk-accordion'],
            ['zairakai::display.accordion-item', 'zk-accordion-item'],
            ['zairakai::display.avatar',         'zk-avatar'],
            ['zairakai::display.badge',          'zk-badge'],
            ['zairakai::display.card',           'zk-card'],
            ['zairakai::display.carousel',       'zk-carousel'],
            ['zairakai::display.carousel-slide', 'zk-carousel-slide'],
            ['zairakai::display.chip',           'zk-chip'],
            ['zairakai::display.description-list', 'zk-description-list'],
            ['zairakai::display.divider',        'zk-divider'],
            ['zairakai::display.empty-state',    'zk-empty-state'],
            ['zairakai::display.meter',          'zk-meter'],
            ['zairakai::display.rating',         'zk-rating'],
            ['zairakai::display.stat',           'zk-stat'],
            ['zairakai::display.timeline',       'zk-timeline'],
            ['zairakai::display.timeline-item',  'zk-timeline-item'],
            ['zairakai::display.tree',           'zk-tree'],
            ['zairakai::display.tree-item',      'zk-tree-item'],
            ['zairakai::display.chip-group', 'zk-chip-group'],
            ['zairakai::display.list-item', 'zk-list-item'],
        ];
    }

    /**
     * @return array<array{string, string}>
     */
    private function feedbackAliases(): array
    {
        return [
            ['zairakai::feedback.alert',    'zk-alert'],
            ['zairakai::feedback.banner',   'zk-banner'],
            ['zairakai::feedback.progress', 'zk-progress'],
            ['zairakai::feedback.skeleton', 'zk-skeleton'],
            ['zairakai::feedback.toast',    'zk-toast'],
            ['zairakai::feedback.toast-container', 'zk-toast-container'],
            ['zairakai::feedback.cookie-banner', 'zk-cookie-banner'],
        ];
    }

    /**
     * @return array<array{string, string}>
     */
    private function formAliases(): array
    {
        return [
            ['zairakai::form.additional', 'zk-additional'],
            ['zairakai::form.button',     'zk-button'],
            ['zairakai::form.checkbox',   'zk-checkbox'],
            ['zairakai::form.color',      'zk-color'],
            ['zairakai::form.datalist',   'zk-datalist'],
            ['zairakai::form.date',       'zk-date'],
            ['zairakai::form.datetime',   'zk-datetime'],
            ['zairakai::form.email',      'zk-email'],
            ['zairakai::form.field',      'zk-field'],
            ['zairakai::form.fieldset',   'zk-fieldset'],
            ['zairakai::form.file',       'zk-file'],
            ['zairakai::form.form',       'zk-form'],
            ['zairakai::form.hidden',     'zk-hidden'],
            ['zairakai::form.input',      'zk-input'],
            ['zairakai::form.label',      'zk-label'],
            ['zairakai::form.month',      'zk-month'],
            ['zairakai::form.multi-select', 'zk-multi-select'],
            ['zairakai::form.number',     'zk-number'],
            ['zairakai::form.otp',        'zk-otp'],
            ['zairakai::form.password',   'zk-password'],
            ['zairakai::form.radio',      'zk-radio'],
            ['zairakai::form.range',      'zk-range'],
            ['zairakai::form.rating-input', 'zk-rating-input'],
            ['zairakai::form.reset',      'zk-reset'],
            ['zairakai::form.search',     'zk-search'],
            ['zairakai::form.select',     'zk-select'],
            ['zairakai::form.submit',     'zk-submit'],
            ['zairakai::form.switch',     'zk-switch'],
            ['zairakai::form.tel',        'zk-tel'],
            ['zairakai::form.textarea',   'zk-textarea'],
            ['zairakai::form.time',       'zk-time'],
            ['zairakai::form.url',        'zk-url'],
            ['zairakai::form.week',       'zk-week'],
            ['zairakai::form.file-dropzone', 'zk-file-dropzone'],
        ];
    }

    /**
     * @return array<array{string, string}>
     */
    private function internalAliases(): array
    {
        return [
            ['zairakai::content.link',      'content.link'],
            ['zairakai::content.list',      'content.list'],
            ['zairakai::content.msr',       'content.msr'],
            ['zairakai::content.paragraph', 'content.paragraph'],
            ['zairakai::form.additional', 'form.additional'],
            ['zairakai::form.button',     'form.button'],
            ['zairakai::form.checkbox',   'form.checkbox'],
            ['zairakai::form.field',      'form.field'],
            ['zairakai::form.form',       'form.form'],
            ['zairakai::form.input',      'form.input'],
            ['zairakai::form.label',      'form.label'],
            ['zairakai::form.submit',     'form.submit'],
            ['zairakai::layout.container',  'layout.container'],
            ['zairakai::medias.image',      'medias.image'],
            ['zairakai::medias.source',     'medias.source'],
            ['zairakai::medias.track',      'medias.track'],
        ];
    }

    /**
     * @return array<array{string, string}>
     */
    private function layoutAliases(): array
    {
        return [
            ['zairakai::layout.article',    'zk-article'],
            ['zairakai::layout.aside',      'zk-aside'],
            ['zairakai::layout.breadcrumb', 'zk-breadcrumb'],
            ['zairakai::layout.column',     'zk-column'],
            ['zairakai::layout.container',  'zk-container'],
            ['zairakai::layout.footer',     'zk-footer'],
            ['zairakai::layout.grid',       'zk-grid'],
            ['zairakai::layout.grid-item',  'zk-grid-item'],
            ['zairakai::layout.header',     'zk-header'],
            ['zairakai::layout.main',       'zk-main'],
            ['zairakai::layout.nav',        'zk-nav'],
            ['zairakai::layout.pagination', 'zk-pagination'],
            ['zairakai::layout.row',        'zk-row'],
            ['zairakai::layout.section',    'zk-section'],
            ['zairakai::layout.tabs',       'zk-tabs'],
            ['zairakai::layout.wrapper',    'zk-wrapper'],
            ['zairakai::layout.flex', 'zk-flex'],
            ['zairakai::layout.flex-item', 'zk-flex-item'],
            ['zairakai::layout.loader', 'zk-loader'],
            ['zairakai::layout.spacer', 'zk-spacer'],
            ['zairakai::layout.sticky', 'zk-sticky'],
        ];
    }

    /**
     * @return array<array{string, string}>
     */
    private function mediaAliases(): array
    {
        return [
            ['zairakai::medias.audio',      'zk-audio'],
            ['zairakai::medias.canvas',     'zk-canvas'],
            ['zairakai::medias.figcaption', 'zk-figcaption'],
            ['zairakai::medias.figure',     'zk-figure'],
            ['zairakai::medias.iframe',     'zk-iframe'],
            ['zairakai::medias.image',      'zk-image'],
            ['zairakai::medias.object',     'zk-object'],
            ['zairakai::medias.source',     'zk-source'],
            ['zairakai::medias.track',      'zk-track'],
            ['zairakai::medias.video',      'zk-video'],
            ['zairakai::medias.lazy-image', 'zk-lazy-image'],
            ['zairakai::medias.lightbox', 'zk-lightbox'],
        ];
    }

    /**
     * @return array<array{string, string}>
     */
    private function navigationAliases(): array
    {
        return [
            ['zairakai::navigation.app-bar',                 'zk-app-bar'],
            ['zairakai::navigation.back-to-top',             'zk-back-to-top'],
            ['zairakai::navigation.bottom-navigation',       'zk-bottom-navigation'],
            ['zairakai::navigation.bottom-navigation-item',  'zk-bottom-navigation-item'],
            ['zairakai::navigation.skip-link',               'zk-skip-link'],
            ['zairakai::navigation.stepper',                 'zk-stepper'],
        ];
    }

    /**
     * @return array<array{string, string}>
     */
    private function overlayAliases(): array
    {
        return [
            ['zairakai::overlay.drawer',        'zk-drawer'],
            ['zairakai::overlay.dropdown',      'zk-dropdown'],
            ['zairakai::overlay.dropdown-item', 'zk-dropdown-item'],
            ['zairakai::overlay.modal',         'zk-modal'],
            ['zairakai::overlay.popover',       'zk-popover'],
            ['zairakai::overlay.tooltip',       'zk-tooltip'],
            ['zairakai::overlay.confirm-dialog', 'zk-confirm-dialog'],
        ];
    }

    /**
     * @return array<array{string, string}>
     */
    private function utilityAliases(): array
    {
        return [
            ['zairakai::utility.copy-button', 'zk-copy-button'],
            ['zairakai::utility.scripts',     'zk-scripts'],
            ['zairakai::utility.countdown', 'zk-countdown'],
            ['zairakai::utility.share-button', 'zk-share-button'],
            ['zairakai::utility.styles', 'zk-styles'],
            ['zairakai::utility.theme-switcher', 'zk-theme-switcher'],
        ];
    }

    /**
     * @return array<array{string, string}>
     */
    /**
     * The names that @zairakai/vue-components gives to components that exist here under another name.
     *
     * @return array<array{string, string}>
     */
    private function vueAliases(): array
    {
        return [
            ['zairakai::form.switch', 'zk-toggle'],
            ['zairakai::form.fieldset', 'zk-group'],
            ['zairakai::overlay.confirm-dialog', 'zk-dialog'],
            ['zairakai::display.tree', 'zk-tree-view'],
            ['zairakai::display.tree-item', 'zk-tree-node'],
            ['zairakai::form.range', 'zk-range-slider'],
            ['zairakai::form.color', 'zk-color-picker'],
            ['zairakai::form.date', 'zk-date-picker'],
            ['zairakai::form.time', 'zk-time-picker'],
        ];
    }
}
