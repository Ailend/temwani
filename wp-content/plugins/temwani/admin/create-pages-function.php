<?php


//create page "verification done"
add_action( 'admin_init', 'verification_done_page_admin_init' );
function verification_done_page_admin_init() {
    if ( ! get_option( 'verification_done_page_installed' ) ) {
        $new_page_id = wp_insert_post( array(
            'post_title'     => 'Verification Done',
            'post_type'      => 'page',
            'post_name'      => 'verification-done',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'post_content'   => 'Registration successful!',
            'post_status'    => 'publish',
            'post_author'    => 1,
            'menu_order'     => 0,
            // Assign page template
            //'page_template'  => 'template-test.php'
        ) );

        update_option( 'verification_done_page_installed', true );
    }
}


//create page "account"
add_action( 'admin_init', 'account_page_admin_init' );
function account_page_admin_init() {
    if ( ! get_option( 'account_page_installed' ) ) {
        $new_page_id = wp_insert_post( array(
            'post_title'     => 'Account',
            'post_type'      => 'page',
            'post_name'      => 'account',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'post_content'   => '[registration_login_form]',
            'post_status'    => 'publish',
            'post_author'    => 1,
            'menu_order'     => 0,
            // Assign page template
            //'page_template'  => 'template-test.php'
        ) );

        update_option( 'account_page_installed', true );
    }
}


//create page "password recovery"
add_action( 'admin_init', 'password_recovery_admin_init' );
function password_recovery_admin_init() {
    if ( ! get_option( 'password_recovery_installed' ) ) {
        $new_page_id = wp_insert_post( array(
            'post_title'     => 'Password Recovery',
            'post_type'      => 'page',
            'post_name'      => 'password-recovery',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'post_content'   => '[recovery_password_account]',
            'post_status'    => 'publish',
            'post_author'    => 1,
            'menu_order'     => 0,
            // Assign page template
            //'page_template'  => 'template-test.php'
        ) );

        update_option( 'password_recovery_installed', true );
    }
}

//create page "registration"
add_action( 'admin_init', 'registration_page_admin_init' );
function registration_page_admin_init() {
    if ( ! get_option( 'registration_page_installed' ) ) {
        $new_page_id = wp_insert_post( array(
            'post_title'     => 'Registration',
            'post_type'      => 'page',
            'post_name'      => 'registration',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'post_content'   => '[register_form]',
            'post_status'    => 'publish',
            'post_author'    => 1,
            'menu_order'     => 0,
            // Assign page template
            //'page_template'  => 'template-test.php'
        ) );

        update_option( 'registration_page_installed', true );
    }
}

//create page "reset new password"
add_action( 'admin_init', 'reset_new_password_admin_init' );
function reset_new_password_admin_init() {
    if ( ! get_option( 'reset_new_password_installed' ) ) {
        $new_page_id = wp_insert_post( array(
            'post_title'     => 'Reset New Password',
            'post_type'      => 'page',
            'post_name'      => 'reset-new-password',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'post_content'   => '',
            'post_status'    => 'publish',
            'post_author'    => 1,
            'menu_order'     => 0,
            // Assign page template
            //'page_template'  => 'template-test.php'
        ) );

        update_option( 'reset_new_password_installed', true );
    }
}

//create page "reset new password profile"
add_action( 'admin_init', 'reset_new_password_profile_admin_init' );
function reset_new_password_profile_admin_init() {
    if ( ! get_option( 'reset_new_password_profile_installed' ) ) {
        $new_page_id = wp_insert_post( array(
            'post_title'     => 'Reset New Password Profile',
            'post_type'      => 'page',
            'post_name'      => 'reset-new-password-profile',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'post_content'   => '[password_form]',
            'post_status'    => 'publish',
            'post_author'    => 1,
            'menu_order'     => 0,
            // Assign page template
            //'page_template'  => 'template-test.php'
        ) );

        update_option( 'reset_new_password_profile_installed', true );
    }
}

//create page "verification"
add_action( 'admin_init', 'verification_admin_init' );
function verification_admin_init() {
    if ( ! get_option( 'verification_installed' ) ) {
        $new_page_id = wp_insert_post( array(
            'post_title'     => 'Verification',
            'post_type'      => 'page',
            'post_name'      => 'verification',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'post_content'   => 'Thank you for registering. Please confirm registration by email!!!',
            'post_status'    => 'publish',
            'post_author'    => 1,
            'menu_order'     => 0,
            // Assign page template
            //'page_template'  => 'template-test.php'
        ) );

        update_option( 'verification_installed', true );
    }
}


