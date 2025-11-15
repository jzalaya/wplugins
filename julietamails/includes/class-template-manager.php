<?php
/**
 * Template Manager Class
 *
 * Manages email templates
 */

if (!defined('ABSPATH')) {
    exit;
}

class JulietaMails_Template_Manager {

    /**
     * Get default template settings
     */
    public static function get_default_settings() {
        return array(
            'primary_color' => '#96588a',
            'secondary_color' => '#333333',
            'background_color' => '#f7f7f7',
            'text_color' => '#333333',
            'heading_color' => '#000000',
            'button_color' => '#96588a',
            'button_text_color' => '#ffffff',
            'font_family' => 'Arial, sans-serif',
            'heading_font' => 'Arial, sans-serif',
            'font_size' => '14px',
            'logo_url' => '',
            'logo_width' => '200px',
            'header_text' => '',
            'footer_text' => '',
            'social_links' => array(),
            'custom_css' => '',
            'border_radius' => '3px',
            'padding' => '20px',
            'email_width' => '600px',
        );
    }

    /**
     * Get template structure options
     */
    public static function get_structure_options() {
        return array(
            'classic' => array(
                'name' => __('Clásico', 'julietamails'),
                'description' => __('Diseño tradicional con header, contenido y footer', 'julietamails'),
            ),
            'modern' => array(
                'name' => __('Moderno', 'julietamails'),
                'description' => __('Diseño limpio y minimalista', 'julietamails'),
            ),
            'boxed' => array(
                'name' => __('Encuadrado', 'julietamails'),
                'description' => __('Contenido en cajas con sombras', 'julietamails'),
            ),
            'elegant' => array(
                'name' => __('Elegante', 'julietamails'),
                'description' => __('Diseño sofisticado con espaciado amplio', 'julietamails'),
            ),
        );
    }

    /**
     * Get available fonts
     */
    public static function get_available_fonts() {
        return array(
            'Arial, sans-serif' => 'Arial',
            'Helvetica, sans-serif' => 'Helvetica',
            'Georgia, serif' => 'Georgia',
            'Times New Roman, serif' => 'Times New Roman',
            'Courier New, monospace' => 'Courier New',
            'Verdana, sans-serif' => 'Verdana',
            'Trebuchet MS, sans-serif' => 'Trebuchet MS',
            'Tahoma, sans-serif' => 'Tahoma',
            'Palatino, serif' => 'Palatino',
        );
    }

    /**
     * Save template settings
     */
    public static function save_settings($settings) {
        // Sanitize settings
        $sanitized = array();

        // Colors
        $color_fields = array('primary_color', 'secondary_color', 'background_color', 'text_color', 'heading_color', 'button_color', 'button_text_color');
        foreach ($color_fields as $field) {
            if (isset($settings[$field])) {
                $sanitized[$field] = sanitize_hex_color($settings[$field]);
            }
        }

        // Text fields
        $text_fields = array('font_family', 'heading_font', 'font_size', 'logo_width', 'border_radius', 'padding', 'email_width');
        foreach ($text_fields as $field) {
            if (isset($settings[$field])) {
                $sanitized[$field] = sanitize_text_field($settings[$field]);
            }
        }

        // URLs
        if (isset($settings['logo_url'])) {
            $sanitized['logo_url'] = esc_url_raw($settings['logo_url']);
        }

        // HTML/Text content
        if (isset($settings['header_text'])) {
            $sanitized['header_text'] = wp_kses_post($settings['header_text']);
        }

        if (isset($settings['footer_text'])) {
            $sanitized['footer_text'] = wp_kses_post($settings['footer_text']);
        }

        // CSS
        if (isset($settings['custom_css'])) {
            $sanitized['custom_css'] = wp_strip_all_tags($settings['custom_css']);
        }

        // Social links
        if (isset($settings['social_links'])) {
            $sanitized['social_links'] = array();
            foreach ($settings['social_links'] as $platform => $url) {
                $sanitized['social_links'][sanitize_key($platform)] = esc_url_raw($url);
            }
        }

        // Template structure
        if (isset($settings['template_structure'])) {
            $sanitized['template_structure'] = sanitize_key($settings['template_structure']);
        }

        return update_option('julietamails_settings', $sanitized);
    }

    /**
     * Get current settings
     */
    public static function get_settings() {
        $settings = get_option('julietamails_settings', array());
        return wp_parse_args($settings, self::get_default_settings());
    }

    /**
     * Export settings
     */
    public static function export_settings() {
        $settings = self::get_settings();
        return json_encode($settings, JSON_PRETTY_PRINT);
    }

    /**
     * Import settings
     */
    public static function import_settings($json) {
        $settings = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return false;
        }

        return self::save_settings($settings);
    }
}
