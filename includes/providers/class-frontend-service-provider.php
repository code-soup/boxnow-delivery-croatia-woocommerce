<?php
/**
 * Frontend Service Provider.
 *
 * @package CodeSoup\BoxNow
 */

namespace CodeSoup\BoxNow\Providers;

use CodeSoup\BoxNow\Abstracts\AbstractServiceProvider;

/** If this file is called directly, abort. */
defined( 'ABSPATH' ) || die;

/**
 * The FrontendServiceProvider class.
 */
class FrontendServiceProvider extends AbstractServiceProvider {

	/**
	 * Register the service provider.
	 */
	public function register(): void {
		$this->container->singleton( 'frontend', \CodeSoup\BoxNow\Frontend\Init::class );
	}

	/**
	 * Boot the service provider.
	 */
	public function boot(): void {
		parent::boot();

		if ( ! is_admin() || wp_doing_ajax() ) {
			$this->container->get( 'hooker' )->add_action(
				'init',
				function () {
					$this->container->get( 'frontend' )->init();
				}
			);
		}
	}
}
