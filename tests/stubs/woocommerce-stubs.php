<?php

declare(strict_types=1);

if (! defined('DAY_IN_SECONDS')) {
    define('DAY_IN_SECONDS', 86400);
}

if (! defined('WEEK_IN_SECONDS')) {
    define('WEEK_IN_SECONDS', 7 * DAY_IN_SECONDS);
}

if (! class_exists('WC_Session')) {
    class WC_Session
    {
        /** @var array<string, mixed> */
        private array $data = [];

        public function get($key, $default = null)
        {
            return $this->data[ $key ] ?? $default;
        }

        public function set($key, $value): void
        {
            $this->data[ $key ] = $value;
        }
    }
}

if (! class_exists('WC_Product')) {
    class WC_Product
    {
        private float $weight = 0;

        public function __construct(float $weight = 0)
        {
            $this->weight = $weight;
        }

        public function get_weight()
        {
            return $this->weight;
        }

        public function get_length()
        {
            return 0;
        }

        public function get_width()
        {
            return 0;
        }

        public function get_height()
        {
            return 0;
        }
    }
}

if (! class_exists('WC_Order_Item_Product')) {
    class WC_Order_Item_Product
    {
    }
}

if (! class_exists('WC_Order_Item')) {
    class WC_Order_Item extends WC_Order_Item_Product
    {
        private int $quantity;

        private ?WC_Product $product;

        public function __construct(int $quantity = 1, ?WC_Product $product = null)
        {
            $this->quantity = $quantity;
            $this->product = $product;
        }

        public function get_product()
        {
            return $this->product;
        }

        public function get_quantity(): int
        {
            return $this->quantity;
        }
    }
}

if (! class_exists('WC_Order')) {
    class WC_Order
    {
        /** @var array<string, mixed> */
        private array $meta = [];

        private string $payment_method = '';

        private string $shipping_method = '';

        private int $id = 1234;

        private float $subtotal = 80.0;

        private string $shipping_first_name = 'Ana';

        private string $shipping_last_name = 'Anic';

        private string $billing_phone = '+385911234567';

        private string $shipping_phone = '';

        /** @var array<int, WC_Order_Item> */
        private array $items = [];

        public function set_id(int $id): void
        {
            $this->id = $id;
        }

        public function get_id(): int
        {
            return $this->id;
        }

        public function get_subtotal(): float
        {
            return $this->subtotal;
        }

        public function set_subtotal(float $subtotal): void
        {
            $this->subtotal = $subtotal;
        }

        public function has_shipping_method($method_id): bool
        {
            if ('' === $this->shipping_method) {
                return false;
            }

            return str_contains($this->shipping_method, (string) $method_id);
        }

        public function set_shipping_method_id(string $method_id): void
        {
            $this->shipping_method = $method_id;
        }

        public function get_meta($key, $single = true)
        {
            if (! array_key_exists($key, $this->meta)) {
                return '';
            }

            return $this->meta[ $key ];
        }

        public function update_meta_data($key, $value): void
        {
            $this->meta[ $key ] = $value;
        }

        public function delete_meta_data($key): void
        {
            unset($this->meta[ $key ]);
        }

        public function save(): void
        {
        }

        public function get_payment_method(): string
        {
            return $this->payment_method;
        }

        public function set_payment_method(string $method): void
        {
            $this->payment_method = $method;
        }

        public function get_billing_first_name(): string
        {
            return 'Ana';
        }

        public function get_billing_last_name(): string
        {
            return 'Anic';
        }

        public function get_billing_phone(): string
        {
            return $this->billing_phone;
        }

        public function set_billing_phone(string $phone): void
        {
            $this->billing_phone = $phone;
        }

        public function get_shipping_phone(): string
        {
            return $this->shipping_phone;
        }

        public function set_shipping_phone(string $phone): void
        {
            $this->shipping_phone = $phone;
        }

        public function get_billing_email(): string
        {
            return 'ana@example.com';
        }

        public function get_shipping_first_name(): string
        {
            return $this->shipping_first_name;
        }

        public function get_shipping_last_name(): string
        {
            return $this->shipping_last_name;
        }

        public function get_shipping_total(): float
        {
            return 5.0;
        }

        public function get_total(): float
        {
            return 100.0;
        }

        /**
         * @param array<int, WC_Order_Item> $items
         */
        public function set_items(array $items): void
        {
            $this->items = $items;
        }

        /**
         * @return array<int, WC_Order_Item>
         */
        public function get_items(): array
        {
            return $this->items;
        }

        /**
         * @return array<int, object>
         */
        public function get_shipping_methods(): array
        {
            return [];
        }

        /** @var array<int, string> */
        private array $notes = [];

        private string $status = 'pending';

        public function set_status(string $status): void
        {
            $this->status = $status;
        }

        public function has_status($status): bool
        {
            $statuses = (array) $status;

            return in_array($this->status, $statuses, true) || in_array('wc-' . $this->status, $statuses, true);
        }

        public function add_order_note($note, $is_customer_note = false): void
        {
            unset($is_customer_note);
            $this->notes[] = (string) $note;
        }

        /**
         * @return array<int, string>
         */
        public function get_notes(): array
        {
            return $this->notes;
        }

        public function update_status($new_status, $note = '', $manual = false): void
        {
            unset($note, $manual);
            $this->status = (string) $new_status;
        }
    }
}

