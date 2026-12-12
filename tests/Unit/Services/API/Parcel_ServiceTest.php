<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Services\API;

use Brain\Monkey\Functions;
use CodeSoup\BoxNow\Services\API\Authentication_Service;
use CodeSoup\BoxNow\Services\API\Parcel_Service;
use CodeSoup\BoxNow\Services\Settings_Service;
use CodeSoup\BoxNow\Tests\TestCase;

class Parcel_ServiceTest extends TestCase
{
    private Parcel_Service $service;

    protected function setUp(): void
    {
        parent::setUp();
        $settings = $this->createMock(Settings_Service::class);
        $settings->method('get')->willReturn('api.example.test');

        $auth = $this->createMock(Authentication_Service::class);
        $auth->method('get_access_token')->willReturn('token');

        $this->service = new Parcel_Service($settings, $auth);
    }

    public function test_cancel_parcel_success(): void
    {
        Functions\expect('wp_remote_post')->once()->andReturn(
            [
                'response' => [ 'code' => 204 ],
                'body' => '',
            ],
        );

        $this->assertTrue($this->service->cancel_parcel('parcel-1'));
    }

    public function test_get_parcel_label_returns_null_on_non_200(): void
    {
        Functions\expect('wp_remote_get')->once()->andReturn(
            [
                'response' => [ 'code' => 404 ],
                'body' => '',
            ],
        );

        $this->assertNull($this->service->get_parcel_label('missing'));
    }

    public function test_get_parcel_label_returns_body_on_200(): void
    {
        Functions\expect('wp_remote_get')->once()->andReturn(
            [
                'response' => [ 'code' => 200 ],
                'body' => '%PDF-1.4',
            ],
        );

        $this->assertSame('%PDF-1.4', $this->service->get_parcel_label('parcel-2'));
    }

    public function test_cancel_parcel_returns_false_on_http_error(): void
    {
        Functions\expect('wp_remote_post')->once()->andReturn(
            [
                'response' => [ 'code' => 400 ],
                'body' => wp_json_encode([ 'message' => 'bad' ]),
            ],
        );

        $this->assertFalse($this->service->cancel_parcel('bad-parcel'));
    }

    public function test_get_parcel_label_returns_null_without_token(): void
    {
        $settings = $this->createMock(Settings_Service::class);
        $auth = $this->createMock(Authentication_Service::class);
        $auth->method('get_access_token')->willReturn(null);
        $service = new Parcel_Service($settings, $auth);

        $this->assertNull($service->get_parcel_label('x'));
    }
}
