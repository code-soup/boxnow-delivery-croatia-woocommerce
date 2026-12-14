<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Services;

use CodeSoup\BoxNow\Constants\Meta_Keys;
use CodeSoup\BoxNow\Constants\Shipping_Method_Ids;
use CodeSoup\BoxNow\Services\Order_Service;
use CodeSoup\BoxNow\Tests\TestCase;
use WC_Order;

class Order_ServiceTest extends TestCase
{
    private Order_Service $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new Order_Service();
    }

    public function test_is_box_now_order_and_selected(): void
    {
        $order = new WC_Order();
        $order->set_shipping_method_id(Shipping_Method_Ids::CURRENT);

        $this->assertTrue($this->service->is_box_now_order($order));

        WC()->session->set('chosen_shipping_methods', [ 'flat_rate' ]);
        $this->assertFalse($this->service->is_box_now_selected());

        WC()->session->set('chosen_shipping_methods', [ Shipping_Method_Ids::CURRENT . ':3' ]);
        $this->assertTrue($this->service->is_box_now_selected());
    }

    public function test_get_parcel_ids_merges_array_json_and_single_meta(): void
    {
        $order = new WC_Order();
        $order->update_meta_data(Meta_Keys::PARCEL_IDS, [ 'p1', 'p2' ]);
        $order->update_meta_data(Meta_Keys::PARCEL_ID, 'p3');

        $this->assertSame([ 'p1', 'p2', 'p3' ], $this->service->get_parcel_ids($order));

        $json_order = new WC_Order();
        $json_order->update_meta_data(Meta_Keys::PARCEL_IDS, wp_json_encode([ 'j1' ]));
        $this->assertSame([ 'j1' ], $this->service->get_parcel_ids($json_order));
    }

    public function test_remove_parcel_ids_updates_meta_or_clears_all(): void
    {
        $order = new WC_Order();
        $order->update_meta_data(Meta_Keys::PARCEL_IDS, [ 'a', 'b' ]);
        $order->update_meta_data(Meta_Keys::PARCEL_ID, 'a');
        $order->update_meta_data(Meta_Keys::VOUCHERS_CREATED, 1);

        $remaining = $this->service->remove_parcel_ids($order, [ 'a' ]);
        $this->assertSame([ 'b' ], $remaining);
        $this->assertSame([ 'b' ], $order->get_meta(Meta_Keys::PARCEL_IDS, true));

        $empty_order = new WC_Order();
        $empty_order->update_meta_data(Meta_Keys::PARCEL_IDS, [ 'only' ]);
        $empty_order->update_meta_data(Meta_Keys::PARCEL_ID, 'only');
        $this->service->remove_parcel_ids($empty_order, [ 'only' ]);
        $this->assertSame('', $empty_order->get_meta(Meta_Keys::PARCEL_IDS, true));
    }
}
