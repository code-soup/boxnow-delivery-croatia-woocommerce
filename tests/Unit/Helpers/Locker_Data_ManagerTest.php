<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Helpers;

use CodeSoup\BoxNow\Helpers\Locker_Data_Manager;

use function CodeSoup\BoxNow\plugin;

use CodeSoup\BoxNow\Tests\Support\PluginTestReset;
use CodeSoup\BoxNow\Tests\TestCase;
use WC_Order;

class Locker_Data_ManagerTest extends TestCase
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

    public function test_delegates_to_locker_data_service(): void
    {
        Locker_Data_Manager::save_to_session([ 'locker_id' => 'L-22', 'locker_name' => 'Locker' ]);

        $this->assertSame(
            [
                'locker_id' => 'L-22',
                'locker_name' => 'Locker',
            ],
            Locker_Data_Manager::get_from_session(),
        );

        $order = new WC_Order();
        Locker_Data_Manager::save_to_order($order, [ 'locker_id' => 'L-33' ]);
        $this->assertSame('L-33', $order->get_meta('_codesoup_boxnow_locker_id', true));
    }
}
