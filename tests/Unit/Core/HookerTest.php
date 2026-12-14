<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Core;

use CodeSoup\BoxNow\Core\Hooker;
use CodeSoup\BoxNow\Tests\TestCase;
use Exception;
use ReflectionClass;
use ReflectionProperty;

class HookerTest extends TestCase
{
    public function test_registers_actions_and_filters_once(): void
    {
        $hooker = new Hooker();
        $hooker->add_action('init', [ $this, 'noopCallback' ]);
        $hooker->add_filter('the_content', [ $this, 'identityCallback' ]);

        $hooker->run();

        $registered = new ReflectionProperty(Hooker::class, 'hooks_registered');
        $registered->setAccessible(true);
        $this->assertTrue($registered->getValue($hooker));

        $hooker->run();
    }

    public function test_add_action_with_object_uses_hook_as_method_name(): void
    {
        $target = new HookerActionTarget();
        $hooker = new Hooker();
        $hooker->add_action('custom_hook', $target);

        $this->assertCount(1, $hooker_actions = $this->readHookerProperty($hooker, 'actions'));
        $this->assertSame('custom_hook', $hooker_actions[0]['hook']);
    }

    public function test_missing_method_on_object_throws(): void
    {
        $this->expectException(Exception::class);

        (new Hooker())->add_action('init', new HookerActionTarget(), 'does_not_exist');
    }

    public function test_bulk_registration_helpers(): void
    {
        $hooker = new Hooker();
        $target = new HookerActionTarget();

        $hooker->add_actions(
            [
                [ 'custom_hook', $target ],
            ],
        );
        $hooker->add_filters(
            [
                [ 'bar', [ $this, 'identityCallback' ] ],
            ],
        );

        $this->assertCount(1, $this->readHookerProperty($hooker, 'actions'));
        $this->assertCount(1, $this->readHookerProperty($hooker, 'filters'));
    }

    /**
     * @return array<int, mixed>
     */
    public function noopCallback(): void
    {
    }

    /**
     * @param mixed $value
     * @return mixed
     */
    public function identityCallback($value)
    {
        return $value;
    }

    /**
     * @return array<int, mixed>
     */
    private function readHookerProperty(Hooker $hooker, string $property): array
    {
        $ref = new ReflectionClass($hooker);
        $prop = $ref->getProperty($property);
        $prop->setAccessible(true);

        return $prop->getValue($hooker);
    }
}

class HookerActionTarget
{
    public function custom_hook(): void
    {
    }
}
