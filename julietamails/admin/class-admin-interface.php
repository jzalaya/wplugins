<?php
/**
 * Admin Interface Class
 *
 * Handles admin menu and interface
 */

if (!defined('ABSPATH')) {
    exit;
}

class JulietaMails_Admin_Interface {

    /**
     * Constructor
     */
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'handle_actions'));
    }

    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_menu_page(
            __('Julieta Mails', 'julietamails'),
            __('Julieta Mails', 'julietamails'),
            'manage_woocommerce',
            'julietamails',
            array($this, 'render_main_page'),
            'dashicons-email-alt',
            56
        );

        add_submenu_page(
            'julietamails',
            __('Configuración', 'julietamails'),
            __('Configuración', 'julietamails'),
            'manage_woocommerce',
            'julietamails',
            array($this, 'render_main_page')
        );

        add_submenu_page(
            'julietamails',
            __('Vista Previa', 'julietamails'),
            __('Vista Previa', 'julietamails'),
            'manage_woocommerce',
            'julietamails-preview',
            array($this, 'render_preview_page')
        );
    }

    /**
     * Handle admin actions
     */
    public function handle_actions() {
        if (!isset($_POST['julietamails_nonce']) || !wp_verify_nonce($_POST['julietamails_nonce'], 'julietamails_save_settings')) {
            return;
        }

        if (isset($_POST['julietamails_action'])) {
            switch ($_POST['julietamails_action']) {
                case 'save_settings':
                    $this->save_settings();
                    break;
                case 'reset_settings':
                    $this->reset_settings();
                    break;
                case 'export_settings':
                    $this->export_settings();
                    break;
                case 'import_settings':
                    $this->import_settings();
                    break;
            }
        }
    }

    /**
     * Save settings
     */
    private function save_settings() {
        if (!current_user_can('manage_woocommerce')) {
            return;
        }

        $settings = isset($_POST['julietamails']) ? $_POST['julietamails'] : array();
        JulietaMails_Template_Manager::save_settings($settings);

        add_settings_error(
            'julietamails_messages',
            'julietamails_message',
            __('Configuración guardada correctamente.', 'julietamails'),
            'updated'
        );
    }

    /**
     * Reset settings
     */
    private function reset_settings() {
        if (!current_user_can('manage_woocommerce')) {
            return;
        }

        $defaults = JulietaMails_Template_Manager::get_default_settings();
        update_option('julietamails_settings', $defaults);

        add_settings_error(
            'julietamails_messages',
            'julietamails_message',
            __('Configuración restablecida a valores por defecto.', 'julietamails'),
            'updated'
        );
    }

    /**
     * Export settings
     */
    private function export_settings() {
        if (!current_user_can('manage_woocommerce')) {
            return;
        }

        $json = JulietaMails_Template_Manager::export_settings();
        $filename = 'julietamails-settings-' . date('Y-m-d') . '.json';

        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo $json;
        exit;
    }

    /**
     * Import settings
     */
    private function import_settings() {
        if (!current_user_can('manage_woocommerce')) {
            return;
        }

        if (!isset($_FILES['julietamails_import']) || $_FILES['julietamails_import']['error'] !== UPLOAD_ERR_OK) {
            add_settings_error(
                'julietamails_messages',
                'julietamails_message',
                __('Error al importar el archivo.', 'julietamails'),
                'error'
            );
            return;
        }

        $json = file_get_contents($_FILES['julietamails_import']['tmp_name']);

        if (JulietaMails_Template_Manager::import_settings($json)) {
            add_settings_error(
                'julietamails_messages',
                'julietamails_message',
                __('Configuración importada correctamente.', 'julietamails'),
                'updated'
            );
        } else {
            add_settings_error(
                'julietamails_messages',
                'julietamails_message',
                __('Error al importar la configuración.', 'julietamails'),
                'error'
            );
        }
    }

    /**
     * Render main settings page
     */
    public function render_main_page() {
        if (!current_user_can('manage_woocommerce')) {
            return;
        }

        include JULIETAMAILS_PLUGIN_DIR . 'admin/views/settings-page.php';
    }

    /**
     * Render preview page
     */
    public function render_preview_page() {
        if (!current_user_can('manage_woocommerce')) {
            return;
        }

        include JULIETAMAILS_PLUGIN_DIR . 'admin/views/preview-page.php';
    }
}
