<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Services\Shipping;

use CodeSoup\BoxNow\Services\Shipping\Pay_At_Locker_Gateway;
use CodeSoup\BoxNow\Tests\TestCase;
use WC_Order;

class Pay_At_Locker_GatewayTest extends TestCase
{
    public function test_process_payment_marks_order_paid(): void
    {
        $order = new WC_Order();
        $order->set_id(501);
        $GLOBALS['boxnow_test_order'] = $order;

        $gateway = new Pay_At_Locker_Gateway('Pay at locker');
        $result = $gateway->process_payment(501);

        $this->assertSame('success', $result['result']);
        $this->assertStringContainsString('order-received', $result['redirect']);
        unset($GLOBALS['boxnow_test_order']);
    }
}
