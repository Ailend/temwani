<?php

// Apply to a card and notify the administrator and the card author
function apply_shortcode()
{
    $post_id = absint($_GET['true'] ?? 0);
    $card = $post_id ? get_post($post_id) : null;
    if (!$card) {
        return;
    }

    if (isset($_POST['action'])) {
        update_user_meta($post_id, 'true_apply', true);
    }

    echo '<p class="applied">You have applied!</p>';

    $current_user = wp_get_current_user();
    $current_user_name = $current_user->first_name;
    $current_email = $current_user->user_email;

    // Notify the administrator
    $to = get_option('admin_email');
    $subject = 'Temwani - Applied';
    $message =  $current_user_name . ' | ' . $current_email . ' | Applied | Card ID='. $post_id ;
    wp_mail($to, $subject, $message);


    $user_info = get_userdata($card->post_author);
    if (!$user_info) {
        return;
    }

    // Notify the card author
    $to = $user_info->user_email;
    $subject = 'Temwani - Applied';
    $message =  $current_user_name . ' | ' . $current_email . ' | Applied You Card ID='. $post_id ;
    wp_mail($to, $subject, $message);
}

add_shortcode('apply', 'apply_shortcode');