<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Services\Shipping;

use Brain\Monkey\Functions;
use CodeSoup\BoxNow\Constants\Option_Keys;
use CodeSoup\BoxNow\Constants\Shipping_Method_Ids;
use CodeSoup\BoxNow\Core\Hooker;

use function CodeSoup\BoxNow\plugin;

use CodeSoup\BoxNow\Services\Shipping\Payment_Gateway_Handler;
use CodeSoup\BoxNow\Tests\Support\PluginTestReset;
use CodeSoup\BoxNow\Tests\TestCase;
use stdClass;

class Payment_Gateway_HandlerTest extends TestCase
{
    private Payment_Gateway_Handler $handler;

    protected function setUp(): void
    {
        parent::setUp();
        plugin();
        $this->handler = new Payment_Gateway_Handler(new Hooker());
    }

    protected function tearDown(): void
    {
        PluginTestReset::reset();
        parent::tearDown();
    }

    public function test_filter_payment_gateways_adds_pay_at_locker_when_enabled(): void
    {
        WC()->session->set('chosen_shipping_methods', [ Shipping_Method_Ids::CURRENT ]);

        Functions\when('get_option')->alias(
            function (string $key, $default = '') {
                if (Option_Keys::ENABLE_PAY_AT_LOCKER === $key) {
                    return 'yes';
                }
                if (Option_Keys::PAY_AT_LOCKER_TITLE === $key) {
                    return 'Pay at locker';
                }

                return $default;
            },
        );

        $gateways = $this->handler->filter_payment_gateways([ 'cod' => new stdClass() ]);
        $this->assertArrayHasKey('boxnow_pay_at_locker', $gateways);
    }

    public function test_modify_cod_description_returns_default_when_not_cod(): void
    {
        $this->assertSame('default', $this->handler->modify_cod_description('default', 'bacs'));
    }
}
