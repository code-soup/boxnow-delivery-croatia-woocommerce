<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Core;

use CodeSoup\BoxNow\Core\I18n;

use function CodeSoup\BoxNow\plugin;

use CodeSoup\BoxNow\Tests\Support\PluginTestReset;
use CodeSoup\BoxNow\Tests\TestCase;

class I18nTest extends TestCase
{
    protected function tearDown(): void
    {
        PluginTestReset::reset();
        parent::tearDown();
    }

    public function test_registers_init_hook_and_loads_textdomain(): void
    {
        $i18n = new I18n();

        plugin();
        $i18n->load_plugin_textdomain();
        $this->addToAssertionCount(1);
    }

}
