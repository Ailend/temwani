<?php

// Registration form shortcode, shown to guests when registration is open
function pippin_registration_form() {
    if(!is_user_logged_in()) {
        if(get_option('users_can_register')) {
            $output = pippin_registration_form_fields();
        } else {
            $output = __('User registration is not enabled');
        }
        return $output;
    }
}
add_shortcode('register_form', 'pippin_registration_form');

// Log a member in after submitting the login form
function pippin_login_member() {

    if(isset($_POST['pippin_user_login']) && wp_verify_nonce($_POST['pippin_login_nonce'] ?? '', 'pippin-login-nonce')) {

        $user = get_user_by('login', $_POST['pippin_user_login']);

        if(!$user) {
            pippin_errors()->add('empty_username', __('Invalid username'));
        }

        if(!isset($_POST['pippin_user_pass']) || $_POST['pippin_user_pass'] == '') {
            pippin_errors()->add('empty_password', __('Please enter a password'));
        }

        if($user && !wp_check_password($_POST['pippin_user_pass'] ?? '', $user->user_pass, $user->ID)) {
            pippin_errors()->add('empty_password', __('Incorrect password'));
        }

        $errors = pippin_errors()->get_error_messages();

        if(empty($errors)) {

            wp_set_auth_cookie($user->ID, true);
            wp_set_current_user($user->ID, $_POST['pippin_user_login']);
            do_action('wp_login', $_POST['pippin_user_login'], $user);

            wp_redirect(home_url()); exit;
        }
    }
}
add_action('init', 'pippin_login_member');

// Register a new user; the account stays unverified until the email link is opened
function pippin_add_new_member() {
    if (isset( $_POST["pippin_user_login"] ) && wp_verify_nonce($_POST['pippin_register_nonce'] ?? '', 'pippin-register-nonce')) {
        $user_login		= $_POST["pippin_user_login"];
        $user_email		= $_POST["pippin_user_email"] ?? '';
        $user_first 	= $_POST["pippin_user_first"] ?? '';
        $user_phone     = $_POST["pippin_user_phone"] ?? '';
        $user_pass		= $_POST["pippin_user_pass"] ?? '';
        $pass_confirm 	= $_POST["pippin_user_pass_confirm"] ?? '';
        $user_role_demo 	= $_POST["user_roles"] ?? '';
        $user_status = $_POST["status"] ?? '';
        $user_tac = $_POST["user_checkbox"] ?? '';

        if(username_exists($user_login)) {
            pippin_errors()->add('username_unavailable', __('Username already taken'));
        }
        if(!validate_username($user_login)) {
            pippin_errors()->add('username_invalid', __('Invalid username'));
        }
        if($user_login == '') {
            pippin_errors()->add('username_empty', __('Please enter a username'));
        }
        if(!is_email($user_email)) {
            pippin_errors()->add('email_invalid', __('Invalid email'));
        }
        if(email_exists($user_email)) {
            pippin_errors()->add('email_used', __('Email already registered'));
        }
        if($user_phone == '') {
            pippin_errors()->add('phone_empty', __('Please enter a phone'));
        }
        if($user_pass == '') {
            pippin_errors()->add('password_empty', __('Please enter a password'));
        }
        if($user_pass != $pass_confirm) {
            pippin_errors()->add('password_mismatch', __('Passwords do not match'));
        }
        if($user_tac == '') {
            pippin_errors()->add('nda_invalid', __('Terms and conditions do not signed'));
        }
        $errors = pippin_errors()->get_error_messages();

        if(empty($errors)) {

            $new_user_id = wp_insert_user(array(
                    'user_login'		=> $user_login,
                    'user_pass'	 		=> $user_pass,
                    'user_email'		=> $user_email,
                    'first_name'		=> $user_first,
                    'user_registered'	=> date('Y-m-d H:i:s'),
                    'role' => in_array(strtolower($user_role_demo), array('investor', 'company'), true) ? strtolower($user_role_demo) : get_option('default_role'),
                    'phone' => $user_phone,
                    'status' => $user_status
                )
            );

            if($new_user_id) {
                $verification_code = generateRandomString(16);
                update_user_meta($new_user_id, 'phone', $user_phone);
                update_user_meta($new_user_id, 'roles', $user_role_demo);
                update_user_meta($new_user_id, 'status', $user_status);
                update_user_meta($new_user_id, 'verification_code', $verification_code);
                update_user_meta($new_user_id, 'is_verified', false);

                $to = $user_email;
                $subject = icp_site_name() . ' - Verification Code';
                $message = 'You ver code: '. home_url().'/verification-done/?vc='.$verification_code;
                wp_mail($to, $subject, $message);

                $to_admin = get_option('admin_email');
                $subject_admin = 'A new user has registered on your site! Check, please...';
                $message_admin = 'Email: '. $user_email;
                wp_mail($to_admin, $subject_admin, $message_admin);

                wp_redirect(home_url('verification'));
                exit;
            }

        }

    }
}
add_action('init', 'pippin_add_new_member');

// Errors collected while processing the account forms
function pippin_errors(){
    static $wp_error;
    return isset($wp_error) ? $wp_error : ($wp_error = new WP_Error(null, null, null));
}

// Print the collected form errors
function pippin_show_error_messages() {
    if($codes = pippin_errors()->get_error_codes()) {
        echo '<div class="pippin_errors">';
        foreach($codes as $code){
            $message = pippin_errors()->get_error_message($code);
            echo '<span class="error"><strong>' . __('Error') . '</strong>: ' . $message . '</span><br/>';
        }
        echo '</div>';
    }
}