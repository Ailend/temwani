<?php

global $wpdb;

// load our form css
function pippin_print_css() {
    global $pippin_load_css;

    // this variable is set to TRUE if the short code is used on a page/post
    if ( ! $pippin_load_css )
        return; // this means that neither short code is present, so we get out of here

    wp_print_styles('pippin-form-css');
}
add_action('wp_footer', 'pippin_print_css');


// user registration login form
function pippin_registration_form() {

    // only show the registration form to non-logged-in members
    if(!is_user_logged_in()) {

        global $pippin_load_css;

        // set this to true so the CSS is loaded
        $pippin_load_css = true;

        // check to make sure user registration is enabled
        $registration_enabled = get_option('users_can_register');

        // only show the registration form if allowed
        if($registration_enabled) {
            $output = pippin_registration_form_fields();
        } else {
            $output = __('User registration is not enabled');
        }
        return $output;
    }
}
add_shortcode('register_form', 'pippin_registration_form');



// logs a member in after submitting a form
function pippin_login_member() {

    if(isset($_POST['pippin_user_login']) && wp_verify_nonce($_POST['pippin_login_nonce'] ?? '', 'pippin-login-nonce')) {

        // this returns the user ID and other info from the user name
        $user = get_user_by('login', $_POST['pippin_user_login']);

        if(!$user) {
            // if the user name doesn't exist
            pippin_errors()->add('empty_username', __('Invalid username'));
        }

        if(!isset($_POST['pippin_user_pass']) || $_POST['pippin_user_pass'] == '') {
            // if no password was entered
            pippin_errors()->add('empty_password', __('Please enter a password'));
        }

        // check the user's login with their password
        if($user && !wp_check_password($_POST['pippin_user_pass'] ?? '', $user->user_pass, $user->ID)) {
            // if the password is incorrect for the specified user
            pippin_errors()->add('empty_password', __('Incorrect password'));
        }

        // retrieve all error messages
        $errors = pippin_errors()->get_error_messages();

        // only log the user in if there are no errors
        if(empty($errors)) {

            wp_set_auth_cookie($user->ID, true);
            wp_set_current_user($user->ID, $_POST['pippin_user_login']);
            do_action('wp_login', $_POST['pippin_user_login'], $user);

            wp_redirect(home_url()); exit;
        }
    }
}
add_action('init', 'pippin_login_member');




// register a new user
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
            // Username already registered
            pippin_errors()->add('username_unavailable', __('Username already taken'));
        }
        if(!validate_username($user_login)) {
            // invalid username
            pippin_errors()->add('username_invalid', __('Invalid username'));
        }
        if($user_login == '') {
            // empty username
            pippin_errors()->add('username_empty', __('Please enter a username'));
        }
        if(!is_email($user_email)) {
            //invalid email
            pippin_errors()->add('email_invalid', __('Invalid email'));
        }
        if(email_exists($user_email)) {
            //Email address already registered
            pippin_errors()->add('email_used', __('Email already registered'));
        }
        if($user_phone == '') {
            // empty phone
            pippin_errors()->add('phone_empty', __('Please enter a phone'));
        }
        if($user_pass == '') {
            // passwords do not match
            pippin_errors()->add('password_empty', __('Please enter a password'));
        }
        if($user_pass != $pass_confirm) {
            // passwords do not match
            pippin_errors()->add('password_mismatch', __('Passwords do not match'));
        }
        if($user_tac == '') {
            // NDA do not signed
            pippin_errors()->add('nda_invalid', __('Terms and conditions do not signed'));
        }
        $errors = pippin_errors()->get_error_messages();

        // only create the user in if there are no errors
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


                $admin_email = get_option('admin_email');

                $to = $user_email;
                $subject = 'Temwani Verification Code';
                $message = 'You ver code: '. home_url().'/verification-done/?vc='.$verification_code;
                wp_mail($to, $subject, $message);

                $to_admin = $admin_email;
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


// used for tracking error messages
function pippin_errors(){
    static $wp_error; // Will hold global variable safely
    return isset($wp_error) ? $wp_error : ($wp_error = new WP_Error(null, null, null));
}



// displays error messages from form submissions
function pippin_show_error_messages() {
    if($codes = pippin_errors()->get_error_codes()) {
        echo '<div class="pippin_errors">';
        // Loop error codes and display errors
        foreach($codes as $code){
            $message = pippin_errors()->get_error_message($code);
            echo '<span class="error"><strong>' . __('Error') . '</strong>: ' . $message . '</span><br/>';
        }
        echo '</div>';
    }
}