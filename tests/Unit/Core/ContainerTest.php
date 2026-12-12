<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Core;

use CodeSoup\BoxNow\Core\Container;
use CodeSoup\BoxNow\Tests\TestCase;
use Exception;
use stdClass;

class ContainerTest extends TestCase
{
    public function test_bind_factory_returns_new_instance_each_time(): void
    {
        $container = new Container();
        $container->bind('counter', fn () => new stdClass());

        $this->assertNotSame($container->get('counter'), $container->get('counter'));
    }

    public function test_singleton_returns_same_instance(): void
    {
        $container = new Container();
        $container->singleton('foo', fn () => new stdClass());

        $this->assertSame($container->get('foo'), $container->get('foo'));
    }

    public function test_instance_and_alias_resolution(): void
    {
        $container = new Container();
        $object = new stdClass();
        $container->instance('original', $object);
        $container->alias('original', 'aliased');

        $this->assertSame($object, $container->get('aliased'));
        $this->assertTrue($container->has('aliased'));
    }

    public function test_auto_resolve_class_without_constructor(): void
    {
        $container = new Container();
        $this->assertInstanceOf(PlainService::class, $container->get(PlainService::class));
    }

    public function test_auto_resolve_constructor_dependencies(): void
    {
        $container = new Container();
        $service = $container->get(DependentService::class);

        $this->assertInstanceOf(DependentService::class, $service);
        $this->assertInstanceOf(PlainService::class, $service->dependency);
    }

    public function test_missing_service_throws(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Service "missing" not found');

        (new Container())->get('missing');
    }

    public function test_circular_dependency_throws(): void
    {
        $container = new Container();

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Circular dependency detected');

        $container->get(CircularA::class);
    }

    public function test_has_returns_false_for_unregistered_service(): void
    {
        $this->assertFalse((new Container())->has('missing'));
    }

    public function test_clear_and_remove(): void
    {
        $container = new Container();
        $container->singleton('x', fn () => 1);
        $this->assertSame([ 'x' ], $container->get_service_ids());

        $container->remove('x');
        $this->assertFalse($container->has('x'));

        $container->singleton('y', fn () => 2);
        $container->clear();
        $this->assertSame([], $container->get_service_ids());
    }
}

class PlainService
{
}

class DependentService
{
    public function __construct(public PlainService $dependency)
    {
    }
}

class CircularA
{
    public function __construct(CircularB $b) // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {
    }
}

class CircularB
{
    public function __construct(CircularA $a) // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {
    }
}
