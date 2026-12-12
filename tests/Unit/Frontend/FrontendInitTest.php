<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Frontend;

use function CodeSoup\BoxNow\plugin;

use CodeSoup\BoxNow\Tests\Support\PluginTestReset;
use CodeSoup\BoxNow\Tests\TestCase;
use ReflectionClass;

class FrontendInitTest extends TestCase
{
    protected function tearDown(): void
    {
        unset($GLOBALS['boxnow_is_checkout']);
        PluginTestReset::reset();
        parent::tearDown();
    }

    public function test_checkout_enqueue_runs_on_checkout_with_manifest(): void
    {
        $plugin = plugin();
        $GLOBALS['boxnow_is_checkout'] = true;
        $plugin->run();

        $assets = $plugin->get('assets');
        $ref = new ReflectionClass($assets);
        $prop = $ref->getProperty('manifest');
        $prop->setAccessible(true);
        $prop->setValue(
            $assets,
            [
                'runtime.js' => 'runtime.js',
                'vendor-libs.js' => 'vendor-libs.js',
                'checkout.css' => 'checkout.css',
                'checkout.js' => 'checkout.js',
                'checkout-blocks.js' => 'checkout-blocks.js',
            ],
        );

        $plugin->get('frontend')->wp_enqueue_scripts();
        $this->addToAssertionCount(1);
    }
}
