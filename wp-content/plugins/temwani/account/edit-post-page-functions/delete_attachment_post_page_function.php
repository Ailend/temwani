<?php

// Delete an attachment of a card from the front-end edit page
function temwani_delete_attachment_if_submitted() {
    if (empty($_POST['temwani_delete_attachment'])) {
        return;
    }

    $attachment_id = absint($_POST['temwani_delete_attachment']);

    if (!wp_verify_nonce($_POST['_wpnonce'] ?? '', 'temwani-delete-attachment-' . $attachment_id)) {
        return;
    }

    $attachment = get_post($attachment_id);
    if (!$attachment || 'attachment' !== $attachment->post_type || !$attachment->post_parent) {
        return;
    }

    $parent = get_post($attachment->post_parent);
    if (!$parent || (int) $parent->post_author !== get_current_user_id()) {
        return;
    }

    if (false !== wp_delete_attachment($attachment_id, true)) {
        // Keep the card's file list in sync with the remaining attachments
        $post_files = get_post_meta($parent->ID, 'post_files', true);
        if (is_array($post_files)) {
            $post_files = array_values(array_filter($post_files, function ($file) use ($attachment) {
                return basename(wp_unslash($file['url'] ?? '')) !== basename($attachment->guid);
            }));
            update_post_meta($parent->ID, 'post_files', $post_files);
        }
    }

    wp_safe_redirect(add_query_arg(array('id' => $parent->ID, 'deleted' => 'true'), home_url('edit-post')));
    exit;
}
add_action('template_redirect', 'temwani_delete_attachment_if_submitted');