if (! class_exists('WC_Shipping_Method')) {
    class WC_Shipping_Method
    {
        public $id = '';

        public $instance_id = 0;

        public $method_title = '';

        public $method_description = '';

        public $supports = [];

        public $title = '';

        /** @var array<string, mixed> */
        protected $instance_form_fields = [];

        /** @var array<string, mixed> */
        protected $settings = [];

        /** @var array<int, array<string, mixed>> */
        protected array $rates = [];

        public function get_option($key, $default = '')
        {
            return $this->settings[ $key ] ?? $default;
        }

        public function set_option(string $key, $value): void
        {
            $this->settings[ $key ] = $value;
        }

        public function init_form_fields()
        {
        }

        public function init_settings()
        {
        }

        public function process_admin_options()
        {
        }

        protected function add_rate($rate): void
        {
            $this->rates[] = $rate;
        }

        /**
         * @return array<int, array<string, mixed>>
         */
        public function get_rates(): array
        {
            return $this->rates;
        }
    }
}

if (! class_exists('WC_Cart')) {
    class WC_Cart
    {
        private float $contents_total = 0;

        /** @var array<int, array<string, mixed>> */
        private array $cart_contents = [];

        public function get_cart_contents_total(): float
        {
            return $this->contents_total;
        }

        public function set_cart_contents_total(float $total): void
        {
            $this->contents_total = $total;
        }

        /**
         * @param array<int, array<string, mixed>> $contents
         */
        public function set_cart_contents(array $contents): void
        {
            $this->cart_contents = $contents;
        }

        public function get_cart_contents(): array
        {
            return $this->cart_contents;
        }

        public function empty_cart(): void
        {
            $this->cart_contents = [];
            $this->contents_total = 0;
        }
    }
}

if (! class_exists('WC_Payment_Gateway')) {
    class WC_Payment_Gateway
    {
        public $id = '';

        public $title = '';

        public $method_title = '';

        public $method_description = '';

        public $has_fields = false;

        public $enabled = 'yes';

        public $description = '';

        public function get_return_url($order = null)
        {
            unset($order);
            return 'https://example.test/checkout/order-received/501/';
        }

        public function get_title()
        {
            return $this->title;
        }
    }
}

if (! class_exists('WC_Tax')) {
    class WC_Tax
    {
        public static function calc_shipping_tax($cost, $rates)
        {
            return [];
        }

        public static function get_shipping_tax_rates()
        {
            return [];
        }
    }
}

if (! class_exists('WC_Test_Runtime')) {
    class WC_Test_Runtime
    {
        public WC_Session $session;

        public WC_Cart $cart;

        private object $payment_gateways_manager;

        public function __construct()
        {
            $this->session = new WC_Session();
            $this->cart = new WC_Cart();
            $this->payment_gateways_manager = new class () {
                public function payment_gateways(): array
                {
                    $cod = new WC_Payment_Gateway();
                    $cod->id = 'cod';
                    $cod->enabled = 'yes';
                    $cod->title = 'Cash on delivery';

                    return [ 'cod' => $cod ];
                }
            };
        }

        public function payment_gateways(): object
        {
            return $this->payment_gateways_manager;
        }
    }
}

if (! function_exists('WC')) {
    function WC()
    {
        static $instance = null;

        if (null === $instance) {
            $instance = new WC_Test_Runtime();
        }

        return $instance;
    }
}

if (! class_exists('WC_Settings_Page')) {
    class WC_Settings_Page
    {
        public string $id = '';

        public string $label = '';

        public function __construct()
        {
        }

        protected function get_own_sections()
        {
            return [];
        }
    }
}

if (! function_exists('wc_help_tip')) {
    function wc_help_tip($tip)
    {
        return '<span>' . esc_html((string) $tip) . '</span>';
    }
}

if (! function_exists('checked')) {
    function checked($checked, $current = true, $echo = true)
    {
        $result = $checked === $current ? 'checked="checked"' : '';
        if ($echo) {
            echo $result;
        }

        return $result;
    }
}

if (! function_exists('is_checkout')) {
    function is_checkout(): bool
    {
        return ! empty($GLOBALS['boxnow_is_checkout']);
    }
}

if (! function_exists('wp_verify_nonce')) {
    function wp_verify_nonce($nonce, $action)
    {
        return 'valid-test-nonce' === $nonce && 'codesoup_boxnow_nonce' === $action;
    }
}

if (! function_exists('current_user_can')) {
    function current_user_can($capability)
    {
        return 'edit_shop_orders' === $capability;
    }
}

if (! function_exists('get_current_screen')) {
    function get_current_screen()
    {
        return $GLOBALS['boxnow_test_screen'] ?? null;
    }
}

if (! function_exists('wc_get_order')) {
    function wc_get_order($order_id)
    {
        unset($order_id);
        if (isset($GLOBALS['boxnow_test_order'])) {
            return $GLOBALS['boxnow_test_order'];
        }

        return null;
    }
}
