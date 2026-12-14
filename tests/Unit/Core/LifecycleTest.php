<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Core;

use CodeSoup\BoxNow\Core\Activator;
use CodeSoup\BoxNow\Core\Deactivator;
use CodeSoup\BoxNow\Core\Uninstaller;
use CodeSoup\BoxNow\Tests\TestCase;

class LifecycleTest extends TestCase
{
    public function test_activate_deactivate_and_uninstall_are_callable(): void
    {
        Activator::activate();
        Deactivator::deactivate();
        Uninstaller::run();

        $this->assertTrue(true);
    }
}
