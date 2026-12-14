<?php
/**
 * I18n class.
 *
 * @package CodeSoup\BoxNow
 */

declare( strict_types=1 );

namespace CodeSoup\BoxNow\Core;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die;

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 */
class I18n {

	/**
	 * The hooker service.
	 *
	 * @var Hooker
	 */
	private Hooker $hooker;

	/**
	 * The main plugin instance.
	 *
	 * @var Plugin
	 */
	private Plugin $plugin;

	/**
	 * I18n constructor.
	 *
	 * @param Hooker $hooker The hooker service.
	 * @param Plugin $plugin The main plugin instance.
	 */
	public function __construct( Hooker $hooker, Plugin $plugin ) {
		$this->hooker  = $hooker;
		$this->plugin  = $plugin;
		$this->register_hooks();
	}

	/**
	 * Register hooks for internationalization.
	 *
	 * @return void
	 */
	private function register_hooks(): void {
		$this->hooker->add_action( 'init', $this, 'load_plugin_textdomain', 1 );
	}

	/**
	 * Load the plugin text domain.
	 */
	public function load_plugin_textdomain(): void {
		load_plugin_textdomain(
			(string) $this->plugin->get_config( 'PLUGIN_TEXTDOMAIN', 'codesoup-woo-boxnow' ),
			false,
			dirname( (string) $this->plugin->get_config( 'PLUGIN_BASENAME' ) ) . '/languages/'
		);
	}
}