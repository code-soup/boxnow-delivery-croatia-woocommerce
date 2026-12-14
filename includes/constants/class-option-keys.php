<?php

/**
 * Option Keys Constants
 *
 * @package CodeSoup\BoxNow
 */

declare(strict_types=1);

namespace CodeSoup\BoxNow\Constants;

defined('ABSPATH') || exit;

/**
 * WordPress option keys used throughout the plugin.
 */
final class Option_Keys
{
    /**
     * API Configuration
     */
    public const API_URL = 'codesoup_boxnow_api_url';
    public const CLIENT_ID = 'codesoup_boxnow_client_id';
    public const CLIENT_SECRET = 'codesoup_boxnow_client_secret';
    public const PARTNER_ID = 'codesoup_boxnow_partner_id';
    public const WAREHOUSE_ID = 'codesoup_boxnow_warehouse_id';

    /**
     * Widget Settings
     */
    public const DISPLAY_MODE = 'codesoup_boxnow_display_mode';
    public const BUTTON_COLOR = 'codesoup_boxnow_button_color';
    public const BUTTON_TEXT = 'codesoup_boxnow_button_text';
    public const BUTTON_DESCRIPTION = 'codesoup_boxnow_button_description';
    public const BUTTON_POSITION = 'codesoup_boxnow_button_position';
    public const ENABLE_GEOLOCATION = 'codesoup_boxnow_enable_geolocation';

    /**
     * Payment Settings
     */
    public const ALLOWED_PAYMENT_METHODS = 'codesoup_boxnow_allowed_payment_methods';
    public const ENABLE_PAY_AT_LOCKER = 'codesoup_boxnow_enable_pay_at_locker';
    public const PAY_AT_LOCKER_TITLE = 'codesoup_boxnow_pay_at_locker_title';

    /**
     * Locker Messages
     */
    public const LOCKER_NOT_SELECTED_MESSAGE = 'codesoup_boxnow_locker_not_selected_message';

    /**
     * Voucher Settings
     */
    public const VOUCHER_OPTION = 'codesoup_boxnow_voucher_option';
    public const VOUCHER_EMAIL = 'codesoup_boxnow_voucher_email';
    public const MOBILE_NUMBER = 'codesoup_boxnow_mobile_number';
    public const ALLOW_RETURNS = 'codesoup_boxnow_allow_returns';

    /**
     * Prevent instantiation.
     */
    private function __construct()
    {
    }
}
