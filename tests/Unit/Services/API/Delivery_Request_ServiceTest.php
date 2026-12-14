<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Services\API;

use Brain\Monkey\Functions;
use CodeSoup\BoxNow\Constants\Meta_Keys;
use CodeSoup\BoxNow\Constants\Option_Keys;
use CodeSoup\BoxNow\Services\API\Authentication_Service;
use CodeSoup\BoxNow\Services\API\Delivery_Request_Service;
use CodeSoup\BoxNow\Services\Settings_Service;
use CodeSoup\BoxNow\Tests\TestCase;
use Exception;
use WC_Order;
use WC_Order_Item;
use WC_Product;

class Delivery_Request_ServiceTest extends TestCase
{
    private Delivery_Request_Service $service;

    protected function setUp(): void
    {
        parent::setUp();

        $settings = $this->createMock(Settings_Service::class);
        $settings->method('get_api_config')->willReturn(
            [
                'api_url' => 'api.example.test',
                'client_id' => 'id',
                'client_secret' => 'secret',
                'partner_id' => 'partner',
                'warehouse_id' => 'WH1',
            ],
        );
        $settings->method('get')->willReturn('api.example.test');

        $auth = $this->createMock(Authentication_Service::class);
        $auth->method('get_access_token')->willReturn('token');

        $this->service = new Delivery_Request_Service($settings, $auth);
    }

    public function test_prepare_delivery_data_uses_prepaid_mode_for_non_cod_orders(): void
    {
        Functions\when('get_option')->justReturn('');

        $order = new WC_Order();
        $order->set_payment_method('stripe');
        $order->update_meta_data(Meta_Keys::LOCKER_ID, 'L1');

        $data = $this->service->prepare_delivery_data($order);
        $this->assertSame('prepaid', $data['paymentMode']);
        $this->assertSame('0', $data['invoiceValue']);
    }

    public function test_prepare_delivery_data_normalizes_phones_and_builds_payload(): void
    {
        Functions\when('get_option')->alias(
            function (string $key, $default = '') {
                $map = [
                    Option_Keys::VOUCHER_OPTION => 'email',
                    Option_Keys::VOUCHER_EMAIL => 'shop@example.com',
                    Option_Keys::MOBILE_NUMBER => '+385911111111',
                    Option_Keys::ALLOW_RETURNS => 'yes',
                ];

                return $map[ $key ] ?? $default;
            },
        );

        $order = new WC_Order();
        $order->set_id(42);
        $order->set_payment_method('cod');
        $order->set_billing_phone('0912345678');
        $order->update_meta_data(Meta_Keys::LOCKER_ID, 'LOCKER-9');
        $order->set_items(
            [
                new WC_Order_Item(2, new WC_Product(1.5)),
            ],
        );

        $data = $this->service->prepare_delivery_data($order, 2, 2, false);

        $this->assertSame('42', $data['orderNumber']);
        $this->assertSame('cod', $data['paymentMode']);
        $this->assertFalse($data['showRecipientInformation']);
        $this->assertSame('+385912345678', $data['destination']['contactNumber']);
        $this->assertCount(2, $data['items']);
        $this->assertSame(2, $data['items'][0]['compartmentSize']);
        $this->assertSame(3.0, $data['items'][0]['weight']);
    }

    public function test_prepare_delivery_data_uses_slovenian_and_cypriot_numbers(): void
    {
        Functions\when('get_option')->justReturn('');

        $slovenian = new WC_Order();
        $slovenian->set_billing_phone('031234567');
        $slovenian->update_meta_data(Meta_Keys::LOCKER_ID, 'L1');
        $this->assertSame(
            '+38631234567',
            $this->service->prepare_delivery_data($slovenian)['destination']['contactNumber'],
        );

        $cypriot = new WC_Order();
        $cypriot->set_billing_phone('99123456');
        $cypriot->update_meta_data(Meta_Keys::LOCKER_ID, 'L2');
        $this->assertSame(
            '+35799123456',
            $this->service->prepare_delivery_data($cypriot)['destination']['contactNumber'],
        );
    }

    public function test_determine_compartment_size(): void
    {
        $this->assertSame('S', $this->service->determine_compartment_size(30, 35, 7));
        $this->assertSame('L', $this->service->determine_compartment_size(36, 35, 30));

        $this->expectException(Exception::class);
        $this->service->determine_compartment_size(100, 100, 100);
    }

    public function test_create_delivery_request_returns_null_without_token(): void
    {
        $settings = $this->createMock(Settings_Service::class);
        $auth = $this->createMock(Authentication_Service::class);
        $auth->method('get_access_token')->willReturn(null);
        $service = new Delivery_Request_Service($settings, $auth);

        $this->assertNull($service->create_delivery_request([]));
    }

    public function test_create_delivery_request_returns_decoded_body(): void
    {
        Functions\expect('wp_remote_post')->once()->andReturn(
            [
                'response' => [ 'code' => 200 ],
                'body' => wp_json_encode([ 'id' => 'req-1' ]),
            ],
        );

        $result = $this->service->create_delivery_request([ 'foo' => 'bar' ]);
        $this->assertSame([ 'id' => 'req-1' ], $result);
    }
}
