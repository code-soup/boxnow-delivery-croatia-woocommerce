<?php

declare(strict_types=1);

if (! function_exists('wp_unslash')) {
    function wp_unslash($value)
    {
        return is_string($value) ? stripslashes($value) : $value;
    }
}

if (! function_exists('sanitize_text_field')) {
    function sanitize_text_field($str)
    {
        return is_scalar($str) ? trim((string) $str) : '';
    }
}

if (! function_exists('esc_attr')) {
    function esc_attr($text)
    {
        return (string) $text;
    }
}

if (! function_exists('esc_html')) {
    function esc_html($text)
    {
        return (string) $text;
    }
}

if (! function_exists('esc_html_e')) {
    function esc_html_e($text, $domain = 'default'): void // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {echo (string) $text;
    }
}

if (! function_exists('esc_url')) {
    function esc_url($url)
    {
        return (string) $url;
    }
}

if (! function_exists('esc_html__')) {
    function esc_html__($text, $domain = 'default') // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {return (string) $text;
    }
}

if (! function_exists('wp_json_encode')) {
    function wp_json_encode($data, $options = 0, $depth = 512)
    {
        return json_encode($data, $options, $depth);
    }
}

if (! function_exists('is_wp_error')) {
    function is_wp_error($thing): bool
    {
        return $thing instanceof WP_Error;
    }
}

if (! function_exists('__')) {
    function __($text, $domain = 'default') // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {return $text;
    }
}

if (! function_exists('_n_noop')) {
    function _n_noop($singular, $plural, $domain = 'default') // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {return [ $singular, $plural ];
    }
}

if (! function_exists('register_post_status')) {
    function register_post_status($post_status, $args = []): void // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {
    }
}

if (! function_exists('add_meta_box')) {
    function add_meta_box($id, $title, $callback, $screen = null, $context = 'advanced', $priority = 'default', $callback_args = null): void // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {
    }
}


if (! function_exists('wp_remote_retrieve_response_code')) {
    function wp_remote_retrieve_response_code($response)
    {
        return is_array($response) ? (int) ($response['response']['code'] ?? 0) : 0;
    }
}

if (! function_exists('wp_remote_retrieve_body')) {
    function wp_remote_retrieve_body($response)
    {
        return is_array($response) ? (string) ($response['body'] ?? '') : '';
    }
}

if (! function_exists('plugin_dir_path')) {
    function plugin_dir_path($file)
    {
        return dirname((string) $file) . '/';
    }
}

if (! function_exists('plugin_dir_url')) {
    function plugin_dir_url($file)
    {
        return 'https://example.test/wp-content/plugins/' . basename(dirname((string) $file)) . '/';
    }
}

if (! function_exists('plugin_basename')) {
    function plugin_basename($file)
    {
        return 'boxnow/' . basename((string) $file);
    }
}

if (! function_exists('shortcode_atts')) {
    function shortcode_atts($pairs, $atts, $shortcode = '') // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {return array_merge($pairs, (array) $atts);
    }
}

if (! function_exists('wp_kses_post')) {
    function wp_kses_post($data)
    {
        return (string) $data;
    }
}

if (! function_exists('absint')) {
    function absint($maybeint)
    {
        return abs((int) $maybeint);
    }
}

if (! function_exists('wp_die')) {
    function wp_die($message = ''): void // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {throw new RuntimeException('wp_die');
    }
}

if (! function_exists('sanitize_file_name')) {
    function sanitize_file_name($filename)
    {
        return (string) $filename;
    }
}

if (! function_exists('check_ajax_referer')) {
    function check_ajax_referer($action, $query_arg = false, $die = true) // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {return true;
    }
}

if (! function_exists('wp_send_json_success')) {
    function wp_send_json_success($data = null): void
    {
        throw new CodeSoup\BoxNow\Tests\Support\JsonExitException('success', $data);
    }
}

if (! function_exists('wp_send_json_error')) {
    function wp_send_json_error($data = null, $status_code = null): void
    {
        unset($status_code);
        throw new CodeSoup\BoxNow\Tests\Support\JsonExitException('error', $data);
    }
}

if (! function_exists('wp_enqueue_script')) {
    function wp_enqueue_script($handle, $src = '', $deps = [], $ver = false, $args = false): void // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {
    }
}

if (! function_exists('wp_enqueue_style')) {
    function wp_enqueue_style($handle, $src = '', $deps = [], $ver = false, $media = 'all'): void // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {
    }
}

if (! function_exists('wp_localize_script')) {
    function wp_localize_script($handle, $object_name, $l10n): void // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {
    }
}

if (! function_exists('wp_create_nonce')) {
    function wp_create_nonce($action = -1) // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {return 'test-nonce';
    }
}

if (! function_exists('esc_js')) {
    function esc_js($text)
    {
        return (string) $text;
    }
}

if (! function_exists('admin_url')) {
    function admin_url($path = '', $scheme = 'admin') // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {return 'https://example.test/wp-admin/' . ltrim((string) $path, '/');
    }
}

if (! function_exists('wp_nonce_url')) {
    function wp_nonce_url($actionurl, $action = -1, $name = '_wpnonce') // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {return (string) $actionurl;
    }
}

if (! class_exists('WP_Error')) {
    class WP_Error
    {
        private string $code;

        private string $message;

        private mixed $data;

        public function __construct($code = '', $message = '', $data = '')
        {
            $this->code = (string) $code;
            $this->message = (string) $message;
            $this->data = $data;
        }

        public function get_error_code(): string
        {
            return $this->code;
        }

        public function get_error_message(): string
        {
            return $this->message;
        }

        public function get_error_data($code = '')
        {
            return $this->data;
        }
    }
}
