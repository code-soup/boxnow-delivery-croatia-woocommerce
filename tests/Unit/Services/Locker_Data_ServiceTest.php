<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Services;

use CodeSoup\BoxNow\Constants\Meta_Keys;
use CodeSoup\BoxNow\Services\Locker_Data_Service;
use CodeSoup\BoxNow\Tests\TestCase;
use WC_Order;

class Locker_Data_ServiceTest extends TestCase
{
    private Locker_Data_Service $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new Locker_Data_Service();
    }

    public function test_session_round_trip_prefers_consolidated_data(): void
    {
        $this->service->save_to_session(
            [
                'locker_id' => 'L1',
                'locker_name' => 'Locker One',
            ],
        );

        $this->assertSame(
            [
                'locker_id' => 'L1',
                'locker_name' => 'Locker One',
            ],
            $this->service->get_from_session(),
        );

        $this->service->clear_session();
        WC()->session->set('boxnow_locker_data', null);
        WC()->session->set('boxnow_locker_id', 'L2');
        WC()->session->set('boxnow_locker_name', 'Locker Two');

        $this->assertSame(
            [
                'locker_id' => 'L2',
                'locker_name' => 'Locker Two',
            ],
            $this->service->get_from_session(),
        );
    }

    public function test_save_to_order_and_sanitize_post_data(): void
    {
        $order = new WC_Order();
        $this->service->save_to_order(
            $order,
            [
                'locker_id' => 'L9',
                'locker_address' => 'Main St',
            ],
        );

        $this->assertSame('L9', $order->get_meta(Meta_Keys::LOCKER_ID, true));
        $this->assertSame('Main St', $order->get_meta(Meta_Keys::LOCKER_ADDRESS, true));

        $sanitized = $this->service->sanitize_post_data(
            [
                'name' => 'Central',
                'addressLine1' => 'Street 1',
                'postalCode' => '10000',
            ],
        );

        $this->assertSame('Central', $sanitized['locker_name']);
        $this->assertSame('Street 1', $sanitized['locker_address']);
        $this->assertSame('10000', $sanitized['locker_postcode']);
    }
}
