<?php

// Documents available to every user on the profile page (option name => label)
function temwani_documents() {
    return array(
        'temwani_mandate' => 'Mandate',
        'temwani_nda'     => 'NDA',
    );
}

// Attachment URL of a document set on the settings page
function temwani_document_url($option) {
    $attachment_id = (int) get_option($option);
    return $attachment_id ? wp_get_attachment_url($attachment_id) : false;
}

// Settings page
add_action('admin_menu', 'temwani_settings_menu');
function temwani_settings_menu() {
    add_menu_page('Temwani Settings', 'Temwani', 'manage_options', 'temwani-settings', 'temwani_settings_page', 'dashicons-admin-network', 4);
}

add_action('admin_init', 'temwani_register_settings');
function temwani_register_settings() {
    foreach (array_keys(temwani_documents()) as $option) {
        register_setting('temwani_settings', $option, array('type' => 'integer', 'sanitize_callback' => 'absint', 'default' => 0));
    }
}

add_action('admin_enqueue_scripts', 'temwani_settings_scripts');
function temwani_settings_scripts($hook) {
    if ('toplevel_page_temwani-settings' === $hook) {
        wp_enqueue_media();
    }
}

function temwani_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    ?>
    <div class="wrap">
        <h1>Temwani Settings</h1>
        <form method="post" action="options.php">
            <?php settings_fields('temwani_settings'); ?>
            <table class="form-table" role="presentation">
                <?php foreach (temwani_documents() as $option => $label) :
                    $attachment_id = (int) get_option($option);
                    $url = $attachment_id ? wp_get_attachment_url($attachment_id) : '';
                    ?>
                    <tr>
                        <th scope="row"><?php echo esc_html($label); ?></th>
                        <td class="temwani-document">
                            <input type="hidden" name="<?php echo esc_attr($option); ?>" value="<?php echo esc_attr($attachment_id ?: ''); ?>" />
                            <a class="temwani-document-link" href="<?php echo esc_url($url); ?>" target="_blank"<?php echo $url ? '' : ' style="display:none"'; ?>><?php echo esc_html($url ? basename($url) : ''); ?></a>
                            <p>
                                <button type="button" class="button temwani-document-select">Select file</button>
                                <button type="button" class="button-link-delete temwani-document-remove"<?php echo $url ? '' : ' style="display:none"'; ?>>Remove</button>
                            </p>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <script>
        jQuery(function ($) {
            $('.temwani-document').each(function () {
                var cell = $(this),
                    input = cell.find('input[type=hidden]'),
                    link = cell.find('.temwani-document-link'),
                    remove = cell.find('.temwani-document-remove'),
                    frame;

                cell.find('.temwani-document-select').on('click', function () {
                    if (!frame) {
                        frame = wp.media({ title: 'Select file', button: { text: 'Use this file' }, multiple: false });
                        frame.on('select', function () {
                            var file = frame.state().get('selection').first().toJSON();
                            input.val(file.id);
                            link.attr('href', file.url).text(file.filename).show();
                            remove.show();
                        });
                    }
                    frame.open();
                });

                remove.on('click', function () {
                    input.val('');
                    link.attr('href', '').text('').hide();
                    remove.hide();
                });
            });
        });
    </script>
    <?php
}

// Move documents stored by earlier plugin versions into the settings
add_action('admin_init', 'temwani_upgrade');
function temwani_upgrade() {
    if (version_compare(get_option('temwani_version', '0'), TEMWANI_VERSION, '>=')) {
        return;
    }

    $settings_posts = get_posts(array(
        'post_type'   => 'global_settings',
        'post_status' => 'any',
        'numberposts' => 1,
        'orderby'     => 'ID',
        'order'       => 'ASC',
        'fields'      => 'ids',
    ));
    if ($settings_posts) {
        foreach (array('temwani_mandate' => 'mandate', 'temwani_nda' => 'nda') as $option => $meta_key) {
            $attachment_id = (int) get_post_meta($settings_posts[0], $meta_key, true);
            if (!get_option($option) && $attachment_id && get_post($attachment_id)) {
                update_option($option, $attachment_id);
            }
        }
    }

    update_option('temwani_version', TEMWANI_VERSION);
}
