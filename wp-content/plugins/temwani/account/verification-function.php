<?php



add_filter( 'the_content', 'filter_the_content_in_the_main_loop', 1 );

function filter_the_content_in_the_main_loop( $content ) {

    // get verification code
    if ( is_page('verification-done') ) {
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

    // reset-new-password
    if ( is_page('reset-new-password') ) {

        if (isset($_GET['vc']) && isset($_GET['uid'])){

                if (isset( $_POST['uid'])) {
                    $userID = $_POST['uid'];
                    $pass = $_POST['pass'];
                    $pass_conf = $_POST['pass_conf'];

                    if($pass == $pass_conf){
                        wp_set_password($pass, $userID);
                        echo 'Password has been changed!';
                    } else {
                        echo 'Password does not match!';
                    }
                }

            $user_id = $_GET['uid'];
            $content .= '
            <form action="" method="post">
                <fieldset>
                <div class="pass-form-text">
                    <p class="entry-title">Enter new password!!!</p>	</div>
                    <input type="hidden" name="uid" value="'. $user_id .'">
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
