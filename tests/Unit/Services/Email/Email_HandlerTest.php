<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Services\Email;

use CodeSoup\BoxNow\Constants\Meta_Keys;
use CodeSoup\BoxNow\Constants\Shipping_Method_Ids;
use CodeSoup\BoxNow\Core\Hooker;

use function CodeSoup\BoxNow\plugin;

use CodeSoup\BoxNow\Services\Email\Email_Handler;
use CodeSoup\BoxNow\Tests\Support\PluginTestReset;
use CodeSoup\BoxNow\Tests\TestCase;
use stdClass;
use WC_Order;

class Email_HandlerTest extends TestCase
{
    private Email_Handler $handler;

    protected function setUp(): void
    {
        parent::setUp();
        plugin();
        $this->handler = new Email_Handler(new Hooker());
    }

    protected function tearDown(): void
    {
        PluginTestReset::reset();
        parent::tearDown();
    }

    public function test_add_locker_details_renders_html_and_plain_text(): void
    {
        $order = new WC_Order();
        $order->set_shipping_method_id(Shipping_Method_Ids::CURRENT);
        $order->update_meta_data(Meta_Keys::LOCKER_ID, 'L-9');
        $order->update_meta_data(Meta_Keys::LOCKER_NAME, 'Center');
        $order->update_meta_data(Meta_Keys::LOCKER_ADDRESS, 'Main 1');
        $order->update_meta_data(Meta_Keys::LOCKER_CITY, 'Zagreb');
        $order->update_meta_data(Meta_Keys::LOCKER_POSTCODE, '10000');

        ob_start();
        $this->handler->add_locker_details_to_email($order, false, false, new stdClass());
        $html = (string) ob_get_clean();
        $this->assertStringContainsString('BoxNow Locker Details', $html);

        ob_start();
        $this->handler->add_locker_details_to_email($order, false, true, new stdClass());
        $plain = (string) ob_get_clean();
        $this->assertStringContainsString('BOXNOW LOCKER DETAILS', $plain);
    }

    public function test_add_locker_details_to_thank_you_page_renders_for_boxnow_order(): void
    {
        $order = new WC_Order();
        $order->set_shipping_method_id(Shipping_Method_Ids::CURRENT);
        $order->update_meta_data(Meta_Keys::LOCKER_ID, 'L-1');
        $order->update_meta_data(Meta_Keys::LOCKER_NAME, 'Locker');

        ob_start();
        $this->handler->add_locker_details_to_thank_you_page($order);
        $html = (string) ob_get_clean();
        $this->assertStringContainsString('Locker', $html);
    }
}
