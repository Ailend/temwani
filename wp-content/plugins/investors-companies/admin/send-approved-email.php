<?php

// Email the user their status after the profile is updated
function notify_me_by_email( $id, $user_id ) {
    $website = get_bloginfo('wpurl');
    $user = get_userdata( $id );
    $user_meta = get_user_meta($id, 'status', true);
    $to = $user->user_email;
    $subject = icp_site_name() . " - Profile status";
    $message = "Hello, " . $user->display_name . ".  You  ".$user_meta."!  ".$website."/account/";
    wp_mail( $to, $subject, $message);
}
add_action( 'profile_update', 'notify_me_by_email', 10, 2);