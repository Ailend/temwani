<?php

// User meta that keeps the IDs of the cards the user applied to, one row per card
const ICP_APPLIED_META = 'icp_applied_card';

// Whether the user has applied to the card
function icp_has_applied($user_id, $post_id) {
    return in_array((string) $post_id, get_user_meta($user_id, ICP_APPLIED_META), true);
}

// Emails of the users the administrator granted access to the card, one meta row per user
function icp_access_emails($post_id) {
    return array_filter(array_map('strval', get_post_meta($post_id, 'user_access')));
}

// Whether the user with this email can read the full card
function icp_has_access($email, $post_id) {
    return in_array($email, icp_access_emails($post_id), true);
}

// Apply to a card and notify the administrator and the card author
function apply_shortcode()
{
    $post_id = absint($_GET['true'] ?? 0);
    $card = $post_id ? get_post($post_id) : null;
    if (!$card || !is_user_logged_in()) {
        return;
    }

    $current_user = wp_get_current_user();

    if (isset($_POST['action']) && !icp_has_applied($current_user->ID, $post_id)) {
        add_user_meta($current_user->ID, ICP_APPLIED_META, (string) $post_id);

        $subject = icp_site_name() . ' - Applied';
        $applicant = $current_user->first_name . ' | ' . $current_user->user_email;
        $card_title = wp_specialchars_decode(get_the_title($card), ENT_QUOTES);

        // Notify the administrator, with a link to the card editor where access is granted
        $message = $applicant . " applied to the card \"" . $card_title . "\" (ID " . $post_id . ").\n\n"
            . "Open the card to grant access: " . admin_url('post.php?post=' . $post_id . '&action=edit') . "\n"
            . "Site: " . home_url('/');
        wp_mail(get_option('admin_email'), $subject, $message);

        // Notify the card author
        $user_info = get_userdata($card->post_author);
        if ($user_info) {
            $message = $applicant . " applied to your card \"" . $card_title . "\" (ID " . $post_id . ").\n\n"
                . "Card: " . get_permalink($card) . "\n"
                . "Site: " . home_url('/');
            wp_mail($user_info->user_email, $subject, $message);
        }
    }

    if (icp_has_applied($current_user->ID, $post_id)) {
        echo '<p class="applied">You have applied!</p>';
    }
}

add_shortcode('apply', 'apply_shortcode');
