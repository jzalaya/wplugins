/**
 * Julieta Mails - Admin JavaScript
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        // Initialize components
        initTabs();
        initColorPickers();
        initImageUpload();
        initLivePreview();
        initEmailTypeSelector();
    });

    /**
     * Initialize tabs
     */
    function initTabs() {
        $('.julietamails-tab').on('click', function(e) {
            e.preventDefault();

            var tab = $(this).data('tab');

            // Remove active class from all tabs and content
            $('.julietamails-tab').removeClass('active');
            $('.julietamails-tab-content').removeClass('active');

            // Add active class to clicked tab and corresponding content
            $(this).addClass('active');
            $('#tab-' + tab).addClass('active');
        });
    }

    /**
     * Initialize color pickers
     */
    function initColorPickers() {
        if ($.fn.wpColorPicker) {
            $('.julietamails-color-picker').wpColorPicker({
                change: function(event, ui) {
                    // Trigger live preview update
                    updateLivePreview();
                },
                clear: function() {
                    updateLivePreview();
                }
            });
        }
    }

    /**
     * Initialize image upload
     */
    function initImageUpload() {
        var mediaUploader;

        $('.julietamails-upload-image').on('click', function(e) {
            e.preventDefault();

            var button = $(this);
            var field = button.siblings('.julietamails-image-url');
            var preview = button.siblings('.julietamails-image-preview');

            // If the uploader object has already been created, reopen the dialog
            if (mediaUploader) {
                mediaUploader.open();
                return;
            }

            // Extend the wp.media object
            mediaUploader = wp.media({
                title: 'Seleccionar Imagen',
                button: {
                    text: 'Usar esta imagen'
                },
                multiple: false
            });

            // When a file is selected, run a callback
            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                field.val(attachment.url);
                preview.html('<img src="' + attachment.url + '" alt="Preview" style="max-width: 200px; height: auto;" />');
                updateLivePreview();
            });

            // Open the uploader dialog
            mediaUploader.open();
        });

        // Remove image
        $('.julietamails-remove-image').on('click', function(e) {
            e.preventDefault();

            var button = $(this);
            var field = button.siblings('.julietamails-image-url');
            var preview = button.siblings('.julietamails-image-preview');

            field.val('');
            preview.html('');
            updateLivePreview();
        });
    }

    /**
     * Initialize live preview
     */
    function initLivePreview() {
        // Listen to form changes
        $('.julietamails-field input, .julietamails-field select, .julietamails-field textarea').on('change keyup', function() {
            debounce(updateLivePreview, 500)();
        });
    }

    /**
     * Update live preview iframe
     */
    function updateLivePreview() {
        var iframe = $('#julietamails-preview-frame');

        if (iframe.length === 0) {
            return;
        }

        // Collect all settings
        var settings = {};

        $('.julietamails-field input, .julietamails-field select, .julietamails-field textarea').each(function() {
            var name = $(this).attr('name');
            if (name && name.indexOf('julietamails[') === 0) {
                var key = name.replace('julietamails[', '').replace(']', '');
                settings[key] = $(this).val();
            }
        });

        // Update iframe styles
        try {
            var iframeDoc = iframe[0].contentDocument || iframe[0].contentWindow.document;
            var iframeBody = $(iframeDoc).find('body');

            // Apply background color
            if (settings.background_color) {
                iframeBody.css('background-color', settings.background_color);
            }

            // Apply primary color to header
            if (settings.primary_color) {
                $(iframeDoc).find('#template_header').css('background-color', settings.primary_color);
            }

            // Apply secondary color to footer
            if (settings.secondary_color) {
                $(iframeDoc).find('#template_footer').css('background-color', settings.secondary_color);
            }

            // Apply text color
            if (settings.text_color) {
                iframeBody.css('color', settings.text_color);
            }

            // Apply font family
            if (settings.font_family) {
                iframeBody.css('font-family', settings.font_family);
            }

            // Apply heading font
            if (settings.heading_font) {
                $(iframeDoc).find('h1, h2, h3, h4, h5, h6').css('font-family', settings.heading_font);
            }

            // Apply heading color
            if (settings.heading_color) {
                $(iframeDoc).find('h2, h3').css('color', settings.heading_color);
            }

            // Apply button colors
            if (settings.button_color) {
                $(iframeDoc).find('.button').css('background-color', settings.button_color);
            }

            if (settings.button_text_color) {
                $(iframeDoc).find('.button').css('color', settings.button_text_color);
            }

            // Update logo
            if (settings.logo_url) {
                var logoImg = $(iframeDoc).find('#template_header img');
                if (logoImg.length === 0) {
                    $(iframeDoc).find('#template_header').prepend(
                        '<img src="' + settings.logo_url + '" alt="Logo" style="max-width: ' +
                        (settings.logo_width || '200px') + '; height: auto; margin-bottom: 20px;" />'
                    );
                } else {
                    logoImg.attr('src', settings.logo_url);
                    logoImg.css('max-width', settings.logo_width || '200px');
                }
            }

            // Update footer text
            if (settings.footer_text) {
                $(iframeDoc).find('#template_footer').html(settings.footer_text);
            }

        } catch (e) {
            console.error('Error updating preview:', e);
        }
    }

    /**
     * Initialize email type selector
     */
    function initEmailTypeSelector() {
        $('#julietamails-email-type-selector').on('change', function() {
            var emailType = $(this).val();
            var currentUrl = window.location.href;
            var newUrl = updateQueryStringParameter(currentUrl, 'email_type', emailType);
            window.location.href = newUrl;
        });
    }

    /**
     * Update query string parameter
     */
    function updateQueryStringParameter(uri, key, value) {
        var re = new RegExp("([?&])" + key + "=.*?(&|$)", "i");
        var separator = uri.indexOf('?') !== -1 ? "&" : "?";

        if (uri.match(re)) {
            return uri.replace(re, '$1' + key + "=" + value + '$2');
        } else {
            return uri + separator + key + "=" + value;
        }
    }

    /**
     * Debounce function
     */
    function debounce(func, wait) {
        var timeout;
        return function() {
            var context = this;
            var args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(function() {
                func.apply(context, args);
            }, wait);
        };
    }

    /**
     * Show loading indicator
     */
    function showLoading() {
        if ($('.julietamails-loading').length === 0) {
            $('.julietamails-preview-panel').prepend('<div class="julietamails-loading"></div>');
        }
    }

    /**
     * Hide loading indicator
     */
    function hideLoading() {
        $('.julietamails-loading').remove();
    }

    /**
     * Show notification
     */
    function showNotification(message, type) {
        type = type || 'success';

        var noticeClass = type === 'success' ? 'notice-success' : 'notice-error';
        var notice = $('<div class="notice ' + noticeClass + ' is-dismissible"><p>' + message + '</p></div>');

        $('.julietamails-wrap h1').after(notice);

        // Auto dismiss after 5 seconds
        setTimeout(function() {
            notice.fadeOut(function() {
                $(this).remove();
            });
        }, 5000);
    }

    /**
     * Confirm before reset
     */
    $('form input[name="julietamails_action"][value="reset_settings"]').closest('form').on('submit', function(e) {
        if (!confirm('¿Estás seguro de que quieres restablecer toda la configuración a los valores por defecto?')) {
            e.preventDefault();
            return false;
        }
    });

})(jQuery);
