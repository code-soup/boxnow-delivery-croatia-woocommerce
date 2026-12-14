<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Services\Shipping;

use CodeSoup\BoxNow\Services\Shipping\Shipping_Method;
use CodeSoup\BoxNow\Tests\TestCase;
use WC_Product;

class Shipping_MethodTest extends TestCase
{
    public function test_calculate_shipping_adds_rate_with_free_threshold(): void
    {
        $method = new Shipping_Method(1);
        $method->title = 'BoxNow';
        $method->cost = '5';
        $method->taxable = 'no';
        $method->free_delivery_threshold = '50';

        WC()->cart->set_cart_contents_total(60);

        $method->calculate_shipping();
        $rates = $method->get_rates();

        $this->assertCount(1, $rates);
        $this->assertSame('0', $rates[0]['cost']);
    }

    public function test_calculate_shipping_skips_oversized_products(): void
    {
        $method = new Shipping_Method(2);
        $method->set_option('custom_weight', 1);
        $method->set_option('max_length', 10);
        $method->set_option('max_width', 10);
        $method->set_option('max_height', 10);

        $heavy_product = new class () extends WC_Product {
            public function get_length()
            {
                return 50;
            }
        };

        WC()->cart->set_cart_contents(
            [
                [
                    'data' => $heavy_product,
                ],
            ],
        );

        $method->calculate_shipping();
        $this->assertCount(0, $method->get_rates());
    }
}
