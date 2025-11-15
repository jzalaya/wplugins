<?php
/**
 * Email Customizer Class
 *
 * Handles email customization logic
 */

if (!defined('ABSPATH')) {
    exit;
}

class JulietaMails_Email_Customizer {

    /**
     * Constructor
     */
    public function __construct() {
        add_filter('woocommerce_locate_template', array($this, 'locate_custom_template'), 10, 3);
    }

    /**
     * Locate custom email template
     */
    public function locate_custom_template($template, $template_name, $template_path) {
        // Only customize email templates
        if (strpos($template_name, 'emails/') === false) {
            return $template;
        }

        $custom_template = JULIETAMAILS_PLUGIN_DIR . 'templates/' . $template_name;

        if (file_exists($custom_template)) {
            return $custom_template;
        }

        return $template;
    }

    /**
     * Get available email types
     */
    public static function get_email_types() {
        return array(
            'new_order' => __('Nuevo Pedido', 'julietamails'),
            'cancelled_order' => __('Pedido Cancelado', 'julietamails'),
            'failed_order' => __('Pedido Fallido', 'julietamails'),
            'customer_on_hold_order' => __('Pedido en Espera', 'julietamails'),
            'customer_processing_order' => __('Pedido en Proceso', 'julietamails'),
            'customer_completed_order' => __('Pedido Completado', 'julietamails'),
            'customer_refunded_order' => __('Pedido Reembolsado', 'julietamails'),
            'customer_invoice' => __('Factura del Cliente', 'julietamails'),
            'customer_note' => __('Nota del Cliente', 'julietamails'),
            'customer_reset_password' => __('Restablecer Contraseña', 'julietamails'),
            'customer_new_account' => __('Nueva Cuenta', 'julietamails'),
        );
    }

    /**
     * Generate email preview
     */
    public static function generate_preview($email_type = 'customer_completed_order') {
        // Get WooCommerce mailer
        $mailer = WC()->mailer();
        $emails = $mailer->get_emails();

        // Find the email object
        $email_object = null;
        foreach ($emails as $email) {
            if ($email->id === $email_type) {
                $email_object = $email;
                break;
            }
        }

        if (!$email_object) {
            return '<p>Email type not found.</p>';
        }

        // Get sample order for preview
        $orders = wc_get_orders(array('limit' => 1, 'orderby' => 'date', 'order' => 'DESC'));

        if (empty($orders)) {
            // Create sample data if no orders exist
            return self::generate_sample_preview($email_type);
        }

        $order = $orders[0];

        // Get email content
        ob_start();

        // Temporarily override the order for preview
        switch ($email_type) {
            case 'customer_completed_order':
            case 'customer_processing_order':
            case 'customer_on_hold_order':
            case 'customer_invoice':
                $content = $email_object->get_content_html();
                break;
            default:
                $content = $email_object->get_content_html();
                break;
        }

        $preview = ob_get_clean();

        return $content ? $content : self::generate_sample_preview($email_type);
    }

    /**
     * Generate sample preview without order
     */
    private static function generate_sample_preview($email_type) {
        $settings = get_option('julietamails_settings', array());

        ob_start();
        include JULIETAMAILS_PLUGIN_DIR . 'templates/sample-preview.php';
        return ob_get_clean();
    }

    /**
     * Apply custom styles to email
     */
    public static function apply_custom_styles($css) {
        $settings = get_option('julietamails_settings', array());

        if (empty($settings)) {
            return $css;
        }

        // Build custom CSS from settings
        $custom_css = '';

        if (isset($settings['primary_color'])) {
            $custom_css .= "#template_header { background-color: {$settings['primary_color']}; }\n";
        }

        if (isset($settings['custom_css'])) {
            $custom_css .= $settings['custom_css'];
        }

        return $css . $custom_css;
    }
}

new JulietaMails_Email_Customizer();
