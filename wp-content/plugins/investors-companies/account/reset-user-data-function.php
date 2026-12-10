<?php

// Send the administrator a request to change the user's data
function reset_data_shortcode() {
    echo '<p class="notification">A notification has been sent to replace your data!</p>';
    echo '<p class="notification">We will contact you shortly!</p>';

    $current_user = wp_get_current_user();
    $current_user_name = $current_user->first_name;
    $current_email = $current_user->user_email;

    $to = get_option('admin_email');
    $subject = icp_site_name() . ' - Data change request';
    $message = 'Data change request: ' . $current_user_name . ' | '. $current_email;
    wp_mail($to, $subject, $message);
}
add_shortcode('reset_data', 'reset_data_shortcode');