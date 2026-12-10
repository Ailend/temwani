<?php

// User meta that keeps the avatar attachment ID
const ICP_AVATAR_META = 'icp_avatar';

// Avatar attachment ID of a user, including avatars uploaded with WP User Avatar
function icp_get_avatar_id($user_id) {
    global $wpdb;

    $attachment_id = (int) get_user_meta($user_id, ICP_AVATAR_META, true);
    if (!$attachment_id) {
        $attachment_id = (int) get_user_meta($user_id, $wpdb->get_blog_prefix() . 'user_avatar', true);
    }

    return ($attachment_id && wp_attachment_is_image($attachment_id)) ? $attachment_id : 0;
}

// Resolve the user from any value accepted by get_avatar()
function icp_avatar_user_id($id_or_email) {
    if (is_numeric($id_or_email)) {
        return (int) $id_or_email;
    }
    if ($id_or_email instanceof WP_User) {
        return $id_or_email->ID;
    }
    if ($id_or_email instanceof WP_Post) {
        return (int) $id_or_email->post_author;
    }
    if ($id_or_email instanceof WP_Comment) {
        return (int) $id_or_email->user_id;
    }
    if (is_string($id_or_email) && is_email($id_or_email)) {
        $user = get_user_by('email', $id_or_email);
        return $user ? $user->ID : 0;
    }
    return 0;
}

// Use the uploaded avatar everywhere get_avatar() is called
function icp_avatar_data($args, $id_or_email) {
    $user_id = icp_avatar_user_id($id_or_email);
    $attachment_id = $user_id ? icp_get_avatar_id($user_id) : 0;

    if ($attachment_id) {
        $size = (int) ($args['size'] ?? 96);
        $url = wp_get_attachment_image_url($attachment_id, array($size, $size));
        if ($url) {
            $args['url'] = $url;
            $args['found_avatar'] = true;
        }
    }

    return $args;
}
add_filter('pre_get_avatar_data', 'icp_avatar_data', 10, 2);

// Avatar form for the profile page
function icp_avatar_upload_form() {
    if (!is_user_logged_in()) {
        return '';
    }

    $user_id = get_current_user_id();
    $messages = array(
        'updated' => 'Avatar updated.',
        'removed' => 'Avatar removed.',
        'error'   => 'Could not upload the avatar. Please choose a JPG, PNG, GIF or WEBP image.',
    );
    $status = sanitize_key($_GET['avatar'] ?? '');

    ob_start();
    ?>
    <div class="icp-avatar">
        <?php echo get_avatar($user_id, 96); ?>
        <?php if (isset($messages[$status])) : ?>
            <p class="icp-avatar-message"><?php echo esc_html($messages[$status]); ?></p>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <?php // One button: the label opens the file picker and the form is sent once a file is chosen ?>
            <label class="button icp-avatar-button">
                Upload avatar
                <input type="file" name="icp_avatar" accept="image/jpeg,image/png,image/gif,image/webp" style="display:none" onchange="if (this.files.length) this.form.submit();" />
            </label>
            <input type="hidden" name="icp_avatar_action" value="upload" />
            <?php wp_nonce_field('icp-avatar', 'icp_avatar_nonce'); ?>
        </form>
        <?php if (get_user_meta($user_id, ICP_AVATAR_META, true)) : ?>
            <form method="post">
                <input type="hidden" name="icp_avatar_action" value="remove" />
                <?php wp_nonce_field('icp-avatar', 'icp_avatar_nonce'); ?>
                <input type="submit" value="Remove avatar" />
            </form>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

// Delete an avatar attachment uploaded by the user
function icp_delete_avatar($user_id) {
    $attachment_id = (int) get_user_meta($user_id, ICP_AVATAR_META, true);
    $attachment = $attachment_id ? get_post($attachment_id) : null;

    if ($attachment && 'attachment' === $attachment->post_type && (int) $attachment->post_author === $user_id) {
        wp_delete_attachment($attachment_id, true);
    }
    delete_user_meta($user_id, ICP_AVATAR_META);
}

// Handle avatar upload and removal
function icp_avatar_form_submitted() {
    $action = $_POST['icp_avatar_action'] ?? '';
    if (!in_array($action, array('upload', 'remove'), true) || !is_user_logged_in()) {
        return;
    }
    if (!wp_verify_nonce($_POST['icp_avatar_nonce'] ?? '', 'icp-avatar')) {
        return;
    }

    $user_id = get_current_user_id();
    $redirect = remove_query_arg('avatar', wp_get_raw_referer() ?: home_url(add_query_arg(array())));

    if ('remove' === $action) {
        icp_delete_avatar($user_id);
        wp_safe_redirect(add_query_arg('avatar', 'removed', $redirect));
        exit;
    }

    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $attachment_id = media_handle_upload('icp_avatar', 0, array(), array(
        'test_form' => false,
        'mimes'     => array(
            'jpg|jpeg|jpe' => 'image/jpeg',
            'png'          => 'image/png',
            'gif'          => 'image/gif',
            'webp'         => 'image/webp',
        ),
    ));

    if (is_wp_error($attachment_id)) {
        wp_safe_redirect(add_query_arg('avatar', 'error', $redirect));
        exit;
    }

    icp_delete_avatar($user_id);
    update_user_meta($user_id, ICP_AVATAR_META, $attachment_id);

    wp_safe_redirect(add_query_arg('avatar', 'updated', $redirect));
    exit;
}
add_action('template_redirect', 'icp_avatar_form_submitted');
