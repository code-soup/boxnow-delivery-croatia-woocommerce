<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Exceptions;

use CodeSoup\BoxNow\Exceptions\API_Exception;
use CodeSoup\BoxNow\Tests\TestCase;
use WP_Error;

class API_ExceptionTest extends TestCase
{
    public function test_from_wp_error_maps_fields(): void
    {
        $error = new WP_Error('remote', 'Request failed', [ 'status' => 500 ]);
        $ex = API_Exception::from_wp_error($error);

        $this->assertSame('Request failed', $ex->getMessage());
        $this->assertSame([ 'status' => 500 ], $ex->get_response_data());
    }

    public function test_from_http_response_uses_error_field_when_message_missing(): void
    {
        $response = [
            'response' => [ 'code' => 500 ],
            'body' => wp_json_encode([ 'error' => 'Server exploded' ]),
        ];

        $ex = API_Exception::from_http_response($response);
        $this->assertSame('Server exploded', $ex->getMessage());
    }

    public function test_from_http_response_uses_message_from_body(): void
    {
        $response = [
            'response' => [ 'code' => 400 ],
            'body' => wp_json_encode([ 'message' => 'Bad request' ]),
        ];

        $ex = API_Exception::from_http_response($response);
        $this->assertSame(400, $ex->get_http_code());
        $this->assertSame('Bad request', $ex->getMessage());
    }
}
