<?php

declare(strict_types=1);

$root = dirname(__DIR__);

if (! defined('ABSPATH')) {
    define('ABSPATH', $root . '/tests/wp-stubs/');
}

if (! defined('WP_DEBUG')) {
    define('WP_DEBUG', false);
}

if (! defined('WEEK_IN_SECONDS')) {
    define('WEEK_IN_SECONDS', 604800);
}

require_once $root . '/vendor/php-stubs/wordpress-stubs/wordpress-stubs.php';
require_once $root . '/vendor/php-stubs/woocommerce-stubs/woocommerce-stubs.php';
require_once $root . '/vendor/autoload.php';
require_once $root . '/includes/autoloader.php';
require_once __DIR__ . '/phpstan-plugin-stub.php';

CodeSoup\BoxNow\Autoloader::register($root);
