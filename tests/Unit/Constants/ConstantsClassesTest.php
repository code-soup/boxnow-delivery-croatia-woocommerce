<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Constants;

use CodeSoup\BoxNow\Constants\Form_Fields;
use CodeSoup\BoxNow\Constants\Meta_Keys;
use CodeSoup\BoxNow\Constants\Option_Keys;
use CodeSoup\BoxNow\Constants\Session_Keys;
use CodeSoup\BoxNow\Constants\Shipping_Method_Ids;
use CodeSoup\BoxNow\Constants\Transient_Keys;
use CodeSoup\BoxNow\Tests\TestCase;
use ReflectionClass;

class ConstantsClassesTest extends TestCase
{
    public function test_option_and_meta_keys_are_defined(): void
    {
        $this->assertSame('codesoup_boxnow_api_url', Option_Keys::API_URL);
        $this->assertSame('_codesoup_boxnow_locker_id', Meta_Keys::LOCKER_ID);
        $this->assertSame('boxnow_locker_id', Session_Keys::LOCKER_ID);
        $this->assertSame('codesoup_boxnow_access_token', Transient_Keys::ACCESS_TOKEN);
        $this->assertSame('codesoup_boxnow_order_id', Form_Fields::VOUCHER_ORDER_ID);
    }

    public function test_shipping_method_ids_helper(): void
    {
        $this->assertTrue(Shipping_Method_Ids::is_box_now_method('codesoup_box_now_delivery:1'));
        $this->assertFalse(Shipping_Method_Ids::is_box_now_method('flat_rate'));
    }

    public function test_constant_classes_are_final_and_not_instantiable(): void
    {
        foreach (
            [
                Option_Keys::class,
                Meta_Keys::class,
                Session_Keys::class,
                Transient_Keys::class,
                Form_Fields::class,
                Shipping_Method_Ids::class,
            ] as $class
        ) {
            $ref = new ReflectionClass($class);
            $this->assertTrue($ref->isFinal());
            $this->assertFalse($ref->isInstantiable());
        }
    }
}
