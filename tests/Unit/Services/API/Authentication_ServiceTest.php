<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Services\API;

use Brain\Monkey\Functions;
use CodeSoup\BoxNow\Constants\Transient_Keys;
use CodeSoup\BoxNow\Services\API\Authentication_Service;
use CodeSoup\BoxNow\Services\Error_Handler;
use CodeSoup\BoxNow\Services\Settings_Service;
use CodeSoup\BoxNow\Tests\TestCase;
use WP_Error;

class Authentication_ServiceTest extends TestCase
{
    public function test_returns_cached_token_without_http_call(): void
    {
        Functions\expect('get_transient')
            ->once()
            ->with(Transient_Keys::ACCESS_TOKEN)
            ->andReturn('cached-token');
        Functions\expect('wp_remote_post')->never();

        $service = new Authentication_Service(new Settings_Service(), new Error_Handler());
        $this->assertSame('cached-token', $service->get_access_token());
    }

    public function test_fetch_returns_null_when_http_request_is_wp_error(): void
    {
        Functions\when('get_transient')->justReturn(false);

        $settings = $this->createMock(Settings_Service::class);
        $settings->method('get_api_config')->willReturn(
            [
                'api_url' => 'api.example.test',
                'client_id' => 'client',
                'client_secret' => 'secret',
                'partner_id' => 'p',
                'warehouse_id' => 'w',
            ],
        );

        Functions\expect('wp_remote_post')->once()->andReturn(new WP_Error('http', 'down'));

        $service = new Authentication_Service($settings, new Error_Handler());
        $this->assertNull($service->get_access_token());
    }

    public function test_fetches_token_and_stores_transient(): void
    {
        Functions\when('get_transient')->justReturn(false);

        $settings = $this->createMock(Settings_Service::class);
        $settings->method('get_api_config')->willReturn(
            [
                'api_url' => 'api.example.test',
                'client_id' => 'client',
                'client_secret' => 'secret',
                'partner_id' => 'p',
                'warehouse_id' => 'w',
            ],
        );

        Functions\expect('wp_remote_post')->once()->andReturn(
            [
                'response' => [ 'code' => 200 ],
                'body' => wp_json_encode([ 'access_token' => 'fresh-token' ]),
            ],
        );
        Functions\expect('set_transient')
            ->once()
            ->with(Transient_Keys::ACCESS_TOKEN, 'fresh-token', Transient_Keys::TOKEN_EXPIRATION);

        $service = new Authentication_Service($settings, new Error_Handler());
        $this->assertSame('fresh-token', $service->get_access_token());
    }

    public function test_missing_credentials_returns_null_without_http(): void
    {
        Functions\when('get_transient')->justReturn(false);

        $settings = $this->createMock(Settings_Service::class);
        $settings->method('get_api_config')->willReturn(
            [
                'api_url' => '',
                'client_id' => '',
                'client_secret' => '',
                'partner_id' => '',
                'warehouse_id' => '',
            ],
        );

        Functions\expect('wp_remote_post')->never();
        $service = new Authentication_Service($settings, new Error_Handler());
        $this->assertNull($service->get_access_token());
    }

    public function test_clear_token_deletes_transient(): void
    {
        Functions\expect('delete_transient')
            ->once()
            ->with(Transient_Keys::ACCESS_TOKEN);

        (new Authentication_Service(new Settings_Service(), new Error_Handler()))->clear_token();
        $this->addToAssertionCount(1);
    }
}
