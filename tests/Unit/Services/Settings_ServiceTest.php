<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Services;

use Brain\Monkey\Functions;
use CodeSoup\BoxNow\Constants\Option_Keys;
use CodeSoup\BoxNow\Services\Settings_Service;
use CodeSoup\BoxNow\Tests\TestCase;

class Settings_ServiceTest extends TestCase
{
    public function test_get_caches_values_and_uses_prefix(): void
    {
        $called = 0;
        Functions\when('get_option')->alias(
            function ($key, $default = '') use (&$called) {
                $this->assertSame('codesoup_boxnow_display_mode', $key);
                ++$called;
                return 'popup';
            },
        );

        $service = new Settings_Service();
        $this->assertSame('popup', $service->get('display_mode'));
        $this->assertSame('popup', $service->get('display_mode'));
        $this->assertSame(1, $called);
    }

    public function test_set_and_delete_update_cache(): void
    {
        Functions\when('update_option')->justReturn(true);
        Functions\when('delete_option')->justReturn(true);
        Functions\when('get_option')->alias(
            static function ($key, $default = '') {
                unset($key);
                return $default;
            },
        );

        $service = new Settings_Service();
        $service->set('button_color', '#fff');
        $this->assertSame('#fff', $service->get('button_color'));

        $service->delete('button_color');
        $service->clear_cache();
        $this->assertSame('', $service->get('button_color'));
    }

    public function test_get_multiple_and_widget_config(): void
    {
        Functions\when('get_option')->alias(
            function ($key, $default = '') {
                $map = [
                    'codesoup_boxnow_display_mode' => 'embedded',
                    'codesoup_boxnow_button_color' => '#111111',
                    'codesoup_boxnow_button_text' => 'Pick locker',
                    'codesoup_boxnow_button_position' => 'after_shipping',
                    'codesoup_boxnow_enable_geolocation' => 'yes',
                    Option_Keys::API_URL => 'api.boxnow.hr',
                    Option_Keys::CLIENT_ID => 'id',
                    Option_Keys::CLIENT_SECRET => 'secret',
                    Option_Keys::PARTNER_ID => 'partner',
                    Option_Keys::WAREHOUSE_ID => 'wh-1',
                ];

                return $map[ $key ] ?? $default;
            },
        );

        $service = new Settings_Service();
        $multi = $service->get_multiple([ 'display_mode', 'button_color' ]);

        $this->assertSame(
            [
                'display_mode' => 'embedded',
                'button_color' => '#111111',
            ],
            $multi,
        );

        $widget = $service->get_widget_config();
        $this->assertSame('on', $widget['gps_option']);

        $api = $service->get_api_config();
        $this->assertSame('wh-1', $api['warehouse_id']);
    }
}
