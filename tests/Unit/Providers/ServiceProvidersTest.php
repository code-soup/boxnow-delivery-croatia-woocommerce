<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Providers;

use CodeSoup\BoxNow\Core\Container;
use CodeSoup\BoxNow\Core\Hooker;
use CodeSoup\BoxNow\Providers\AdminServiceProvider;
use CodeSoup\BoxNow\Providers\AjaxServiceProvider;
use CodeSoup\BoxNow\Providers\APIServiceProvider;
use CodeSoup\BoxNow\Providers\CheckoutServiceProvider;
use CodeSoup\BoxNow\Providers\EmailServiceProvider;
use CodeSoup\BoxNow\Providers\FrontendServiceProvider;
use CodeSoup\BoxNow\Providers\OrdersServiceProvider;
use CodeSoup\BoxNow\Providers\ShippingServiceProvider;
use CodeSoup\BoxNow\Providers\ShortcodeServiceProvider;
use CodeSoup\BoxNow\Services\Error_Handler;
use CodeSoup\BoxNow\Services\Locker_Data_Service;
use CodeSoup\BoxNow\Services\Order_Service;
use CodeSoup\BoxNow\Services\Settings_Service;
use CodeSoup\BoxNow\Tests\TestCase;

class ServiceProvidersTest extends TestCase
{
    private Container $container;

    protected function setUp(): void
    {
        parent::setUp();

        $this->container = new Container();
        $this->container->singleton('hooker', Hooker::class);
        $this->container->singleton('settings', Settings_Service::class);
        $this->container->singleton('error_handler', Error_Handler::class);
        $this->container->singleton('locker_data', Locker_Data_Service::class);
        $this->container->singleton('order_service', Order_Service::class);
    }

    public function test_remaining_providers_register_core_services(): void
    {
        (new AdminServiceProvider($this->container))->register();
        (new FrontendServiceProvider($this->container))->register();
        (new AjaxServiceProvider($this->container))->register();
        (new EmailServiceProvider($this->container))->register();

        $this->assertTrue($this->container->has('admin'));
        $this->assertTrue($this->container->has('frontend'));
        $this->assertTrue($this->container->has('order_ajax_handler'));
        $this->assertTrue($this->container->has('email_handler'));
    }

    public function test_api_provider_registers_services(): void
    {
        (new APIServiceProvider($this->container))->register();

        $this->assertTrue($this->container->has('auth_service'));
        $this->assertInstanceOf(
            \CodeSoup\BoxNow\Services\API\Delivery_Request_Service::class,
            $this->container->get('delivery_service'),
        );
    }

    public function test_checkout_and_shortcode_providers_register_handlers(): void
    {
        (new CheckoutServiceProvider($this->container))->register();
        (new ShortcodeServiceProvider($this->container))->register();

        $this->assertInstanceOf(
            \CodeSoup\BoxNow\Services\Checkout\Checkout_Handler::class,
            $this->container->get('checkout_handler'),
        );
        $this->assertInstanceOf(
            \CodeSoup\BoxNow\Services\Shortcodes\Shortcode_Handler::class,
            $this->container->get('shortcode_handler'),
        );
    }

    public function test_shipping_provider_registers_method_filter(): void
    {
        $provider = new ShippingServiceProvider($this->container);
        $methods = $provider->register_shipping_method([]);
        $this->assertArrayHasKey('codesoup_box_now_delivery', $methods);
    }

    public function test_shipping_and_orders_providers_register_dependencies(): void
    {
        (new APIServiceProvider($this->container))->register();
        (new ShippingServiceProvider($this->container))->register();
        (new OrdersServiceProvider($this->container))->register();
        (new EmailServiceProvider($this->container))->register();

        $this->assertTrue($this->container->has('shipping_method'));
        $this->assertInstanceOf(
            \CodeSoup\BoxNow\Services\Orders\Order_Handler::class,
            $this->container->get('order_handler'),
        );
    }
}
