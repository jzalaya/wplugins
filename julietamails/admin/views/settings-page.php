<?php
/**
 * Settings Page View
 */

if (!defined('ABSPATH')) {
    exit;
}

$settings = JulietaMails_Template_Manager::get_settings();
$fonts = JulietaMails_Template_Manager::get_available_fonts();
$structures = JulietaMails_Template_Manager::get_structure_options();
?>

<div class="wrap julietamails-wrap">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

    <?php settings_errors('julietamails_messages'); ?>

    <div class="julietamails-container">
        <div class="julietamails-sidebar">
            <form method="post" action="" enctype="multipart/form-data">
                <?php wp_nonce_field('julietamails_save_settings', 'julietamails_nonce'); ?>
                <input type="hidden" name="julietamails_action" value="save_settings" />

                <div class="julietamails-tabs">
                    <button type="button" class="julietamails-tab active" data-tab="colors">
                        <span class="dashicons dashicons-admin-appearance"></span>
                        <?php _e('Colores', 'julietamails'); ?>
                    </button>
                    <button type="button" class="julietamails-tab" data-tab="typography">
                        <span class="dashicons dashicons-editor-textcolor"></span>
                        <?php _e('Tipografía', 'julietamails'); ?>
                    </button>
                    <button type="button" class="julietamails-tab" data-tab="branding">
                        <span class="dashicons dashicons-format-image"></span>
                        <?php _e('Marca', 'julietamails'); ?>
                    </button>
                    <button type="button" class="julietamails-tab" data-tab="structure">
                        <span class="dashicons dashicons-layout"></span>
                        <?php _e('Estructura', 'julietamails'); ?>
                    </button>
                    <button type="button" class="julietamails-tab" data-tab="content">
                        <span class="dashicons dashicons-edit"></span>
                        <?php _e('Contenido', 'julietamails'); ?>
                    </button>
                    <button type="button" class="julietamails-tab" data-tab="advanced">
                        <span class="dashicons dashicons-admin-generic"></span>
                        <?php _e('Avanzado', 'julietamails'); ?>
                    </button>
                </div>

                <!-- Colors Tab -->
                <div class="julietamails-tab-content active" id="tab-colors">
                    <h2><?php _e('Personalizar Colores', 'julietamails'); ?></h2>
                    <p class="description"><?php _e('Define la paleta de colores para tus emails.', 'julietamails'); ?></p>

                    <?php
                    JulietaMails_Settings_Page::render_color_picker(
                        'primary_color',
                        __('Color Primario', 'julietamails'),
                        $settings['primary_color'],
                        __('Color principal usado en header y botones.', 'julietamails')
                    );

                    JulietaMails_Settings_Page::render_color_picker(
                        'secondary_color',
                        __('Color Secundario', 'julietamails'),
                        $settings['secondary_color'],
                        __('Color usado en footer y elementos secundarios.', 'julietamails')
                    );

                    JulietaMails_Settings_Page::render_color_picker(
                        'background_color',
                        __('Color de Fondo', 'julietamails'),
                        $settings['background_color'],
                        __('Color de fondo del email.', 'julietamails')
                    );

                    JulietaMails_Settings_Page::render_color_picker(
                        'text_color',
                        __('Color de Texto', 'julietamails'),
                        $settings['text_color'],
                        __('Color principal del texto.', 'julietamails')
                    );

                    JulietaMails_Settings_Page::render_color_picker(
                        'heading_color',
                        __('Color de Títulos', 'julietamails'),
                        $settings['heading_color'],
                        __('Color de los títulos y encabezados.', 'julietamails')
                    );

                    JulietaMails_Settings_Page::render_color_picker(
                        'button_color',
                        __('Color de Botones', 'julietamails'),
                        $settings['button_color'],
                        __('Color de fondo de los botones.', 'julietamails')
                    );

                    JulietaMails_Settings_Page::render_color_picker(
                        'button_text_color',
                        __('Color de Texto de Botones', 'julietamails'),
                        $settings['button_text_color'],
                        __('Color del texto en los botones.', 'julietamails')
                    );
                    ?>
                </div>

                <!-- Typography Tab -->
                <div class="julietamails-tab-content" id="tab-typography">
                    <h2><?php _e('Tipografía', 'julietamails'); ?></h2>
                    <p class="description"><?php _e('Personaliza las fuentes de tus emails.', 'julietamails'); ?></p>

                    <?php
                    JulietaMails_Settings_Page::render_select_field(
                        'font_family',
                        __('Fuente Principal', 'julietamails'),
                        $settings['font_family'],
                        $fonts,
                        __('Fuente usada para el texto del cuerpo.', 'julietamails')
                    );

                    JulietaMails_Settings_Page::render_select_field(
                        'heading_font',
                        __('Fuente de Títulos', 'julietamails'),
                        $settings['heading_font'],
                        $fonts,
                        __('Fuente usada para títulos y encabezados.', 'julietamails')
                    );

                    JulietaMails_Settings_Page::render_text_field(
                        'font_size',
                        __('Tamaño de Fuente', 'julietamails'),
                        $settings['font_size'],
                        __('Tamaño base de fuente (ej: 14px, 1em).', 'julietamails'),
                        '14px'
                    );
                    ?>
                </div>

                <!-- Branding Tab -->
                <div class="julietamails-tab-content" id="tab-branding">
                    <h2><?php _e('Marca', 'julietamails'); ?></h2>
                    <p class="description"><?php _e('Añade tu logo y elementos de marca.', 'julietamails'); ?></p>

                    <?php
                    JulietaMails_Settings_Page::render_image_upload(
                        'logo_url',
                        __('Logo', 'julietamails'),
                        $settings['logo_url'],
                        __('Logo que aparecerá en el header del email.', 'julietamails')
                    );

                    JulietaMails_Settings_Page::render_text_field(
                        'logo_width',
                        __('Ancho del Logo', 'julietamails'),
                        $settings['logo_width'],
                        __('Ancho máximo del logo (ej: 200px).', 'julietamails'),
                        '200px'
                    );
                    ?>
                </div>

                <!-- Structure Tab -->
                <div class="julietamails-tab-content" id="tab-structure">
                    <h2><?php _e('Estructura', 'julietamails'); ?></h2>
                    <p class="description"><?php _e('Personaliza el diseño y estructura del email.', 'julietamails'); ?></p>

                    <?php
                    JulietaMails_Settings_Page::render_text_field(
                        'email_width',
                        __('Ancho del Email', 'julietamails'),
                        $settings['email_width'],
                        __('Ancho máximo del email (ej: 600px).', 'julietamails'),
                        '600px'
                    );

                    JulietaMails_Settings_Page::render_text_field(
                        'padding',
                        __('Espaciado Interno', 'julietamails'),
                        $settings['padding'],
                        __('Padding interno de las secciones (ej: 20px).', 'julietamails'),
                        '20px'
                    );

                    JulietaMails_Settings_Page::render_text_field(
                        'border_radius',
                        __('Radio de Bordes', 'julietamails'),
                        $settings['border_radius'],
                        __('Redondeo de esquinas (ej: 3px).', 'julietamails'),
                        '3px'
                    );
                    ?>
                </div>

                <!-- Content Tab -->
                <div class="julietamails-tab-content" id="tab-content">
                    <h2><?php _e('Contenido', 'julietamails'); ?></h2>
                    <p class="description"><?php _e('Personaliza el contenido de header y footer.', 'julietamails'); ?></p>

                    <?php
                    JulietaMails_Settings_Page::render_textarea_field(
                        'header_text',
                        __('Texto del Header', 'julietamails'),
                        $settings['header_text'],
                        __('Texto adicional que aparecerá en el header.', 'julietamails'),
                        3
                    );

                    JulietaMails_Settings_Page::render_textarea_field(
                        'footer_text',
                        __('Texto del Footer', 'julietamails'),
                        $settings['footer_text'],
                        __('Texto del footer (información de contacto, dirección, etc).', 'julietamails'),
                        5
                    );
                    ?>
                </div>

                <!-- Advanced Tab -->
                <div class="julietamails-tab-content" id="tab-advanced">
                    <h2><?php _e('Configuración Avanzada', 'julietamails'); ?></h2>
                    <p class="description"><?php _e('CSS personalizado para usuarios avanzados.', 'julietamails'); ?></p>

                    <?php
                    JulietaMails_Settings_Page::render_code_editor(
                        'custom_css',
                        __('CSS Personalizado', 'julietamails'),
                        $settings['custom_css'],
                        __('CSS adicional que se aplicará a los emails.', 'julietamails')
                    );
                    ?>
                </div>

                <div class="julietamails-actions">
                    <?php submit_button(__('Guardar Cambios', 'julietamails'), 'primary', 'submit', false); ?>
                    <a href="<?php echo admin_url('admin.php?page=julietamails-preview'); ?>" class="button button-secondary" target="_blank">
                        <?php _e('Ver Vista Previa', 'julietamails'); ?>
                    </a>
                </div>
            </form>

            <div class="julietamails-utilities">
                <h3><?php _e('Utilidades', 'julietamails'); ?></h3>

                <form method="post" action="">
                    <?php wp_nonce_field('julietamails_save_settings', 'julietamails_nonce'); ?>
                    <input type="hidden" name="julietamails_action" value="reset_settings" />
                    <button type="submit" class="button" onclick="return confirm('¿Estás seguro de restablecer la configuración?');">
                        <?php _e('Restablecer Valores', 'julietamails'); ?>
                    </button>
                </form>

                <form method="post" action="">
                    <?php wp_nonce_field('julietamails_save_settings', 'julietamails_nonce'); ?>
                    <input type="hidden" name="julietamails_action" value="export_settings" />
                    <button type="submit" class="button">
                        <?php _e('Exportar Configuración', 'julietamails'); ?>
                    </button>
                </form>

                <form method="post" action="" enctype="multipart/form-data">
                    <?php wp_nonce_field('julietamails_save_settings', 'julietamails_nonce'); ?>
                    <input type="hidden" name="julietamails_action" value="import_settings" />
                    <input type="file" name="julietamails_import" accept=".json" />
                    <button type="submit" class="button">
                        <?php _e('Importar Configuración', 'julietamails'); ?>
                    </button>
                </form>
            </div>
        </div>

        <div class="julietamails-preview-panel">
            <h2><?php _e('Vista Previa en Vivo', 'julietamails'); ?></h2>
            <div class="julietamails-device-preview">
                <iframe id="julietamails-preview-frame" src="<?php echo admin_url('admin.php?page=julietamails-preview&iframe=1'); ?>"></iframe>
            </div>
        </div>
    </div>
</div>
