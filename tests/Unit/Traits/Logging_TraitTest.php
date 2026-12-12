<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Unit\Traits;

use CodeSoup\BoxNow\Tests\TestCase;
use CodeSoup\BoxNow\Traits\Logging_Trait;
use Exception;

class Logging_TraitTest extends TestCase
{
    public function test_logging_methods_write_to_wc_logger(): void
    {
        $subject = new LoggingTraitDouble();
        $subject->expose_info('hello');
        $subject->expose_warning('warn');
        $subject->expose_error('err');
        $subject->expose_exception(new Exception('boom'), 'prefix');

        $this->assertCount(4, $this->wc_logger->logs);
        $this->assertStringContainsString('hello', $this->wc_logger->logs[0]['message']);
    }

    public function test_debug_logging_skipped_when_wp_debug_false(): void
    {
        $subject = new LoggingTraitDouble();
        $subject->expose_debug('hidden');

        $this->assertCount(0, $this->wc_logger->logs);
    }
}

class LoggingTraitDouble
{
    use Logging_Trait;

    public function expose_error(string $message): void
    {
        $this->log_error($message);
    }

    public function expose_warning(string $message): void
    {
        $this->log_warning($message);
    }

    public function expose_info(string $message): void
    {
        $this->log_info($message);
    }

    public function expose_debug(string $message): void
    {
        $this->log_debug($message);
    }

    public function expose_exception(Exception $exception, string $prefix = ''): void
    {
        $this->log_exception($exception, $prefix);
    }
}
