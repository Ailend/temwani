<?php

// Pages used by the plugin: option that marks the page as created => title, slug and content
function temwani_pages() {
    return array(
        'verification_done_page_installed'     => array('Verification Done', 'verification-done', 'Registration successful!'),
        'account_page_installed'               => array('Account', 'account', '[registration_login_form]'),
        'password_recovery_installed'          => array('Password Recovery', 'password-recovery', '[recovery_password_account]'),
        'registration_page_installed'          => array('Registration', 'registration', '[register_form]'),
        'reset_new_password_installed'         => array('Reset New Password', 'reset-new-password', ''),
        'reset_new_password_profile_installed' => array('Reset New Password Profile', 'reset-new-password-profile', '[password_form]'),
        'verification_installed'               => array('Verification', 'verification', 'Thank you for registering. Please confirm registration by email!!!'),
        'terms_and_conditions_page_installed'  => array('Terms and conditions', 'terms-and-conditions', '<h1 class="title">Terms and conditions</h1>'),
        'create_new_post_page'                 => array('Create Post Page', 'create-post-page', '[create_new_post_page]'),
        'list_post_page_init'                  => array('List posts', 'list-post', '[post_page_link]'),
        'edit_post__admin_init'                => array('Edit post', 'edit-post', '[edit_post_page_link]'),
        'investor_offers_admin_init'           => array('Investor Offers', 'investor-offers', '[investor_offers_page]'),
        'company_offers_admin_init'            => array('Company Offers', 'company-offers', '[company_offers_page]'),
        'reset_data_admin_init'                => array('Reset User Data', 'reset-user-data', '[reset_data]'),
        'apply_admin_init'                     => array('Apply', 'apply', '[apply]'),
    );
}

// Create the missing pages once
add_action('admin_init', 'temwani_create_pages');
function temwani_create_pages() {
    foreach (temwani_pages() as $option => $page) {
        if (get_option($option)) {
            continue;
        }

        wp_insert_post(array(
            'post_title'     => $page[0],
            'post_type'      => 'page',
            'post_name'      => $page[1],
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'post_content'   => $page[2],
            'post_status'    => 'publish',
            'post_author'    => 1,
            'menu_order'     => 0,
        ));

        update_option($option, true);
    }
}
