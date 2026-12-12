<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Core;

use Brain\Monkey\Functions;

use function CodeSoup\BoxNow\plugin;

use CodeSoup\BoxNow\Tests\Support\PluginTestReset;
use CodeSoup\BoxNow\Tests\TestCase;

class PluginRunTest extends TestCase
{
    protected function tearDown(): void
    {
        PluginTestReset::reset();
        parent::tearDown();
    }

    public function test_run_boots_providers_and_registers_hooks(): void
    {
        Functions\when('is_admin')->justReturn(true);

        $plugin = plugin();
        $plugin->run();

        $this->assertInstanceOf(\CodeSoup\BoxNow\Core\Hooker::class, $plugin->get('hooker'));
        $this->assertTrue($plugin->get('hooker') instanceof \CodeSoup\BoxNow\Core\Hooker);
    }
}
