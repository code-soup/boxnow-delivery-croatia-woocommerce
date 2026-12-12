<?php

declare(strict_types=1);

if (! defined('ABSPATH')) {
    define('ABSPATH', dirname(__DIR__) . '/');
}

if (! defined('WP_DEBUG')) {
    define('WP_DEBUG', false);
}

require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/includes/autoloader.php';

CodeSoup\BoxNow\Autoloader::register(dirname(__DIR__));

require_once __DIR__ . '/Support/JsonExitException.php';
require_once __DIR__ . '/Support/test-plugin.php';
require_once __DIR__ . '/stubs/wordpress-functions.php';
require_once __DIR__ . '/stubs/woocommerce-stubs.php';
