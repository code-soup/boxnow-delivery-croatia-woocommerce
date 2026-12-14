<?php
/**
 * Shortcode Handler
 *
 * @package CodeSoup\BoxNow
 */

namespace CodeSoup\BoxNow\Services\Shortcodes;

use CodeSoup\BoxNow\Core\Hooker;

defined('ABSPATH') || exit;

/**
 * Handles plugin shortcodes.
 */
class Shortcode_Handler
{
    /**
     * Hooker instance.
     *
     * @var Hooker
     */
    private Hooker $hooker;

    /**
     * Constructor.
     *
     * @param Hooker $hooker Hooker instance.
     */
    public function __construct(Hooker $hooker)
    {
        $this->hooker = $hooker;
    }

    /**
     * Initialize hooks.
     */
    public function init(): void
    {
        $this->hooker->add_action('init', $this, 'register_shortcodes');
    }

    /**
     * Register shortcodes on WordPress init.
     */
    public function register_shortcodes(): void
    {
        add_shortcode('codesoup_boxnow_pick_locker', [ $this, 'render_locker_button' ]);
        add_shortcode('codesoup_boxnow_embedded_map', [ $this, 'render_embedded_map' ]);
    }

    /**
     * Render locker selection button shortcode.
     *
     * @param array $atts Shortcode attributes.
     * @return string
     */
    public function render_locker_button($atts)
    {
        $atts = shortcode_atts(
            [
                'text' => get_option('boxnow_button_text', __('Pick a Locker', 'codesoup-woo-boxnow')),
                'show_method_name' => 'yes',
                'auto_select' => 'yes',
            ],
            $atts,
            'codesoup_boxnow_pick_locker',
        );

        $button_text = esc_html($atts['text']);
        $button_description = get_option('boxnow_button_description', '');
        $show_method_name = 'yes' === $atts['show_method_name'];
        $auto_select = 'yes' === $atts['auto_select'];
        $shipping_method_name = __('BoxNow Delivery by CodeSoup', 'codesoup-woo-boxnow');
        $button_color = get_option('boxnow_button_color', '#6CD04E');

        if ($show_method_name) {
            $button_text .= ' - ' . $shipping_method_name;
        }

        // Use constants for CSS classes
        $button_base_class = \CodeSoup\BoxNow\Core\Constants::get_css_class('BUTTON_BASE');
        $css_class = 'button ' . $button_base_class;
        if ($auto_select) {
            $button_auto_select_class = \CodeSoup\BoxNow\Core\Constants::get_css_class('BUTTON_AUTO_SELECT');
            $css_class .= ' ' . $button_auto_select_class;
        }

        ob_start();
        ?>
		<span class="codesoup-boxnow-button-wrapper">
			<button
				type="button"
				class="<?php echo esc_attr($css_class); ?>"
				style="background-color: <?php echo esc_attr($button_color); ?> !important; color: #fff !important;"
			>
				<?php echo esc_html($button_text); ?>
			</button>
			<?php if (! empty($button_description)) : ?>
				<div class="boxnow-button-description" style="margin-top: 8px; font-size: 0.9em; color: #666;">
					<?php echo wp_kses_post($button_description); ?>
				</div>
			<?php endif; ?>
		</span>
		<?php
        return ob_get_clean();
    }

    /**
     * Render embedded map shortcode.
     *
     * @param array $atts Shortcode attributes.
     * @return string
     */
    public function render_embedded_map($atts)
    {
        $atts = shortcode_atts(
            [
                'height' => '500px',
                'width' => '100%',
            ],
            $atts,
            'codesoup_boxnow_embedded_map',
        );

        $height = esc_attr($atts['height']);
        $width = esc_attr($atts['width']);

        ob_start();
        ?>
		<div
			class="box-now-delivery-embedded-map-container"
			style="width: <?php echo $width; ?>; height: <?php echo $height; ?>;"
		></div>
		<?php
        return ob_get_clean();
    }
}
