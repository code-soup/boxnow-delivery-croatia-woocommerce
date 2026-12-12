<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Services\Orders;

use CodeSoup\BoxNow\Constants\Meta_Keys;
use CodeSoup\BoxNow\Constants\Shipping_Method_Ids;
use CodeSoup\BoxNow\Core\Hooker;

use function CodeSoup\BoxNow\plugin;

use CodeSoup\BoxNow\Services\API\Delivery_Request_Service;
use CodeSoup\BoxNow\Services\API\Parcel_Service;
use CodeSoup\BoxNow\Services\Order_Service;
use CodeSoup\BoxNow\Services\Orders\Order_Handler;
use CodeSoup\BoxNow\Tests\Support\PluginTestReset;
use CodeSoup\BoxNow\Tests\TestCase;
use WC_Order;

class Order_HandlerTest extends TestCase
{
    private Order_Handler $handler;

    protected function setUp(): void
    {
        parent::setUp();
        plugin();

        $delivery = $this->createMock(Delivery_Request_Service::class);
        $parcel = $this->createMock(Parcel_Service::class);
        $this->handler = new Order_Handler(new Hooker(), $delivery, $parcel, new Order_Service());

        $this->handler_ref_delivery = $delivery;
        $this->handler_ref_parcel = $parcel;
    }

    /** @var Delivery_Request_Service&\PHPUnit\Framework\MockObject\MockObject */
    private $handler_ref_delivery;

    /** @var Parcel_Service&\PHPUnit\Framework\MockObject\MockObject */
    private $handler_ref_parcel;

    protected function tearDown(): void
    {
        unset($GLOBALS['boxnow_test_order']);
        PluginTestReset::reset();
        parent::tearDown();
    }

    public function test_handle_order_completed_skips_when_voucher_already_created(): void
    {
        $order = new WC_Order();
        $order->set_shipping_method_id(Shipping_Method_Ids::CURRENT);
        $order->update_meta_data(Meta_Keys::VOUCHER_CREATED, 'yes');
        $GLOBALS['boxnow_test_order'] = $order;

        $this->handler_ref_delivery->expects($this->never())->method('create_delivery_request');
        $this->handler->handle_order_completed(5);
    }

    public function test_handle_order_completed_creates_voucher(): void
    {
        $order = new WC_Order();
        $order->set_shipping_method_id(Shipping_Method_Ids::CURRENT);
        $GLOBALS['boxnow_test_order'] = $order;

        $this->handler_ref_delivery->method('prepare_delivery_data')->willReturn([ 'items' => [] ]);
        $this->handler_ref_delivery->method('create_delivery_request')->willReturn(
            [
                'parcels' => [
                    [ 'id' => 'P-1' ],
                ],
            ],
        );

        $this->handler->handle_order_completed(10);
        $this->assertSame('P-1', $order->get_meta(Meta_Keys::PARCEL_ID, true));
    }

    public function test_handle_order_cancellation_adds_note_when_no_parcels(): void
    {
        $order = new WC_Order();
        $order->set_shipping_method_id(Shipping_Method_Ids::CURRENT);

        $this->handler->handle_order_cancellation(3, 'processing', 'wc-boxnow-canceled', $order);
        $this->assertNotEmpty($order->get_notes());
    }

    public function test_handle_order_cancellation_cancels_parcels(): void
    {
        $order = new WC_Order();
        $order->set_shipping_method_id(Shipping_Method_Ids::CURRENT);
        $order->update_meta_data(Meta_Keys::PARCEL_IDS, [ 'P-A', 'P-B' ]);

        $this->handler_ref_parcel->method('cancel_parcel')->willReturnOnConsecutiveCalls(true, false);

        $this->handler->handle_order_cancellation(1, 'completed', 'wc-boxnow-canceled', $order);

        $this->assertSame([ 'P-B' ], $order->get_meta(Meta_Keys::PARCEL_IDS, true));
        $this->assertNotEmpty($order->get_notes());
    }

    public function test_add_cancel_button_for_completed_boxnow_order(): void
    {
        $order = new WC_Order();
        $order->set_id(77);
        $order->set_status('completed');
        $order->set_shipping_method_id(Shipping_Method_Ids::CURRENT);

        $actions = $this->handler->add_cancel_button([], $order);
        $this->assertArrayHasKey('boxnow_cancel', $actions);
    }

    public function test_register_custom_order_status_and_metabox(): void
    {
        $this->handler->register_custom_order_status();
        $this->handler->register_metaboxes();
        $this->addToAssertionCount(1);
    }
}
