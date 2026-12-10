<?php

// Password recovery form
function recovery_password_shortcode() {
    if ( is_user_logged_in() ) {
        echo "<p class='authorized-mess'>You are authorized on the site!</p>";
        echo '<a class="nav-link" href="'.wp_logout_url(home_url()).'">'. __('logout') .'</a>';
    }
    else {
        ?>
        <form id="lostpasswordform" method="post" class="account-page-form">
            <fieldset>
                <legend>Reset Password</legend>

                <div class="somfrp-lost-pass-form-text">
                    <p class="extra-space">Please enter your email address or username. You will receive a link to create a new password via email.</p>			</div>

                <p class="no-margin">
                    <label for="user_info">Email Address or Username</label>
                    <input type="text" name="user_info" id="user_info">
                </p>

                <div class="lostpassword-submit">
                    <button type="submit" id="reset-pass-submit" name="reset-pass-submit" class="button big-btn">Reset Password</button>
                </div>

            </fieldset>
        </form>
    <?php
    }
    if ( "true" === ($_GET['success'] ?? '') ){
        echo "<div id='send-message'>Password recovery has been sent to your email !!!</div>";
    }
}

add_shortcode('recovery_password_account', 'recovery_password_shortcode');



// Email the password reset link
function reset_pass() {
    if (isset( $_POST['user_info'])) {
        $user_info		= $_POST["user_info"];

        if(!empty(get_user_by('email', $user_info))){
            $current_user = get_user_by('email', $user_info);
            email_template($current_user);
            wp_redirect(home_url().'/password-recovery/?success=true');
            exit;
        } elseif (!empty(get_user_by('slug', $user_info))){
            $current_user = get_user_by('slug', $user_info);
            email_template($current_user);
            wp_redirect(home_url().'/password-recovery/?success=true');
            exit;
        } else {
            wp_redirect(home_url().'/password-recovery/?error=true');
            exit;
        }

    }
}

// Send the password reset link to the user
function email_template($current_user) {
    $userID = $current_user->data->ID;
    $userEmail = $current_user->data->user_email;
    $verification_code = get_user_meta($userID,'verification_code', true);

    $to = $userEmail;
    $subject = 'Reset Pass';
    $message = 'Link to reset pass: '.home_url().'/reset-new-password/?vc='.$verification_code.'&uid='.$userID;
    wp_mail($to, $subject, $message);
}
add_action('init', 'reset_pass');
