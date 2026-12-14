<?php

/**
 * Session Keys Constants
 *
 * @package CodeSoup\BoxNow
 */

declare(strict_types=1);

namespace CodeSoup\BoxNow\Constants;

defined('ABSPATH') || exit;

/**
 * WooCommerce session keys used throughout the plugin.
 */
final class Session_Keys
{
    /**
     * Locker Session Keys
     */
    public const LOCKER_ID = 'boxnow_locker_id';
    public const LOCKER_NAME = 'boxnow_locker_name';
    public const LOCKER_ADDRESS = 'boxnow_locker_address';
    public const LOCKER_CITY = 'boxnow_locker_city';
    public const LOCKER_POSTCODE = 'boxnow_locker_postcode';
    public const LOCKER_COUNTRY = 'boxnow_locker_country';
    public const LOCKER_NOTE = 'boxnow_locker_note';
    public const LOCKER_IMAGE = 'boxnow_locker_image';

    /**
     * Warehouse Selection
     */
    public const WAREHOUSE = 'boxnow_warehouse';

    /**
     * Prevent instantiation.
     */
    private function __construct()
    {
    }
}
