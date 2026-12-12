<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Services\API;

use CodeSoup\BoxNow\Services\API\Authentication_Service;
use CodeSoup\BoxNow\Services\API\Parcel_Service;
use CodeSoup\BoxNow\Services\Settings_Service;
use CodeSoup\BoxNow\Tests\TestCase;
use RuntimeException;

class Parcel_ServiceOutputTest extends TestCase
{
    public function test_output_parcel_label_exits_when_pdf_missing(): void
    {
        $settings = $this->createMock(Settings_Service::class);
        $auth = $this->createMock(Authentication_Service::class);
        $auth->method('get_access_token')->willReturn(null);
        $service = new Parcel_Service($settings, $auth);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('wp_die');
        $service->output_parcel_label('missing');
    }

}
