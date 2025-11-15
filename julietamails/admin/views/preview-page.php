<?php
/**
 * Preview Page View
 */

if (!defined('ABSPATH')) {
    exit;
}

$settings = JulietaMails_Template_Manager::get_settings();
$email_types = JulietaMails_Email_Customizer::get_email_types();
$selected_email = isset($_GET['email_type']) ? sanitize_text_field($_GET['email_type']) : 'customer_completed_order';
$is_iframe = isset($_GET['iframe']) && $_GET['iframe'] === '1';
?>

<?php if (!$is_iframe): ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php _e('Vista Previa de Email', 'julietamails'); ?></title>
    <?php wp_head(); ?>
</head>
<body class="julietamails-preview-body">
    <div class="julietamails-preview-header">
        <h1><?php _e('Vista Previa de Email', 'julietamails'); ?></h1>
        <select id="julietamails-email-type-selector">
            <?php foreach ($email_types as $type => $name): ?>
                <option value="<?php echo esc_attr($type); ?>" <?php selected($selected_email, $type); ?>>
                    <?php echo esc_html($name); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <a href="<?php echo admin_url('admin.php?page=julietamails'); ?>" class="button">
            <?php _e('Volver a Configuración', 'julietamails'); ?>
        </a>
    </div>
<?php endif; ?>

<div class="julietamails-email-preview">
    <?php echo wp_kses_post($this->render_sample_email($settings)); ?>
</div>

<?php if (!$is_iframe): ?>
    <?php wp_footer(); ?>
</body>
</html>
<?php endif; ?>

