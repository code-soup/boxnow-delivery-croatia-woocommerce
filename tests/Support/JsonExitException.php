<?php

declare(strict_types=1);

namespace CodeSoup\BoxNow\Tests\Support;

use RuntimeException;

class JsonExitException extends RuntimeException
{
    public function __construct(
        public readonly string $status,
        public readonly mixed $data = null,
    ) {
        parent::__construct($status);
    }
}
