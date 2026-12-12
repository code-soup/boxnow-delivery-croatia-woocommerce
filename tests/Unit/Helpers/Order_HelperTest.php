<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Helpers;

use CodeSoup\BoxNow\Constants\Shipping_Method_Ids;
use CodeSoup\BoxNow\Helpers\Order_Helper;

use function CodeSoup\BoxNow\plugin;

use CodeSoup\BoxNow\Tests\Support\PluginTestReset;
use CodeSoup\BoxNow\Tests\TestCase;
use WC_Order;

class Order_HelperTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        plugin();
    }

    protected function tearDown(): void
    {
        PluginTestReset::reset();
        parent::tearDown();
    }

    public function test_delegates_to_order_service(): void
    {
        $order = new WC_Order();
        $order->set_shipping_method_id(Shipping_Method_Ids::CURRENT);

        $this->assertTrue(Order_Helper::is_box_now_order($order));

        WC()->session->set('chosen_shipping_methods', [ Shipping_Method_Ids::CURRENT ]);
        $this->assertTrue(Order_Helper::is_box_now_selected());
    }
}
