<?php

declare(strict_types=1);

if (! function_exists('WP_Filesystem')) {
    function WP_Filesystem(): bool
    {
        return true;
    }
}
