<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Core;

use Brain\Monkey\Functions;
use CodeSoup\BoxNow\Core\Assets;
use CodeSoup\BoxNow\Core\Plugin;

use function CodeSoup\BoxNow\plugin;

use CodeSoup\BoxNow\Tests\Support\PluginTestReset;
use CodeSoup\BoxNow\Tests\TestCase;
use ReflectionClass;

class AssetsTest extends TestCase
{
    protected function tearDown(): void
    {
        PluginTestReset::reset();
        parent::tearDown();
    }

    public function test_get_asset_url_uses_manifest_mapping(): void
    {
        plugin();
        /** @var Assets $assets */
        $assets = plugin()->get('assets');

        $ref = new ReflectionClass($assets);
        $prop = $ref->getProperty('manifest');
        $prop->setAccessible(true);
        $prop->setValue($assets, [ 'checkout.js' => 'checkout.abc123.js' ]);

        $url = $assets->get_asset_url('checkout.js');

        $this->assertStringContainsString('dist/checkout.abc123.js', $url);
        $this->assertTrue($assets->asset_exists('checkout.js'));
    }

    public function test_manifest_uses_transient_in_production(): void
    {
        PluginTestReset::reset();
        $root = dirname(__DIR__, 3);
        $plugin_file = $root . '/run.php';
        PluginTestReset::set_plugin(
            Plugin::instance(
                $plugin_file,
                [
                    'MIN_WP_VERSION' => '6.0',
                    'MIN_PHP_VERSION' => '8.1',
                    'PLUGIN_PREFIX' => 'csbxwoo',
                    'PLUGIN_VERSION' => '1.1.0',
                    'ENVIRONMENT' => 'production',
                ],
            ),
        );

        Functions\expect('get_transient')->once()->andReturn([ 'admin.js' => 'admin.prod.js' ]);

        $assets = plugin()->get('assets');
        $this->assertStringContainsString('admin.prod.js', $assets->get_asset_url('admin.js'));
    }
}
