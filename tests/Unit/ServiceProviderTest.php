<?php

declare(strict_types=1);

namespace Zairakai\LaravelBladeComponents\Tests\Unit;

use Illuminate\Routing\Route;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\Test;
use Zairakai\LaravelBladeComponents\BladeHelpers;
use Zairakai\LaravelBladeComponents\LaravelBladeComponentsServiceProvider;
use Zairakai\LaravelBladeComponents\Tests\TestCase;

final class ServiceProviderTest extends TestCase
{
    // ============================================================
    // Service provider registration
    // ============================================================

    #[Test]
    public function it_is_registered_as_a_service_provider(): void
    {
        self::assertTrue(
            app()->providerIsLoaded(LaravelBladeComponentsServiceProvider::class),
        );
    }

    #[Test]
    public function it_loads_translations_under_zairakai_namespace(): void
    {
        $video  = __('zairakai::layout.medias.video');
        $audio  = __('zairakai::layout.medias.audio');
        $select = __('zairakai::layout.select.default');

        self::assertNotEquals('zairakai::layout.medias.video', $video);
        self::assertNotEquals('zairakai::layout.medias.audio', $audio);
        self::assertNotEquals('zairakai::layout.select.default', $select);
        self::assertNotEmpty($video);
        self::assertNotEmpty($audio);
        self::assertNotEmpty($select);
    }

    #[Test]
    public function it_loads_views_under_zairakai_namespace(): void
    {
        self::assertTrue(view()->exists('zairakai::form.input'));
        self::assertTrue(view()->exists('zairakai::layout.section'));
        self::assertTrue(view()->exists('zairakai::content.heading'));
        self::assertTrue(view()->exists('zairakai::medias.image'));
    }

    #[Test]
    public function it_matches_route_name_with_wildcard(): void
    {
        $route = new Route('GET', '/dashboard', static fn (): string => 'ok');
        $route->name('dashboard.index');

        request()->setRouteResolver(static fn (): Route => $route);

        self::assertTrue(BladeHelpers::routeIs('dashboard.*'));
    }

    #[Test]
    public function it_merges_package_config(): void
    {
        self::assertSame(8, config('blade-components.password.min_characters'));
        self::assertSame('keyboard_arrow_down', config('blade-components.select.icon_after'));
    }

    // ============================================================
    // View publishing (runningInConsole branch)
    // ============================================================

    #[Test]
    public function it_publishes_all_assets_via_zairakai_all_tag(): void
    {
        $publishes = LaravelBladeComponentsServiceProvider::pathsToPublish(
            LaravelBladeComponentsServiceProvider::class,
            'zairakai-all',
        );

        self::assertNotEmpty($publishes);
    }

    #[Test]
    public function it_publishes_config_via_zairakai_config_tag(): void
    {
        $publishes = LaravelBladeComponentsServiceProvider::pathsToPublish(
            LaravelBladeComponentsServiceProvider::class,
            'zairakai-config',
        );

        self::assertNotEmpty($publishes);

        $sourcePath = realpath(array_key_first($publishes));
        self::assertNotFalse($sourcePath);
        self::assertFileExists($sourcePath);
    }

    #[Test]
    public function it_publishes_translations_via_zairakai_lang_tag(): void
    {
        $publishes = LaravelBladeComponentsServiceProvider::pathsToPublish(
            LaravelBladeComponentsServiceProvider::class,
            'zairakai-lang',
        );

        self::assertNotEmpty($publishes);

        $sourcePath = realpath(array_key_first($publishes));
        self::assertNotFalse($sourcePath);
        self::assertDirectoryExists($sourcePath);
    }

    #[Test]
    public function it_publishes_views_via_zairakai_components_tag(): void
    {
        $publishes = LaravelBladeComponentsServiceProvider::pathsToPublish(
            LaravelBladeComponentsServiceProvider::class,
            'zairakai-components',
        );

        self::assertNotEmpty($publishes);

        $sourcePath = realpath(array_key_first($publishes));
        self::assertNotFalse($sourcePath);
        self::assertDirectoryExists($sourcePath);
    }

