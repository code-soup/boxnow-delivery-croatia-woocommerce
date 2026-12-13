<?php
/**
 * Fired during plugin activation.
 *
 * @package CodeSoup\BoxNow
 */

namespace CodeSoup\BoxNow\Core;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 */
class Activator {

	/**
	 * The code that runs during plugin activation.
	 */
	public static function activate(): void {
		do_action( 'csbxwoo_activate' );

		// Uncomment when the plugin registers rewrite rules (custom post types, endpoints, etc.).
		// flush_rewrite_rules();
	}
}
