<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow;

use CodeSoup\BoxNow\Core\Plugin;
use CodeSoup\BoxNow\Tests\Support\PluginTestReset;

if (! function_exists(__NAMESPACE__ . '\\plugin')) {
    /**
     * Test-safe plugin accessor without booting hooks via run.php.
     */
    function plugin(): Plugin
    {
        return PluginTestReset::get_plugin();
    }
}

namespace CodeSoup\BoxNow\Tests\Support;

use CodeSoup\BoxNow\Core\Plugin;

final class PluginTestReset
{
    private static ?Plugin $plugin = null;

    public static function get_plugin(): Plugin
    {
        if (null === self::$plugin) {
            $plugin_file = dirname(__DIR__, 2) . '/run.php';
            self::$plugin = Plugin::instance(
                $plugin_file,
                [
                    'MIN_WP_VERSION' => '6.0',
                    'MIN_PHP_VERSION' => '8.1',
                    'PLUGIN_PREFIX' => 'csbxwoo',
                    'PLUGIN_VERSION' => '1.1.0',
                    'ENVIRONMENT' => 'development',
                ],
            );
        }

        return self::$plugin;
    }

    public static function set_plugin(Plugin $plugin): void
    {
        self::$plugin = $plugin;
    }

    public static function reset(): void
    {
        self::$plugin = null;

        $ref = new \ReflectionClass(Plugin::class);
        $prop = $ref->getProperty('instance');
        $prop->setAccessible(true);
        $prop->setValue(null, null);

        if (function_exists('WC')) {
            $wc = \WC();
            $wc->session = new \WC_Session();
            $wc->cart = new \WC_Cart();
        }
    }
}
