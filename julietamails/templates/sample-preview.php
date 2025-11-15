<?php
/**
 * Sample Email Preview Template
 */

if (!defined('ABSPATH')) {
    exit;
}

$settings = get_option('julietamails_settings', array());
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php _e('Vista Previa de Email', 'julietamails'); ?></title>
</head>
<body style="margin: 0; padding: 0; background-color: <?php echo esc_attr($settings['background_color']); ?>;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: <?php echo esc_attr($settings['background_color']); ?>;">
        <tr>
            <td align="center" style="padding: 40px 0;">
                <table width="<?php echo esc_attr($settings['email_width']); ?>" cellpadding="0" cellspacing="0" border="0" style="background-color: #ffffff; border-radius: <?php echo esc_attr($settings['border_radius']); ?>;">
                    <!-- Header -->
                    <tr>
                        <td align="center" style="background-color: <?php echo esc_attr($settings['primary_color']); ?>; padding: <?php echo esc_attr($settings['padding']); ?>; border-radius: <?php echo esc_attr($settings['border_radius']); ?> <?php echo esc_attr($settings['border_radius']); ?> 0 0;">
                            <?php if (!empty($settings['logo_url'])): ?>
                                <img src="<?php echo esc_url($settings['logo_url']); ?>" alt="<?php echo get_bloginfo('name'); ?>" style="max-width: <?php echo esc_attr($settings['logo_width']); ?>; height: auto; margin-bottom: 20px;" />
                            <?php endif; ?>

                            <h1 style="color: #ffffff; font-family: <?php echo esc_attr($settings['heading_font']); ?>; font-size: 28px; margin: 0;">
                                <?php _e('¡Pedido Completado!', 'julietamails'); ?>
                            </h1>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding: <?php echo esc_attr($settings['padding']); ?>; font-family: <?php echo esc_attr($settings['font_family']); ?>; color: <?php echo esc_attr($settings['text_color']); ?>;">
                            <h2 style="color: <?php echo esc_attr($settings['heading_color']); ?>; font-family: <?php echo esc_attr($settings['heading_font']); ?>; font-size: 24px; margin-top: 0;">
                                <?php _e('Hola Juan,', 'julietamails'); ?>
                            </h2>

                            <p style="line-height: 1.6; margin: 16px 0;">
                                <?php _e('¡Gracias por tu compra! Este es un ejemplo de cómo se verán tus emails personalizados.', 'julietamails'); ?>
                            </p>

                            <table width="100%" cellpadding="12" cellspacing="0" border="0" style="margin: 20px 0; border-collapse: collapse;">
                                <tr style="background-color: #f9f9f9;">
                                    <th align="left" style="border-bottom: 1px solid #e0e0e0; font-weight: bold; color: <?php echo esc_attr($settings['heading_color']); ?>;">
                                        <?php _e('Producto', 'julietamails'); ?>
                                    </th>
                                    <th align="left" style="border-bottom: 1px solid #e0e0e0; font-weight: bold; color: <?php echo esc_attr($settings['heading_color']); ?>;">
                                        <?php _e('Total', 'julietamails'); ?>
                                    </th>
                                </tr>
                                <tr>
                                    <td style="border-bottom: 1px solid #e0e0e0;">
                                        <?php _e('Producto de Ejemplo', 'julietamails'); ?>
                                    </td>
                                    <td style="border-bottom: 1px solid #e0e0e0;">$50.00</td>
                                </tr>
                            </table>

                            <p align="center" style="margin: 20px 0;">
                                <a href="#" style="display: inline-block; background-color: <?php echo esc_attr($settings['button_color']); ?>; color: <?php echo esc_attr($settings['button_text_color']); ?>; padding: 12px 24px; text-decoration: none; border-radius: <?php echo esc_attr($settings['border_radius']); ?>; font-weight: bold;">
                                    <?php _e('Ver Pedido', 'julietamails'); ?>
                                </a>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background-color: <?php echo esc_attr($settings['secondary_color']); ?>; color: #ffffff; padding: <?php echo esc_attr($settings['padding']); ?>; font-size: 12px; border-radius: 0 0 <?php echo esc_attr($settings['border_radius']); ?> <?php echo esc_attr($settings['border_radius']); ?>;">
                            <?php if (!empty($settings['footer_text'])): ?>
                                <?php echo wp_kses_post($settings['footer_text']); ?>
                            <?php else: ?>
                                <p style="margin: 8px 0; color: #ffffff;">
                                    <?php echo get_bloginfo('name'); ?>
                                </p>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
