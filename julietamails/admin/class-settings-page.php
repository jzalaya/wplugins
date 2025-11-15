<?php
/**
 * Settings Page Class
 *
 * Renders the settings page interface
 */

if (!defined('ABSPATH')) {
    exit;
}

class JulietaMails_Settings_Page {

    /**
     * Constructor
     */
    public function __construct() {
        // Settings page is rendered via admin interface
    }

    /**
     * Render color picker field
     */
    public static function render_color_picker($id, $label, $value, $description = '') {
        ?>
        <div class="julietamails-field">
            <label for="<?php echo esc_attr($id); ?>">
                <?php echo esc_html($label); ?>
            </label>
            <input type="text"
                   id="<?php echo esc_attr($id); ?>"
                   name="julietamails[<?php echo esc_attr($id); ?>]"
                   value="<?php echo esc_attr($value); ?>"
                   class="julietamails-color-picker" />
            <?php if ($description): ?>
                <p class="description"><?php echo esc_html($description); ?></p>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Render text field
     */
    public static function render_text_field($id, $label, $value, $description = '', $placeholder = '') {
        ?>
        <div class="julietamails-field">
            <label for="<?php echo esc_attr($id); ?>">
                <?php echo esc_html($label); ?>
            </label>
            <input type="text"
                   id="<?php echo esc_attr($id); ?>"
                   name="julietamails[<?php echo esc_attr($id); ?>]"
                   value="<?php echo esc_attr($value); ?>"
                   placeholder="<?php echo esc_attr($placeholder); ?>"
                   class="regular-text" />
            <?php if ($description): ?>
                <p class="description"><?php echo esc_html($description); ?></p>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Render textarea field
     */
    public static function render_textarea_field($id, $label, $value, $description = '', $rows = 5) {
        ?>
        <div class="julietamails-field">
            <label for="<?php echo esc_attr($id); ?>">
                <?php echo esc_html($label); ?>
            </label>
            <textarea id="<?php echo esc_attr($id); ?>"
                      name="julietamails[<?php echo esc_attr($id); ?>]"
                      rows="<?php echo esc_attr($rows); ?>"
                      class="large-text"><?php echo esc_textarea($value); ?></textarea>
            <?php if ($description): ?>
                <p class="description"><?php echo esc_html($description); ?></p>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Render select field
     */
    public static function render_select_field($id, $label, $value, $options, $description = '') {
        ?>
        <div class="julietamails-field">
            <label for="<?php echo esc_attr($id); ?>">
                <?php echo esc_html($label); ?>
            </label>
            <select id="<?php echo esc_attr($id); ?>"
                    name="julietamails[<?php echo esc_attr($id); ?>]"
                    class="regular-text">
                <?php foreach ($options as $option_value => $option_label): ?>
                    <option value="<?php echo esc_attr($option_value); ?>"
                            <?php selected($value, $option_value); ?>>
                        <?php echo esc_html($option_label); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if ($description): ?>
                <p class="description"><?php echo esc_html($description); ?></p>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Render image upload field
     */
    public static function render_image_upload($id, $label, $value, $description = '') {
        ?>
        <div class="julietamails-field julietamails-image-upload">
            <label for="<?php echo esc_attr($id); ?>">
                <?php echo esc_html($label); ?>
            </label>
            <div class="julietamails-image-preview">
                <?php if ($value): ?>
                    <img src="<?php echo esc_url($value); ?>" alt="Preview" style="max-width: 200px; height: auto;" />
                <?php endif; ?>
            </div>
            <input type="text"
                   id="<?php echo esc_attr($id); ?>"
                   name="julietamails[<?php echo esc_attr($id); ?>]"
                   value="<?php echo esc_attr($value); ?>"
                   class="regular-text julietamails-image-url" />
            <button type="button" class="button julietamails-upload-image">
                <?php _e('Subir Imagen', 'julietamails'); ?>
            </button>
            <button type="button" class="button julietamails-remove-image">
                <?php _e('Eliminar', 'julietamails'); ?>
            </button>
            <?php if ($description): ?>
                <p class="description"><?php echo esc_html($description); ?></p>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Render code editor field
     */
    public static function render_code_editor($id, $label, $value, $description = '') {
        ?>
        <div class="julietamails-field">
            <label for="<?php echo esc_attr($id); ?>">
                <?php echo esc_html($label); ?>
            </label>
            <textarea id="<?php echo esc_attr($id); ?>"
                      name="julietamails[<?php echo esc_attr($id); ?>]"
                      rows="10"
                      class="large-text code julietamails-code-editor"><?php echo esc_textarea($value); ?></textarea>
            <?php if ($description): ?>
                <p class="description"><?php echo esc_html($description); ?></p>
            <?php endif; ?>
        </div>
        <?php
    }
}
