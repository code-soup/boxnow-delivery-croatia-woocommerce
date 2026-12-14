<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit;

use CodeSoup\BoxNow\Tests\TestCase;

class AutoloaderTest extends TestCase
{
    public function test_autoloads_core_and_service_classes(): void
    {
        $classes = [
            \CodeSoup\BoxNow\Core\Hooker::class,
            \CodeSoup\BoxNow\Services\Settings_Service::class,
            \CodeSoup\BoxNow\Services\API\Parcel_Service::class,
            \CodeSoup\BoxNow\Providers\APIServiceProvider::class,
            \CodeSoup\BoxNow\Helpers\Order_Helper::class,
        ];

        foreach ($classes as $class) {
            $this->assertTrue(class_exists($class), "Expected class {$class} to be autoloaded.");
        }
    }
}
