<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Abstracts;

use CodeSoup\BoxNow\Abstracts\AbstractServiceProvider;
use CodeSoup\BoxNow\Core\Container;
use CodeSoup\BoxNow\Tests\TestCase;

class AbstractServiceProviderTest extends TestCase
{
    public function test_provides_boot_and_registration_helpers(): void
    {
        $container = new Container();
        $provider = new TestServiceProvider($container);
        $provider->set_provides([ 'foo' ]);

        $this->assertTrue($provider->provides('foo'));
        $this->assertFalse($provider->provides('bar'));
        $this->assertFalse($provider->is_booted());

        $provider->register();
        $this->assertSame('bar', $container->get('foo'));

        $provider->boot();
        $this->assertTrue($provider->is_booted());
        $provider->boot();
        $this->assertTrue($provider->is_booted());
    }
}

class TestServiceProvider extends AbstractServiceProvider
{
    public function register(): void
    {
        $this->singleton('foo', fn () => 'bar');
    }
}