    // ============================================================
    // Component registration - compilation smoke test
    // ============================================================

    #[Test]
    public function it_registers_content_components(): void
    {
        foreach (['zk-blockquote', 'zk-heading', 'zk-link', 'zk-list', 'zk-msr', 'zk-paragraph'] as $alias) {
            $compiled = Blade::compileString("<x-{$alias} />");
            self::assertIsString($compiled, "Component {$alias} did not compile");
        }
    }

    #[Test]
    public function it_registers_form_components(): void
    {
        $aliases = [
            'zk-additional', 'zk-button', 'zk-checkbox', 'zk-color', 'zk-datalist',
            'zk-date', 'zk-datetime', 'zk-email', 'zk-field', 'zk-fieldset',
            'zk-file', 'zk-form', 'zk-hidden', 'zk-input', 'zk-label',
            'zk-month', 'zk-number', 'zk-password', 'zk-radio', 'zk-range',
            'zk-reset', 'zk-search', 'zk-select', 'zk-submit', 'zk-switch',
            'zk-tel', 'zk-textarea', 'zk-time', 'zk-url', 'zk-week',
        ];

        foreach ($aliases as $alias) {
            $compiled = Blade::compileString("<x-{$alias} />");
            self::assertIsString($compiled, "Component {$alias} did not compile");
        }
    }

    #[Test]
    public function it_registers_internal_component_aliases(): void
    {
        $aliases = [
            'content.link', 'content.list', 'content.msr', 'content.paragraph',
            'form.additional', 'form.button', 'form.checkbox', 'form.field',
            'form.input', 'form.label',
            'layout.container',
            'medias.image', 'medias.source', 'medias.track',
        ];

        foreach ($aliases as $alias) {
            $compiled = Blade::compileString("<x-{$alias} />");
            self::assertIsString($compiled, "Internal alias {$alias} did not compile");
        }
    }

    #[Test]
    public function it_registers_layout_components(): void
    {
        $aliases = [
            'zk-article', 'zk-aside', 'zk-breadcrumb', 'zk-column', 'zk-container',
            'zk-footer', 'zk-grid', 'zk-grid-item', 'zk-header', 'zk-main',
            'zk-nav', 'zk-pagination', 'zk-row', 'zk-section', 'zk-tabs',
            'zk-wrapper',
        ];

        foreach ($aliases as $alias) {
            $compiled = Blade::compileString("<x-{$alias} />");
            self::assertIsString($compiled, "Component {$alias} did not compile");
        }
    }

    #[Test]
    public function it_registers_media_components(): void
    {
        $aliases = [
            'zk-audio', 'zk-canvas', 'zk-figcaption', 'zk-figure', 'zk-iframe',
            'zk-image', 'zk-object', 'zk-source', 'zk-track', 'zk-video',
        ];

        foreach ($aliases as $alias) {
            $compiled = Blade::compileString("<x-{$alias} />");
            self::assertIsString($compiled, "Component {$alias} did not compile");
        }
    }

    #[Test]
    public function it_returns_fallback_when_name_is_null(): void
    {
        self::assertSame('fallback', BladeHelpers::getOldValue(null, 'fallback'));
    }

    // ============================================================
    // BladeHelpers static class
    // ============================================================

    #[Test]
    public function it_returns_old_input_from_session(): void
    {
        /** @var Store $session */
        $session = resolve('session.store');
        request()->setLaravelSession($session);
        $session->flashInput(['email' => 'old@example.com']);

        self::assertSame('old@example.com', BladeHelpers::getOldValue('email', 'fallback@example.com'));
    }

    #[Test]
    public function it_validates_mime_types(): void
    {
        self::assertTrue(BladeHelpers::isValidMimeType('image/png'));
        self::assertFalse(BladeHelpers::isValidMimeType('not-a-mime'));
    }
}