<?php
// Helper function to render sample email
function render_sample_email($settings) {
    ob_start();
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
            body {
                margin: 0;
                padding: 0;
                background-color: <?php echo esc_attr($settings['background_color']); ?>;
                font-family: <?php echo esc_attr($settings['font_family']); ?>;
                font-size: <?php echo esc_attr($settings['font_size']); ?>;
                color: <?php echo esc_attr($settings['text_color']); ?>;
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
            }

            #wrapper {
                width: 100%;
                background-color: <?php echo esc_attr($settings['background_color']); ?>;
                padding: 40px 0;
            }

            #template_container {
                max-width: <?php echo esc_attr($settings['email_width']); ?>;
                margin: 0 auto;
                background-color: #ffffff;
                border-radius: <?php echo esc_attr($settings['border_radius']); ?>;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                overflow: hidden;
            }

            #template_header {
                background-color: <?php echo esc_attr($settings['primary_color']); ?>;
                color: #ffffff;
                padding: <?php echo esc_attr($settings['padding']); ?>;
                text-align: center;
            }

            #template_header h1 {
                margin: 0;
                font-family: <?php echo esc_attr($settings['heading_font']); ?>;
                color: #ffffff;
                font-size: 28px;
            }

            #body_content {
                padding: <?php echo esc_attr($settings['padding']); ?>;
            }

            #body_content h2 {
                color: <?php echo esc_attr($settings['heading_color']); ?>;
                font-family: <?php echo esc_attr($settings['heading_font']); ?>;
                font-size: 24px;
                margin-top: 0;
            }

            #body_content h3 {
                color: <?php echo esc_attr($settings['heading_color']); ?>;
                font-family: <?php echo esc_attr($settings['heading_font']); ?>;
                font-size: 18px;
            }

            #body_content p {
                line-height: 1.6;
                margin: 16px 0;
            }

            #body_content a {
                color: <?php echo esc_attr($settings['primary_color']); ?>;
                text-decoration: none;
            }

            .button {
                display: inline-block;
                background-color: <?php echo esc_attr($settings['button_color']); ?>;
                color: <?php echo esc_attr($settings['button_text_color']); ?> !important;
                padding: 12px 24px;
                text-decoration: none;
                border-radius: <?php echo esc_attr($settings['border_radius']); ?>;
                font-weight: bold;
                margin: 16px 0;
            }

            #template_footer {
                background-color: <?php echo esc_attr($settings['secondary_color']); ?>;
                color: #ffffff;
                padding: <?php echo esc_attr($settings['padding']); ?>;
                text-align: center;
                font-size: 12px;
            }

            #template_footer p {
                margin: 8px 0;
                color: #ffffff;
            }

            #template_footer a {
                color: #ffffff;
                text-decoration: underline;
            }

            .order-details {
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
            }

            .order-details th,
            .order-details td {
                padding: 12px;
                text-align: left;
                border-bottom: 1px solid #e0e0e0;
            }

            .order-details th {
                background-color: #f9f9f9;
                font-weight: bold;
                color: <?php echo esc_attr($settings['heading_color']); ?>;
            }

            .order-total {
                font-weight: bold;
                font-size: 16px;
                color: <?php echo esc_attr($settings['primary_color']); ?>;
            }
        </style>
    </head>
    <body>
        <div id="wrapper">
            <div id="template_container">
                <div id="template_header">
                    <?php if (!empty($settings['logo_url'])): ?>
                        <img src="<?php echo esc_url($settings['logo_url']); ?>"
                             alt="<?php echo get_bloginfo('name'); ?>"
                             style="max-width: <?php echo esc_attr($settings['logo_width']); ?>; height: auto; margin-bottom: 20px;" />
                    <?php endif; ?>

                    <?php if (!empty($settings['header_text'])): ?>
                        <div style="margin: 10px 0; font-size: 14px;">
                            <?php echo wp_kses_post($settings['header_text']); ?>
                        </div>
                    <?php endif; ?>

                    <h1><?php _e('¡Pedido Completado!', 'julietamails'); ?></h1>
                </div>

                <div id="body_content">
                    <h2><?php _e('Hola Juan Pérez,', 'julietamails'); ?></h2>

                    <p><?php _e('¡Gracias por tu compra! Tu pedido ha sido completado exitosamente.', 'julietamails'); ?></p>

                    <h3><?php _e('Detalles del Pedido #12345', 'julietamails'); ?></h3>

                    <table class="order-details">
                        <thead>
                            <tr>
                                <th><?php _e('Producto', 'julietamails'); ?></th>
                                <th><?php _e('Cantidad', 'julietamails'); ?></th>
                                <th><?php _e('Precio', 'julietamails'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><?php _e('Producto de Ejemplo 1', 'julietamails'); ?></td>
                                <td>2</td>
                                <td>$50.00</td>
                            </tr>
                            <tr>
                                <td><?php _e('Producto de Ejemplo 2', 'julietamails'); ?></td>
                                <td>1</td>
                                <td>$30.00</td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong><?php _e('Total', 'julietamails'); ?></strong></td>
                                <td class="order-total">$80.00</td>
                            </tr>
                        </tbody>
                    </table>

                    <p>
                        <a href="#" class="button"><?php _e('Ver Pedido', 'julietamails'); ?></a>
                    </p>

                    <h3><?php _e('Información de Envío', 'julietamails'); ?></h3>
                    <p>
                        Juan Pérez<br>
                        Calle Principal 123<br>
                        Ciudad, CP 12345<br>
                        España
                    </p>

                    <p><?php _e('Si tienes alguna pregunta, no dudes en contactarnos.', 'julietamails'); ?></p>

                    <p><?php _e('¡Gracias por tu compra!', 'julietamails'); ?></p>
                </div>

                <div id="template_footer">
                    <?php if (!empty($settings['footer_text'])): ?>
                        <?php echo wp_kses_post($settings['footer_text']); ?>
                    <?php else: ?>
                        <p><?php echo get_bloginfo('name'); ?></p>
                        <p><?php _e('Este es un correo electrónico automático, por favor no responda a este mensaje.', 'julietamails'); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
    return ob_get_clean();
}
?>
