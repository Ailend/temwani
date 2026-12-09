<?php

// login form function
function pippin_login_form_shortcode() {
    $currentUserID = get_current_user_id();
    $is_verified = get_user_meta($currentUserID, 'is_verified');
    if ( is_user_logged_in() && ($is_verified == true)) {
        echo "<p class='authorized-mess'>You are authorized on the site!</p>";
        echo '<a class="nav-linkff" href="'.wp_logout_url('login').'">'. __('logout') .'</a></br>';
    }
    else {
        $args = array(
            'echo' => true,
            'form_id' => 'loginform',
            'label_username' => ( 'Username' ),
            'label_password' => ( 'Password' ),
            'label_remember' => ( 'Remember Me' ),
            'label_log_in' => ( 'Log In' ),
            'id_username' => 'user_login',
            'id_password' => 'user_pass',
            'id_remember' => 'rememberme',
            'id_submit' => 'wp-submit',
            'remember' => true,
            'value_username' => NULL,
            'value_remember' => false );
        wp_login_form($args);
    }
}
add_shortcode('login_form', 'pippin_login_form_shortcode');

add_filter('login_errors', function ($errors) {
    $login_page  = home_url('/account/');
    wp_redirect($login_page . "?pass=failed");
    return $errors;
});

// check user verified
function isUserVerified($user){
    if (is_wp_error($user)) {
        return $user;
    }
    $new_user_id = 1;
    update_user_meta($new_user_id, 'is_verified', true);
    $userVerified = get_user_meta($user->ID, 'is_verified', true);

    // for testing $userStatus = true;
    $login_page  = home_url('/account/');
    if($userVerified == false){
        wp_redirect($login_page . "?login=failed");
        exit;
    }
    return $user;
}

add_filter('wp_authenticate_user', 'isUserVerified');



