<?php
/**
 * Plugin Name: Julieta Mails
 * Plugin URI: https://github.com/jzalaya/wplugins
 * Description: Customizador visual profesional para templates de emails de WooCommerce. Personaliza colores, estructura, imágenes y más de forma visual.
 * Version: 1.0.0
 * Author: Julieta
 * Author URI: https://github.com/jzalaya
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: julietamails
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * WC requires at least: 5.0
 * WC tested up to: 8.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('JULIETAMAILS_VERSION', '1.0.0');
define('JULIETAMAILS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('JULIETAMAILS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('JULIETAMAILS_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main Julieta Mails Class
 */
class JulietaMails {

    /**
     * Single instance of the class
     */
    private static $instance = null;

    /**
     * Get single instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        // Check if WooCommerce is active
        if (!$this->is_woocommerce_active()) {
            add_action('admin_notices', array($this, 'woocommerce_missing_notice'));
            return;
        }

        // Initialize plugin
        $this->init();
    }

    /**
     * Initialize plugin
     */
    private function init() {
        // Load dependencies
        $this->load_dependencies();

        // Initialize admin interface
        if (is_admin()) {
            $this->init_admin();
        }

        // Hook into WooCommerce emails
        add_filter('woocommerce_email_styles', array($this, 'customize_email_styles'), 99, 2);
        add_action('woocommerce_email_header', array($this, 'customize_email_header'), 10, 2);
        add_action('woocommerce_email_footer', array($this, 'customize_email_footer'), 10, 2);

        // Enqueue scripts
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
    }

    /**
     * Load plugin dependencies
     */
    private function load_dependencies() {
        require_once JULIETAMAILS_PLUGIN_DIR . 'includes/class-email-customizer.php';
        require_once JULIETAMAILS_PLUGIN_DIR . 'includes/class-template-manager.php';
        require_once JULIETAMAILS_PLUGIN_DIR . 'admin/class-admin-interface.php';
        require_once JULIETAMAILS_PLUGIN_DIR . 'admin/class-settings-page.php';
    }

    /**
     * Initialize admin interface
     */
    private function init_admin() {
        new JulietaMails_Admin_Interface();
        new JulietaMails_Settings_Page();
    }

    /**
     * Check if WooCommerce is active
     */
    private function is_woocommerce_active() {
        return in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')));
    }

    /**
     * WooCommerce missing notice
     */
    public function woocommerce_missing_notice() {
        ?>
        <div class="error">
            <p><?php _e('Julieta Mails requiere WooCommerce para funcionar. Por favor, instala y activa WooCommerce.', 'julietamails'); ?></p>
        </div>
        <?php
    }

    /**
     * Customize email styles
     */
    public function customize_email_styles($css, $email) {
        $settings = get_option('julietamails_settings', array());

        if (empty($settings)) {
            return $css;
        }

        // Get custom colors
        $primary_color = isset($settings['primary_color']) ? $settings['primary_color'] : '#96588a';
        $secondary_color = isset($settings['secondary_color']) ? $settings['secondary_color'] : '#333333';
        $background_color = isset($settings['background_color']) ? $settings['background_color'] : '#f7f7f7';
        $text_color = isset($settings['text_color']) ? $settings['text_color'] : '#333333';
        $heading_color = isset($settings['heading_color']) ? $settings['heading_color'] : '#000000';

        // Get custom fonts
        $font_family = isset($settings['font_family']) ? $settings['font_family'] : 'Arial, sans-serif';
        $heading_font = isset($settings['heading_font']) ? $settings['heading_font'] : 'Arial, sans-serif';

        // Override CSS
        $custom_css = "
            body {
                background-color: {$background_color};
                font-family: {$font_family};
                color: {$text_color};
            }

            #wrapper {
                background-color: {$background_color};
            }

            #template_container {
                background-color: #ffffff;
            }

            #template_header {
                background-color: {$primary_color};
                color: #ffffff;
            }

            h1, h2, h3 {
                color: {$heading_color};
                font-family: {$heading_font};
            }

            #template_header h1 {
                color: #ffffff;
            }

            a {
                color: {$primary_color};
            }

            #template_footer {
                background-color: {$secondary_color};
                color: #ffffff;
            }

            .button {
                background-color: {$primary_color} !important;
                border-color: {$primary_color} !important;
            }
        ";

        // Add custom CSS if provided
        if (isset($settings['custom_css']) && !empty($settings['custom_css'])) {
            $custom_css .= "\n" . $settings['custom_css'];
        }

        return $css . $custom_css;
    }

    /**
     * Customize email header
     */
    public function customize_email_header($email_heading, $email) {
        $settings = get_option('julietamails_settings', array());

        // Add custom logo if set
        if (isset($settings['logo_url']) && !empty($settings['logo_url'])) {
            echo '<div style="text-align: center; padding: 20px 0;">';
            echo '<img src="' . esc_url($settings['logo_url']) . '" alt="' . get_bloginfo('name') . '" style="max-width: 200px; height: auto;" />';
            echo '</div>';
        }
    }

    /**
     * Customize email footer
     */
    public function customize_email_footer($email) {
        $settings = get_option('julietamails_settings', array());

        // Add custom footer text if set
        if (isset($settings['footer_text']) && !empty($settings['footer_text'])) {
            echo '<div style="text-align: center; padding: 20px; font-size: 12px;">';
            echo wp_kses_post($settings['footer_text']);
            echo '</div>';
        }
    }

    /**
     * Enqueue admin scripts
     */
    public function enqueue_admin_scripts($hook) {
        // Only load on our settings page
        if ('woocommerce_page_julietamails' !== $hook && 'toplevel_page_julietamails' !== $hook) {
            return;
        }

        // Enqueue WordPress color picker
        wp_enqueue_style('wp-color-picker');
        wp_enqueue_script('wp-color-picker');

        // Enqueue media library
        wp_enqueue_media();

        // Enqueue custom admin styles
        wp_enqueue_style(
            'julietamails-admin',
            JULIETAMAILS_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            JULIETAMAILS_VERSION
        );

        // Enqueue custom admin scripts
        wp_enqueue_script(
            'julietamails-admin',
            JULIETAMAILS_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery', 'wp-color-picker'),
            JULIETAMAILS_VERSION,
            true
        );
    }
}

/**
 * Initialize plugin
 */
function julietamails_init() {
    return JulietaMails::get_instance();
}

// Initialize plugin
add_action('plugins_loaded', 'julietamails_init');

/**
 * Activation hook
 */
register_activation_hook(__FILE__, 'julietamails_activate');
function julietamails_activate() {
    // Set default settings
    $default_settings = array(
        'primary_color' => '#96588a',
        'secondary_color' => '#333333',
        'background_color' => '#f7f7f7',
        'text_color' => '#333333',
        'heading_color' => '#000000',
        'font_family' => 'Arial, sans-serif',
        'heading_font' => 'Arial, sans-serif',
        'logo_url' => '',
        'footer_text' => '',
        'custom_css' => ''
    );

    add_option('julietamails_settings', $default_settings);
}

/**
 * Deactivation hook
 */
register_deactivation_hook(__FILE__, 'julietamails_deactivate');
function julietamails_deactivate() {
    // Cleanup if needed
}
