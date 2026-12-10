<?php

// Account page: login form for guests, profile for logged-in users
function reg_login_form_shortcode() {
    if ( is_user_logged_in() ) {
        echo "<p class='authorized-mess'>You are authorized on the site!</p>";
        echo '<a class="nav-link" href="'.wp_logout_url(home_url()).'">'. __('logout') .'</a></br>';
        echo do_shortcode('[profile_page]');
    }
    else {
        echo do_shortcode( '[login_form anchor="Home"]' );
        echo '<a class="nav-link" href="'.home_url().'/password-recovery">Lost your password?</a>|<a class="nav-link" href="'.home_url().'/registration">Registration</a>';
        if( "failed" === ($_GET['login'] ?? '') ){
            echo "<div id='login-error-message'>Please confirm your Email!!!</div>";
        } elseif ("failed" === ($_GET['pass'] ?? '') ){
            echo "<div id='login-error-message'>You entered an incorrect password!!!</div>";
        }
    }
}
add_shortcode('registration_login_form', 'reg_login_form_shortcode');
