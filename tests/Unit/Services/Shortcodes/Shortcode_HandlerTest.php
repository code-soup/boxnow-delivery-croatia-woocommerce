<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Services\Shortcodes;

use Brain\Monkey\Functions;
use CodeSoup\BoxNow\Core\Hooker;
use CodeSoup\BoxNow\Services\Shortcodes\Shortcode_Handler;
use CodeSoup\BoxNow\Tests\TestCase;

class Shortcode_HandlerTest extends TestCase
{
    public function test_init_registers_shortcodes_without_error(): void
    {
        $handler = new Shortcode_Handler(new Hooker());
        $handler->register_shortcodes();
        $this->addToAssertionCount(1);
    }

    public function test_render_locker_button_includes_expected_markup(): void
    {
        Functions\when('get_option')->alias(
            function (string $key, $default = '') {
                $map = [
                    'boxnow_button_text' => 'Choose locker',
                    'boxnow_button_description' => 'Pick a nearby locker',
                    'boxnow_button_color' => '#123456',
                ];

                return $map[ $key ] ?? $default;
            },
        );

        $handler = new Shortcode_Handler(new Hooker());
        $html = $handler->render_locker_button(
            [
                'text' => 'Custom',
                'show_method_name' => 'no',
                'auto_select' => 'yes',
            ],
        );

        $this->assertStringContainsString('box-now-delivery-button', $html);
        $this->assertStringContainsString('Custom', $html);
        $this->assertStringContainsString('boxnow-button-description', $html);
    }

    public function test_render_embedded_map_outputs_container(): void
    {
        $handler = new Shortcode_Handler(new Hooker());
        $html = $handler->render_embedded_map([ 'height' => '300px', 'width' => '80%' ]);

        $this->assertStringContainsString('box-now-delivery-embedded-map-container', $html);
        $this->assertStringContainsString('height: 300px', $html);
    }
}
