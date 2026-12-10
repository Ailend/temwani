<?php

// Email verification and password reset pages
add_filter( 'the_content', 'filter_the_content_in_the_main_loop', 1 );

function filter_the_content_in_the_main_loop( $content ) {

    // Mark the user as verified by the code from the email
    if ( is_page('verification-done') && !empty($_GET['vc']) ) {
        $user = get_users(array(
            'meta_key'     => 'verification_code',
            'meta_value'   => $_GET['vc'],
            'meta_compare' => '=',
        ));

        if (isset($user[0])){
            $new_user_id = $user[0]->data->ID;
            update_user_meta($new_user_id, 'is_verified', true);
        }

    }

    // Password reset form opened from the recovery email
    if ( is_page('reset-new-password') ) {

        $user_id = absint($_GET['uid'] ?? 0);
        $code = (string) ($_GET['vc'] ?? '');
        $stored_code = $user_id ? (string) get_user_meta($user_id, 'verification_code', true) : '';

        if ($code !== '' && $stored_code !== '' && hash_equals($stored_code, $code)){

                if (isset( $_POST['pass'])) {
                    $userID = $user_id;
                    $pass = $_POST['pass'];
                    $pass_conf = $_POST['pass_conf'] ?? '';

                    if($pass !== '' && $pass == $pass_conf){
                        wp_set_password($pass, $userID);
                        echo 'Password has been changed!';
                    } else {
                        echo 'Password does not match!';
                    }
                }

            $content .= '
            <form action="" method="post">
                <fieldset>
                <div class="pass-form-text">
                    <p class="entry-title">Enter new password!!!</p>	</div>
                        <p>
                            <label for="password">Password</label>
                            <input name="pass" id="password" class="required" type="password"/>
                        </p>
                        <p>
                            <label for="password_again">Password Again</label>
                            <input name="pass_conf" id="password_again" class="required" type="password"/>
                        </p>
                    <input type="submit" value="Confirm"/>
                </fieldset>
            </form>';
            return $content;
        }
    }
    return $content;
}
