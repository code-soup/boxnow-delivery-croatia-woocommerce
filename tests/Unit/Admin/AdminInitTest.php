<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Admin;

use CodeSoup\BoxNow\Admin\Init;

use function CodeSoup\BoxNow\plugin;

use CodeSoup\BoxNow\Tests\Support\PluginTestReset;
use CodeSoup\BoxNow\Tests\Support\WpScreenStub;
use CodeSoup\BoxNow\Tests\TestCase;
use ReflectionClass;

class AdminInitTest extends TestCase
{
    protected function tearDown(): void
    {
        unset($GLOBALS['boxnow_test_screen']);
        PluginTestReset::reset();
        parent::tearDown();
    }

    public function test_admin_enqueue_scripts_on_order_screen(): void
    {
        $plugin = plugin();
        $assets = $plugin->get('assets');
        $ref = new ReflectionClass($assets);
        $prop = $ref->getProperty('manifest');
        $prop->setAccessible(true);
        $prop->setValue($assets, [ 'runtime.js' => 'runtime.js', 'admin.js' => 'admin.js' ]);

        $GLOBALS['boxnow_test_screen'] = new WpScreenStub('shop_order');

        $admin = new Init();
        $admin->init();
        $admin->admin_enqueue_scripts();

        $this->addToAssertionCount(1);
    }
}
