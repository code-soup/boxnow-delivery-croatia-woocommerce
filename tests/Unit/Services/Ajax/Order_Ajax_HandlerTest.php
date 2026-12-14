<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Services\Ajax;

use CodeSoup\BoxNow\Core\Hooker;

use function CodeSoup\BoxNow\plugin;

use CodeSoup\BoxNow\Services\Ajax\Order_AJAX_Handler;
use CodeSoup\BoxNow\Services\API\Delivery_Request_Service;
use CodeSoup\BoxNow\Services\API\Parcel_Service;
use CodeSoup\BoxNow\Services\Order_Service;
use CodeSoup\BoxNow\Tests\Support\JsonExitException;
use CodeSoup\BoxNow\Tests\Support\PluginTestReset;
use CodeSoup\BoxNow\Tests\TestCase;
use WC_Order;
use WC_Order_Item;

class Order_Ajax_HandlerTest extends TestCase
{
    private Order_AJAX_Handler $handler;

    protected function setUp(): void
    {
        parent::setUp();
        plugin();

        $this->handler = new Order_AJAX_Handler(
            new Hooker(),
            $this->createMock(Delivery_Request_Service::class),
            $this->createMock(Parcel_Service::class),
            new Order_Service(),
        );
    }

    protected function tearDown(): void
    {
        PluginTestReset::reset();
        $_POST = [];
        parent::tearDown();
    }

    public function test_ajax_create_vouchers_rejects_missing_nonce(): void
    {
        $_POST = [];

        try {
            $this->handler->ajax_create_box_now_vouchers();
            $this->fail('Expected JsonExitException');
        } catch (JsonExitException $e) {
            $this->assertSame('error', $e->status);
        }
    }

    public function test_ajax_create_vouchers_rejects_invalid_order_id(): void
    {
        $_POST = [
            'nonce' => 'valid-test-nonce',
            'order_id' => 0,
        ];

        try {
            $this->handler->ajax_create_box_now_vouchers();
            $this->fail('Expected JsonExitException');
        } catch (JsonExitException $e) {
            $this->assertSame('error', $e->status);
        }
    }

    public function test_ajax_create_vouchers_rejects_invalid_quantity(): void
    {
        $order = new WC_Order();
        $order->set_shipping_method_id(\CodeSoup\BoxNow\Constants\Shipping_Method_Ids::CURRENT);
        $order->set_items([ new WC_Order_Item(1) ]);
        $GLOBALS['boxnow_test_order'] = $order;

        $_POST = [
            'nonce' => 'valid-test-nonce',
            'order_id' => 9,
            'voucher_quantity' => 5,
        ];

        try {
            $this->handler->ajax_create_box_now_vouchers();
            $this->fail('Expected JsonExitException');
        } catch (JsonExitException $e) {
            $this->assertSame('error', $e->status);
        }
    }

    public function test_ajax_create_vouchers_rejects_non_boxnow_order(): void
    {
        $order = new WC_Order();
        $GLOBALS['boxnow_test_order'] = $order;

        $_POST = [
            'nonce' => 'valid-test-nonce',
            'order_id' => 15,
            'voucher_quantity' => 1,
        ];

        try {
            $this->handler->ajax_create_box_now_vouchers();
            $this->fail('Expected JsonExitException');
        } catch (JsonExitException $e) {
            $this->assertSame('error', $e->status);
        }
    }
}
