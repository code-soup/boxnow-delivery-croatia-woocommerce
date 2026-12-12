<?php

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/../' );
}

if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/stubs/wordpress-functions.php';

$plugin_root = dirname( __DIR__ );
require_once $plugin_root . '/includes/autoloader.php';
\CodeSoup\BoxNow\Autoloader::register( $plugin_root );