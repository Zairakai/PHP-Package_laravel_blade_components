<?php

declare(strict_types=1);

namespace Zairakai\LaravelBladeComponents\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\Test;
use Zairakai\LaravelBladeComponents\Tests\TestCase;

final class DisplayComponentsTest extends TestCase
{
    #[Test]
    public function the_accordion_items_use_details_with_a_shared_name_for_the_exclusive_mode(): void
    {
        $html = $this->render('<x-zk-accordion><x-zk-accordion-item title="One" name="faq" :open="true">A</x-zk-accordion-item><x-zk-accordion-item title="Two" name="faq" :disabled="true" :level="4">B</x-zk-accordion-item></x-zk-accordion>');

        self::assertStringContainsString('class="accordion"', $html);
        self::assertSame(2, substr_count($html, 'name="faq"'));
        self::assertSame(1, substr_count($html, ' open'));
        self::assertStringContainsString('<h3 class="accordion-header">One</h3>', $html);
        self::assertStringContainsString('<h4 class="accordion-header">Two</h4>', $html);
        self::assertStringContainsString('data-disabled', $html);
        self::assertStringContainsString('aria-disabled="true"', $html);
        self::assertStringContainsString('<div class="accordion-panel">A</div>', $html);
    }

    #[Test]
    public function the_avatar_shows_the_image_the_initials_or_the_slot(): void
    {
        $image    = $this->render('<x-zk-avatar src="/a.png" name="Ada Lovelace" />');
        $initials = $this->render('<x-zk-avatar name="ada lovelace byron" />');
        $slot     = $this->render('<x-zk-avatar alt="Guest">?</x-zk-avatar>');

        self::assertStringContainsString('<img src="/a.png" alt="" loading="lazy">', $image);
        self::assertStringContainsString('role="img"', $image);
        self::assertStringContainsString('aria-label="Ada Lovelace"', $image);
        self::assertStringContainsString('<span aria-hidden="true">AL</span>', $initials);
        self::assertStringContainsString('aria-label="Guest"', $slot);
        self::assertStringContainsString('?', $slot);
        self::assertStringContainsString('data-shape="circle"', $slot);
    }

    #[Test]
    public function the_badge_exposes_its_variant_size_and_dot(): void
    {
        $html = $this->render('<x-zk-badge variant="success" size="small" :dot="true">New</x-zk-badge>');

        self::assertStringContainsString('class="badge"', $html);
        self::assertStringContainsString('data-variant="success"', $html);
        self::assertStringContainsString('data-size="small"', $html);
        self::assertStringContainsString('data-dot', $html);
        self::assertStringContainsString('>New</span>', $html);
    }

    #[Test]
    public function the_card_has_its_class_hooks_and_the_optional_parts(): void
    {
        $html = $this->render('<x-zk-card title="Title" class="extra"><x-slot:footer>Foot</x-slot>Body</x-zk-card>');

        self::assertStringContainsString('class="card extra"', $html);
        self::assertStringContainsString('<header class="card-header">Title</header>', $html);
        self::assertStringContainsString('<div class="card-body">Body</div>', $html);
        self::assertStringContainsString('<footer class="card-footer">Foot</footer>', $html);
    }

    #[Test]
    public function the_card_leaves_out_the_header_and_the_footer_when_empty_and_can_be_another_element(): void
    {
        $html = $this->render('<x-zk-card as="article">Body</x-zk-card>');

        self::assertStringStartsWith('<article', $html);
        self::assertStringNotContainsString('card-header', $html);
        self::assertStringNotContainsString('card-footer', $html);
    }

    #[Test]
    public function the_chip_shows_its_icon_state_and_remove_button(): void
    {
        $html  = $this->render('<x-zk-chip variant="info" :selected="true" :removable="true" remove-label="Delete"><x-slot:icon>i</x-slot>Tag</x-zk-chip>');
        $plain = $this->render('<x-zk-chip :disabled="true" :removable="true">Tag</x-zk-chip>');

        self::assertStringContainsString('data-variant="info"', $html);
        self::assertStringContainsString('data-selected', $html);
        self::assertStringContainsString('<span class="chip-icon" aria-hidden="true">i</span>', $html);
        self::assertStringContainsString('aria-label="Delete"', $html);
        self::assertStringContainsString('data-disabled', $plain);
        self::assertMatchesRegularExpression('/chip-remove" aria-label="Remove"\s+disabled/', $plain);
    }

    #[Test]
    public function the_divider_is_a_rule_unless_it_has_a_label_or_is_vertical(): void
    {
        $rule     = $this->render('<x-zk-divider />');
        $label    = $this->render('<x-zk-divider>or</x-zk-divider>');
        $vertical = $this->render('<x-zk-divider orientation="vertical" />');

        self::assertStringStartsWith('<hr', $rule);
        self::assertStringContainsString('role="separator"', $label);
        self::assertStringContainsString('<span class="divider-label">or</span>', $label);
        self::assertStringContainsString('aria-orientation="vertical"', $vertical);
        self::assertStringContainsString('data-orientation="vertical"', $vertical);
    }

    #[Test]
    public function the_empty_state_shows_what_it_is_given(): void
    {
        $html = $this->render('<x-zk-empty-state title="Nothing yet" description="Add one."><x-slot:icon>o</x-slot><x-slot:actions><a href="/new">New</a></x-slot></x-zk-empty-state>');
        $bare = $this->render('<x-zk-empty-state />');

        self::assertStringContainsString('<p class="empty-state-title">Nothing yet</p>', $html);
        self::assertStringContainsString('<p class="empty-state-description">Add one.</p>', $html);
        self::assertStringContainsString('empty-state-icon', $html);
        self::assertStringContainsString('empty-state-actions', $html);
        self::assertStringNotContainsString('empty-state-title', $bare);
        self::assertStringNotContainsString('empty-state-description', $bare);
    }

    #[Test]
    public function the_stat_shows_the_direction_and_the_sentiment_of_a_change(): void
    {
        $up   = $this->render('<x-zk-stat label="Visits" value="1.2K" :change="12" />');
        $down = $this->render('<x-zk-stat label="Errors" :change="-3" sentiment="positive">42</x-zk-stat>');
        $none = $this->render('<x-zk-stat label="Users" value="9" />');

        self::assertStringContainsString('<dt class="stat-label">Visits</dt>', $up);
        self::assertStringContainsString('<dd class="stat-value">1.2K</dd>', $up);
        self::assertStringContainsString('data-direction="up" data-sentiment="positive"', $up);
        self::assertStringContainsString('+12%', $up);
        self::assertStringContainsString('data-direction="down" data-sentiment="positive"', $down);
        self::assertStringContainsString('<dd class="stat-value">42</dd>', $down);
        self::assertStringNotContainsString('stat-change', $none);
    }

    /**
     * A closing slot tag must be followed by a line break, or Blade reads the next word as part of the directive.
     */
    private function render(string $template): string
    {
        return Blade::render(str_replace('</x-slot>', "</x-slot>\n", $template));
    }
}