//create page "terms and conditions"
add_action( 'admin_init', 'terms_and_conditions_page_admin_init' );
function terms_and_conditions_page_admin_init() {
    if ( ! get_option( 'terms_and_conditions_page_installed' ) ) {
        $new_page_id = wp_insert_post( array(
            'post_title'     => 'Terms and conditions',
            'post_type'      => 'page',
            'post_name'      => 'terms-and-conditions',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'post_content'   => '<h1 class="title">Terms and conditions</h1>',
            'post_status'    => 'publish',
            'post_author'    => 1,
            'menu_order'     => 0,
            // Assign page template
            //'page_template'  => 'template-test.php'
        ) );

        update_option( 'terms_and_conditions_page_installed', true );
    }
}

//create page "create post page"
add_action( 'admin_init', 'create_new_post_page_init' );
function create_new_post_page_init() {
    if ( ! get_option( 'create_new_post_page' ) ) {
        $new_page_id = wp_insert_post( array(
            'post_title'     => 'Create Post Page',
            'post_type'      => 'page',
            'post_name'      => 'create-post-page',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'post_content'   => '[create_new_post_page]',
            'post_status'    => 'publish',
            'post_author'    => 1,
            'menu_order'     => 0,
            // Assign page template
            //'page_template'  => 'template-test.php'
        ) );

        update_option( 'create_new_post_page', true );
    }
}


//create page "you list posts page"
add_action( 'admin_init', 'list_post_page_init' );
function list_post_page_init() {
    if ( ! get_option( 'list_post_page_init' ) ) {
        $new_page_id = wp_insert_post( array(
            'post_title'     => 'List posts',
            'post_type'      => 'page',
            'post_name'      => 'list-post',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'post_content'   => '[post_page_link]',
            'post_status'    => 'publish',
            'post_author'    => 1,
            'menu_order'     => 0,
            // Assign page template
            //'page_template'  => 'template-test.php'
        ) );

        update_option( 'list_post_page_init', true );
    }
}

//create page "edit post page"
add_action( 'admin_init', 'edit_post__admin_init' );
function edit_post__admin_init() {
    if ( ! get_option( 'edit_post__admin_init' ) ) {
        $new_page_id = wp_insert_post( array(
            'post_title'     => 'Edit post',
            'post_type'      => 'page',
            'post_name'      => 'edit-post',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'post_content'   => '[edit_post_page_link]',
            'post_status'    => 'publish',
            'post_author'    => 1,
            'menu_order'     => 0,
            // Assign page template
            //'page_template'  => 'template-test.php'
        ) );

        update_option( 'edit_post__admin_init', true );
    }
}

//create page "investor offers page"
add_action( 'admin_init', 'investor_offers_admin_init' );
function investor_offers_admin_init() {
    if ( ! get_option( 'investor_offers_admin_init' ) ) {
        $new_page_id = wp_insert_post( array(
            'post_title'     => 'Investor Offers',
            'post_type'      => 'page',
            'post_name'      => 'investor-offers',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'post_content'   => '[investor_offers_page]',
            'post_status'    => 'publish',
            'post_author'    => 1,
            'menu_order'     => 0,
            // Assign page template
            //'page_template'  => 'template-test.php'
        ) );

        update_option( 'investor_offers_admin_init', true );
    }
}


//create page "company offers page"
add_action( 'admin_init', 'company_offers_admin_init' );
function company_offers_admin_init() {
    if ( ! get_option( 'company_offers_admin_init' ) ) {
        $new_page_id = wp_insert_post( array(
            'post_title'     => 'Company Offers',
            'post_type'      => 'page',
            'post_name'      => 'company-offers',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'post_content'   => '[company_offers_page]',
            'post_status'    => 'publish',
            'post_author'    => 1,
            'menu_order'     => 0,
            // Assign page template
            //'page_template'  => 'template-test.php'
        ) );

        update_option( 'company_offers_admin_init', true );
    }
}

//create page "reset user page"
add_action( 'admin_init', 'reset_data_admin_init' );
function reset_data_admin_init() {
    if ( ! get_option( 'reset_data_admin_init' ) ) {
        $new_page_id = wp_insert_post( array(
            'post_title'     => 'Reset User Data',
            'post_type'      => 'page',
            'post_name'      => 'reset-user-data',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'post_content'   => '[reset_data]',
            'post_status'    => 'publish',
            'post_author'    => 1,
            'menu_order'     => 0,
            // Assign page template
            //'page_template'  => 'template-test.php'
        ) );

        update_option( 'reset_data_admin_init', true );
    }
}

//create page "apply"
add_action( 'admin_init', 'apply_admin_init' );
function apply_admin_init() {
    if ( ! get_option( 'apply_admin_init' )) {
        $new_page_id = wp_insert_post( array(
            'post_title'     => 'Apply',
            'post_type'      => 'page',
            'post_name'      => 'apply',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'post_content'   => '[apply]',
            'post_status'    => 'publish',
            'post_author'    => 1,
            'menu_order'     => 0,
            // Assign page template
            //'page_template'  => 'template-test.php'
        ) );

        update_option( 'apply_admin_init', true );
    }
}