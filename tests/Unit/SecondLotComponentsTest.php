<?php

declare(strict_types=1);

namespace Zairakai\LaravelBladeComponents\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use PHPUnit\Framework\Attributes\Test;
use Zairakai\LaravelBladeComponents\Tests\TestCase;

final class SecondLotComponentsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        View::share('errors', new ViewErrorBag);
    }

    #[Test]
    public function the_carousel_is_a_labelled_region_of_slides(): void
    {
        $html = $this->render('<x-zk-carousel label="Photos"><x-zk-carousel-slide label="1 of 2">A</x-zk-carousel-slide><x-zk-carousel-slide>B</x-zk-carousel-slide></x-zk-carousel>');

        self::assertStringContainsString('role="region"', $html);
        self::assertStringContainsString('aria-roledescription="carousel"', $html);
        self::assertStringContainsString('aria-label="Photos"', $html);
        self::assertStringContainsString('tabindex="0"', $html);
        self::assertSame(2, substr_count($html, 'aria-roledescription="slide"'));
        self::assertSame(1, substr_count($html, 'aria-label="1 of 2"'));
    }

    #[Test]
    public function the_copy_button_has_its_data_attributes_and_asks_for_the_copy_script(): void
    {
        $text   = $this->render('<x-zk-copy-button text="npm i x" />');
        $target = $this->render('<x-zk-copy-button target="#cmd" label="Copy command" />');
        $custom = $this->render('<x-zk-copy-button text="x">Duplicate</x-zk-copy-button>');
        $script = $this->render('<x-zk-scripts nonce="abc123" />');

        self::assertStringContainsString('data-zk-copy="npm i x"', $text);
        self::assertStringContainsString('>Copy</button>', $text);
        self::assertStringContainsString('data-zk-copy="#cmd"', $target);
        self::assertStringContainsString('>Copy command</button>', $target);
        self::assertStringContainsString('>Duplicate</button>', $custom);
        self::assertStringContainsString('<script nonce="abc123">', $script);
        self::assertStringContainsString('data-zk-copy', $script);
        self::assertStringNotContainsString('data-zk-dismiss', $script);
    }

    /**
     * A closing slot tag must be followed by a line break, or Blade reads the next word as part of the directive.
     * The white space is collapsed: the conditional attributes leave spaces that do not matter.
     */
    private function render(string $template): string
    {
        $html = Blade::render(str_replace('</x-slot>', "</x-slot>\n", $template));

        return str_replace(' >', '>', (string) preg_replace('/\s+/', ' ', $html));
    }
}
