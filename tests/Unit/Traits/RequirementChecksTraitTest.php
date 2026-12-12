<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Traits;

use Brain\Monkey\Functions;
use CodeSoup\BoxNow\Tests\TestCase;
use CodeSoup\BoxNow\Traits\RequirementChecksTrait;
use Exception;

class RequirementChecksTraitTest extends TestCase
{
    public function test_run_requirement_checks_passes_for_supported_versions(): void
    {
        RequirementChecksDouble::run_requirement_checks(
            [
                'MIN_WP_VERSION' => '6.0',
                'MIN_PHP_VERSION' => '8.1',
            ],
        );

        $this->assertTrue(true);
    }

    public function test_run_requirement_checks_throws_for_old_wp(): void
    {
        Functions\when('get_bloginfo')->justReturn('5.0');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Minimum WordPress version required');

        RequirementChecksDouble::run_requirement_checks(
            [
                'MIN_WP_VERSION' => '6.0',
                'MIN_PHP_VERSION' => '8.1',
            ],
        );
    }
}

class RequirementChecksDouble
{
    use RequirementChecksTrait;
}
