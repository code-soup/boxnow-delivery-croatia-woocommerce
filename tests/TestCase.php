<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests;

use Brain\Monkey;
use Brain\Monkey\Functions;
use CodeSoup\BoxNow\Tests\Support\PluginTestReset;
use CodeSoup\BoxNow\Tests\Support\TestWcLogger;
use PHPUnit\Framework\TestCase as PHPUnitTestCase;

abstract class TestCase extends PHPUnitTestCase
{
    protected TestWcLogger $wc_logger;

    protected function setUp(): void
    {
        parent::setUp();
        Monkey\setUp();
        $this->wc_logger = new TestWcLogger();
        $this->stubWordPressFunctions();
    }

    protected function tearDown(): void
    {
        Monkey\tearDown();
        PluginTestReset::reset();
        $_POST = [];
        parent::tearDown();
    }

    protected function stubWordPressFunctions(): void
    {
        Functions\when('add_action')->justReturn(null);
        Functions\when('add_filter')->justReturn(null);
        Functions\when('remove_action')->justReturn(true);
        Functions\when('add_shortcode')->justReturn(null);
        Functions\when('load_plugin_textdomain')->justReturn(true);
        Functions\when('get_bloginfo')->justReturn('6.5');
        Functions\when('is_admin')->justReturn(false);
        Functions\when('wp_doing_ajax')->justReturn(false);
        Functions\when('wp_get_environment_type')->justReturn('development');
        Functions\when('wc_add_notice')->justReturn(null);
        Functions\when('wc_get_logger')->justReturn($this->wc_logger);
        Functions\when('get_option')->alias(
            static function ($key, $default = false) {
                unset($key);
                return $default;
            },
        );
        Functions\when('update_option')->justReturn(true);
        Functions\when('delete_option')->justReturn(true);
    }
}
