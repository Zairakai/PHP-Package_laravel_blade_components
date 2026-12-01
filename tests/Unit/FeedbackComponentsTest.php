<?php

declare(strict_types=1);

namespace Zairakai\LaravelBladeComponents\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\Test;
use Zairakai\LaravelBladeComponents\Tests\TestCase;

final class FeedbackComponentsTest extends TestCase
{
    #[Test]
    public function the_alert_can_be_dismissed_and_hold_an_icon_and_actions(): void
    {
        $html = $this->render('<x-zk-alert :dismissible="true" close-label="Hide"><x-slot:icon>!</x-slot><x-slot:actions>Undo</x-slot>Done</x-zk-alert>');

        self::assertStringContainsString('class="alert-close" aria-label="Hide"', $html);
        self::assertStringContainsString('<span class="alert-icon">!</span>', $html);
        self::assertStringContainsString('<div class="alert-actions">Undo</div>', $html);
    }

    #[Test]
    public function the_alert_is_a_status_and_becomes_an_alert_for_warnings_and_errors(): void
    {
        $info  = $this->render('<x-zk-alert title="Heads up">Saved</x-zk-alert>');
        $error = $this->render('<x-zk-alert variant="error">Failed</x-zk-alert>');

        self::assertStringContainsString('role="status"', $info);
        self::assertStringContainsString('data-variant="info"', $info);
        self::assertStringContainsString('<p class="alert-title">Heads up</p>', $info);
        self::assertStringContainsString('<div class="alert-content">Saved</div>', $info);
        self::assertStringContainsString('role="alert"', $error);
        self::assertStringNotContainsString('alert-close', $error);
    }

    #[Test]
    public function the_banner_shows_its_parts(): void
    {
        $html = $this->render('<x-zk-banner variant="warning" :dismissible="true" dismiss-label="Close"><x-slot:icon>!</x-slot><x-slot:actions>Read</x-slot>Maintenance</x-zk-banner>');

        self::assertStringContainsString('role="alert"', $html);
        self::assertStringContainsString('data-variant="warning"', $html);
        self::assertStringContainsString('<div class="banner-content">Maintenance</div>', $html);
        self::assertStringContainsString('banner-actions', $html);
        self::assertStringContainsString('class="banner-dismiss" aria-label="Close"', $html);
    }

    #[Test]
    public function the_circular_progress_draws_the_share_with_the_aria_values(): void
    {
        $html          = $this->render('<x-zk-progress :circular="true" :value="30" :max="60" />');
        $indeterminate = $this->render('<x-zk-progress :circular="true" />');

        self::assertStringContainsString('role="progressbar"', $html);
        self::assertStringContainsString('aria-valuenow="30"', $html);
        self::assertStringContainsString('aria-valuemax="60"', $html);
        self::assertStringContainsString('stroke-dasharray="50 100"', $html);
        self::assertStringNotContainsString('aria-valuenow', $indeterminate);
        self::assertStringContainsString('stroke-dasharray="25 100"', $indeterminate);
    }

    #[Test]
    public function the_linear_progress_uses_the_native_element(): void
    {
        $html          = $this->render('<x-zk-progress :value="40" label="Upload" />');
        $indeterminate = $this->render('<x-zk-progress />');

        self::assertStringContainsString('<progress', $html);
        self::assertStringContainsString('value="40"', $html);
        self::assertStringContainsString('max="100"', $html);
        self::assertStringContainsString('aria-label="Upload"', $html);
        self::assertStringContainsString('data-indeterminate', $indeterminate);
        self::assertStringNotContainsString('value=', $indeterminate);
    }

    #[Test]
    public function the_skeleton_is_hidden_from_assistive_technology_and_can_repeat(): void
    {
        $one  = $this->render('<x-zk-skeleton width="10rem" height="1rem" />');
        $many = $this->render('<x-zk-skeleton :count="3" variant="circle" :animated="false" />');

        self::assertStringContainsString('aria-hidden="true"', $one);
        self::assertStringContainsString('style="width: 10rem; height: 1rem;"', $one);
        self::assertStringContainsString('data-animated', $one);
        self::assertStringContainsString('skeleton-group', $many);
        self::assertSame(3, substr_count($many, 'data-variant="circle"'));
        self::assertStringNotContainsString('data-animated', $many);
    }

    /**
     * A closing slot tag must be followed by a line break, or Blade reads the next word as part of the directive.
     */
    private function render(string $template): string
    {
        return Blade::render(str_replace('</x-slot>', "</x-slot>\n", $template));
    }
}
