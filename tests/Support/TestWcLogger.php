<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Support;

final class TestWcLogger
{
    /** @var array<int, array{level: string, message: string, context: array<string, mixed>}> */
    public array $logs = [];

    public function log($level, $message, $context = []): void
    {
        $this->logs[] = [
            'level' => (string) $level,
            'message' => (string) $message,
            'context' => (array) $context,
        ];
    }
}
