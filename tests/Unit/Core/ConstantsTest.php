<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Core;

use CodeSoup\BoxNow\Core\Constants;
use CodeSoup\BoxNow\Tests\TestCase;

class ConstantsTest extends TestCase
{
    public function test_css_class_and_element_id_accessors(): void
    {
        $this->assertSame('box-now-delivery-button', Constants::get_css_class('BUTTON_BASE'));
        $this->assertSame('', Constants::get_css_class('UNKNOWN'));

        $this->assertSame('boxnow-delivery-button', Constants::get_element_id('DELIVERY_BUTTON'));
        $this->assertSame('', Constants::get_element_id('UNKNOWN'));
    }

    public function test_returns_all_maps(): void
    {
        $this->assertNotEmpty(Constants::get_all_css_classes());
        $this->assertNotEmpty(Constants::get_all_element_ids());
        $this->assertArrayHasKey('BUTTON_BASE', Constants::get_all_css_classes());
    }
}
