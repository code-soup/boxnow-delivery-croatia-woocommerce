<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Integrations;

use Brain\Monkey\Functions;
use CodeSoup\BoxNow\Constants\Option_Keys;
use CodeSoup\BoxNow\Core\Hooker;
use CodeSoup\BoxNow\Integrations\WooCommerce\Settings_Page;
use CodeSoup\BoxNow\Integrations\WooCommerce\WC_Settings_BoxNow;
use CodeSoup\BoxNow\Tests\TestCase;

class WooCommerceSettingsTest extends TestCase {

	public function test_settings_page_adds_boxnow_tab_once(): void {
		$page = new Settings_Page( new Hooker() );
		$settings = $page->add_settings_page( array() );

		$this->assertCount( 1, $settings );
		$this->assertInstanceOf( WC_Settings_BoxNow::class, $settings[0] );
		$this->assertSame( $settings, $page->add_settings_page( $settings ) );
	}

	public function test_wc_settings_boxnow_renders_sections_and_checkbox_group(): void {
		Functions\when( 'get_option' )->justReturn( array( 'cod' ) );

		$settings = new WC_Settings_BoxNow();

		$sections = new \ReflectionMethod( WC_Settings_BoxNow::class, 'get_own_sections' );
		$sections->setAccessible( true );
		$this->assertCount( 3, $sections->invoke( $settings ) );

		$api = new \ReflectionMethod( WC_Settings_BoxNow::class, 'get_api_settings' );
		$api->setAccessible( true );
		$this->assertNotEmpty( $api->invoke( $settings ) );

		$widget = new \ReflectionMethod( WC_Settings_BoxNow::class, 'get_widget_settings' );
		$widget->setAccessible( true );
		$this->assertNotEmpty( $widget->invoke( $settings ) );

		$voucher = new \ReflectionMethod( WC_Settings_BoxNow::class, 'get_voucher_settings' );
		$voucher->setAccessible( true );
		$this->assertNotEmpty( $voucher->invoke( $settings ) );

		ob_start();
		$settings->output_checkbox_group(
			array(
				'id'      => Option_Keys::ALLOWED_PAYMENT_METHODS,
				'default' => array(),
				'title'   => 'Payments',
				'desc'    => 'Choose methods',
				'options' => array( 'cod' => 'COD' ),
			)
		);
		$html = (string) ob_get_clean();
		$this->assertStringContainsString( 'type="checkbox"', $html );

		$_GET  = array( 'section' => 'widget' );
		$_POST = array(
			Option_Keys::ALLOWED_PAYMENT_METHODS => array( 'cod' ),
		);
		$settings->save_checkbox_group_fields();
	}
}