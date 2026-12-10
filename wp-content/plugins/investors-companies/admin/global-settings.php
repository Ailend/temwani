<?php

// Documents available to every user on the profile page (option name => label)
function icp_documents() {
    return array(
        'icp_mandate' => 'Mandate',
        'icp_nda'     => 'NDA',
    );
}

// Attachment URL of a document set on the settings page
function icp_document_url($option) {
    $attachment_id = (int) get_option($option);
    return $attachment_id ? wp_get_attachment_url($attachment_id) : false;
}

// Settings page
add_action('admin_menu', 'icp_settings_menu');
function icp_settings_menu() {
    add_menu_page(icp_site_name() . ' Settings', icp_site_name(), 'manage_options', 'icp-settings', 'icp_settings_page', 'dashicons-admin-network', 4);
}

add_action('admin_init', 'icp_register_settings');
function icp_register_settings() {
    foreach (array_keys(icp_documents()) as $option) {
        register_setting('icp_settings', $option, array('type' => 'integer', 'sanitize_callback' => 'absint', 'default' => 0));
    }
}

add_action('admin_enqueue_scripts', 'icp_settings_scripts');
function icp_settings_scripts($hook) {
    if ('toplevel_page_icp-settings' === $hook) {
        wp_enqueue_media();
    }
}

function icp_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(icp_site_name()); ?> Settings</h1>
        <form method="post" action="options.php">
            <?php settings_fields('icp_settings'); ?>
            <table class="form-table" role="presentation">
                <?php foreach (icp_documents() as $option => $label) :
                    $attachment_id = (int) get_option($option);
                    $url = $attachment_id ? wp_get_attachment_url($attachment_id) : '';
                    ?>
                    <tr>
                        <th scope="row"><?php echo esc_html($label); ?></th>
                        <td class="icp-document">
                            <input type="hidden" name="<?php echo esc_attr($option); ?>" value="<?php echo esc_attr($attachment_id ?: ''); ?>" />
                            <a class="icp-document-link" href="<?php echo esc_url($url); ?>" target="_blank"<?php echo $url ? '' : ' style="display:none"'; ?>><?php echo esc_html($url ? basename($url) : ''); ?></a>
                            <p>
                                <button type="button" class="button icp-document-select">Select file</button>
                                <button type="button" class="button-link-delete icp-document-remove"<?php echo $url ? '' : ' style="display:none"'; ?>>Remove</button>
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
            $('.icp-document').each(function () {
                var cell = $(this),
                    input = cell.find('input[type=hidden]'),
                    link = cell.find('.icp-document-link'),
                    remove = cell.find('.icp-document-remove'),
                    frame;

                cell.find('.icp-document-select').on('click', function () {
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
add_action('admin_init', 'icp_upgrade');
function icp_upgrade() {
    if (version_compare(get_option('icp_version', '0'), ICP_VERSION, '>=')) {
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
        foreach (array('icp_mandate' => 'mandate', 'icp_nda' => 'nda') as $option => $meta_key) {
            $attachment_id = (int) get_post_meta($settings_posts[0], $meta_key, true);
            if (!get_option($option) && $attachment_id && get_post($attachment_id)) {
                update_option($option, $attachment_id);
            }
        }
    }

    // Earlier versions kept the apply flag under the card ID instead of the user ID.
    // The user who was granted access to the card is the one who applied.
    global $wpdb;
    $applied_cards = $wpdb->get_col("SELECT DISTINCT user_id FROM {$wpdb->usermeta} WHERE meta_key = 'true_apply'");
    foreach ($applied_cards as $card_id) {
        $user = get_user_by('email', (string) get_post_meta($card_id, 'user_access', true));
        if ($user && !icp_has_applied($user->ID, $card_id)) {
            add_user_meta($user->ID, ICP_APPLIED_META, (string) $card_id);
        }
    }
    $wpdb->delete($wpdb->usermeta, array('meta_key' => 'true_apply'));

    update_option('icp_version', ICP_VERSION);
}
