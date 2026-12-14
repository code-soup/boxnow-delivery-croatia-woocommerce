<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Core;

use Brain\Monkey\Functions;

use function CodeSoup\BoxNow\plugin;

use CodeSoup\BoxNow\Tests\Support\PluginTestReset;
use CodeSoup\BoxNow\Tests\TestCase;
use ReflectionClass;

class PluginTest extends TestCase
{
    protected function tearDown(): void
    {
        PluginTestReset::reset();
        parent::tearDown();
    }

    public function test_exposes_config_and_core_services(): void
    {
        $plugin = plugin();

        $this->assertIsArray($plugin->get_config());
        $this->assertSame('1.1.0', $plugin->get_config('plugin_version'));
        $this->assertInstanceOf(\CodeSoup\BoxNow\Services\Settings_Service::class, $plugin->get('settings'));
        $this->assertSame('fallback', $plugin->get_config('missing_key', 'fallback'));
    }

    public function test_render_error_notice_outputs_message(): void
    {
        PluginTestReset::reset();
        Functions\when('get_bloginfo')->justReturn('5.0');

        $plugin = plugin();
        $ref = new ReflectionClass($plugin);
        $run = $ref->getMethod('run');
        $run->setAccessible(true);
        $run->invoke($plugin);

        ob_start();
        $plugin->render_error_notice();
        $html = (string) ob_get_clean();

        $this->assertStringContainsString('notice-error', $html);
        $this->assertStringContainsString('Minimum WordPress version required', $html);
    }
}
