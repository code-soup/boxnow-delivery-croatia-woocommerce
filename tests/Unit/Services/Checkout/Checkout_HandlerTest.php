<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Services\Checkout;

use Brain\Monkey\Functions;
use CodeSoup\BoxNow\Constants\Option_Keys;
use CodeSoup\BoxNow\Core\Hooker;
use CodeSoup\BoxNow\Helpers\Locker_Data_Manager;

use function CodeSoup\BoxNow\plugin;

use CodeSoup\BoxNow\Services\Checkout\Checkout_Handler;
use CodeSoup\BoxNow\Tests\Support\JsonExitException;
use CodeSoup\BoxNow\Tests\Support\PluginTestReset;
use CodeSoup\BoxNow\Tests\TestCase;
use WC_Order;

class Checkout_HandlerTest extends TestCase
{
    private Checkout_Handler $handler;

    protected function setUp(): void
    {
        parent::setUp();
        Functions\when('get_option')->justReturn('');
        $this->bootPluginWithServices();
        $this->handler = new Checkout_Handler(new Hooker());
    }

    protected function tearDown(): void
    {
        unset($GLOBALS['boxnow_test_order']);
        PluginTestReset::reset();
        parent::tearDown();
    }

    public function test_add_hidden_fields_adds_locker_inputs(): void
    {
        $fields = $this->handler->add_hidden_fields([ 'order' => [] ]);

        $this->assertArrayHasKey('boxnow_locker_id', $fields['order']);
        $this->assertSame('hidden', $fields['order']['boxnow_locker_id']['type']);
    }

    public function test_ajax_save_locker_returns_json_success(): void
    {
        $_POST = [
            'locker_data' => wp_json_encode(
                [
                    'locker_id' => 'L-100',
                    'name' => 'Locker',
                ],
            ),
            'nonce' => 'test',
        ];

        try {
            $this->handler->ajax_save_locker();
            $this->fail('Expected JsonExitException');
        } catch (JsonExitException $e) {
            $this->assertSame('success', $e->status);
            $this->assertSame('L-100', $e->data['locker_id']);
        }
    }

    public function test_save_locker_data_from_post_for_boxnow_order(): void
    {
        $order = new WC_Order();
        $order->set_shipping_method_id(\CodeSoup\BoxNow\Constants\Shipping_Method_Ids::CURRENT);

        $GLOBALS['boxnow_test_order'] = $order;

        $_POST = [
            'boxnow_locker_id' => 'L55',
            'boxnow_locker_name' => 'Center',
            'shipping_city' => 'Zagreb',
        ];

        $this->handler->save_locker_data(99);
        $this->assertSame('L55', $order->get_meta('_codesoup_boxnow_locker_id', true));
    }

    public function test_ajax_clear_locker_returns_success(): void
    {
        Locker_Data_Manager::save_to_session([ 'locker_id' => 'X' ]);

        try {
            $this->handler->ajax_clear_locker();
            $this->fail('Expected JsonExitException');
        } catch (JsonExitException $e) {
            $this->assertSame('success', $e->status);
        }
    }

    public function test_render_locker_button_outputs_when_position_is_after_shipping(): void
    {
        Functions\when('get_option')->alias(
            function (string $key, $default = '') {
                if (Option_Keys::BUTTON_POSITION === $key) {
                    return 'after_shipping';
                }
                if (Option_Keys::BUTTON_TEXT === $key) {
                    return 'Pick locker';
                }
                if (Option_Keys::BUTTON_COLOR === $key) {
                    return '#654321';
                }

                return $default;
            },
        );

        ob_start();
        $this->handler->render_locker_button();
        $html = (string) ob_get_clean();

        $this->assertStringContainsString('box-now-delivery-button', $html);
        $this->assertStringContainsString('Pick locker', $html);
    }

    private function bootPluginWithServices(): void
    {
        plugin();
    }
}
