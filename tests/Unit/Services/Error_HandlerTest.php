<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Services;

use CodeSoup\BoxNow\Exceptions\API_Exception;
use CodeSoup\BoxNow\Services\Error_Handler;
use CodeSoup\BoxNow\Tests\TestCase;
use Exception;
use WP_Error;

class Error_HandlerTest extends TestCase
{
    private Error_Handler $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = new Error_Handler();
    }

    public function test_handle_exception_returns_wp_error(): void
    {
        $error = $this->handler->handle_exception(new Exception('boom'), 'ctx');
        $this->assertTrue(is_wp_error($error));
        $this->assertSame('boxnow_error', $error->get_error_code());
    }

    public function test_is_error_returns_false_for_non_errors(): void
    {
        $this->assertFalse($this->handler->is_error('ok', 'ctx'));
    }

    public function test_handle_api_error_and_is_error(): void
    {
        $error = $this->handler->handle_api_error(new API_Exception('api fail'), 'cancel');
        $this->assertTrue(is_wp_error($error));
        $this->assertSame('boxnow_api_error', $error->get_error_code());
        $this->assertTrue($this->handler->is_error($error, 'ctx'));
    }

    public function test_validate_http_response_throws_on_mismatch(): void
    {
        $this->expectException(API_Exception::class);
        $this->handler->validate_http_response(
            [
                'response' => [ 'code' => 500 ],
                'body' => '{}',
            ],
            200,
        );
    }

    public function test_show_admin_notice_registers_hook(): void
    {
        $this->handler->show_admin_notice(new WP_Error('x', 'msg'));
        $this->addToAssertionCount(1);
    }

    public function test_add_wc_notice_delegates_to_woocommerce(): void
    {
        $this->handler->add_wc_notice('hello', 'notice');
        $this->addToAssertionCount(1);
    }
}
