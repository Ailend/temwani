<?php
/**
 * Temwani
 *
 * Plugin Name:       Temwani plugin
 * Description:       Closed platform for investors and companies: registration, approval, offer cards and applications.
 * Version:           2.0.0
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Author:            Ailend
 * Author URI:        https://github.com/Ailend
 * License:           GPLv2 or later
 * Text Domain:       temwani
 */
if (!defined('ABSPATH')) {
    die('Invalid request.');
}

define('TEMWANI_VERSION', '2.0.0');

// Prepare the site on activation: open registration and rebuild permalinks for the card post types
function temwani_activate() {
    update_option('users_can_register', 1);
    update_option('temwani_flush_rewrite_rules', 1);
}
register_activation_hook(__FILE__, 'temwani_activate');

// Flush rewrite rules once, after the custom post types are registered
function temwani_maybe_flush_rewrite_rules() {
    if (get_option('temwani_flush_rewrite_rules')) {
        flush_rewrite_rules();
        delete_option('temwani_flush_rewrite_rules');
    }
}
add_action('init', 'temwani_maybe_flush_rewrite_rules', 99);


// Keep logged-in non-admin users out of the dashboard and hide their admin bar.
// Guests are left to WordPress, which sends them to the login screen.
add_action( 'init', 'blockusers_init' );
function blockusers_init() {
    if ( ! is_user_logged_in() || current_user_can( 'manage_options' ) ) {
        return;
    }
    if ( is_admin() && ! wp_doing_ajax() ) {
        wp_redirect( home_url() );
        exit;
    }
    show_admin_bar( false );
}

// Admin
require_once( 'admin/add_role.php' );
require_once( 'admin/user-list/list_user_role.php' );
require_once( 'admin/user-field/add_user_field.php' );
require_once( 'admin/global-settings.php' );
require_once( 'admin/create-pages-function.php' );
require_once( 'admin/custom_posts.php' );
require_once( 'admin/meta-box/create-meta-box.php' );
require_once( 'admin/investor-post-page-function.php' );
require_once( 'admin/company-post-page-function.php' );
require_once( 'admin/send-approved-email.php' );
require_once( 'admin/uploaded-files-function.php' );
require_once( 'admin/user-profile/user-edit.php' );

// Front end
require_once( 'frontend/registration_login_form.php' );
require_once( 'frontend/registration_form.php' );
require_once( 'frontend/recovery_password_form.php' );
require_once( 'frontend/profile_page.php' );
require_once( 'frontend/create_post_page.php' );
require_once( 'frontend/post_page.php' );
require_once( 'frontend/post_list_page.php' );
require_once( 'frontend/edit_post_page.php' );
require_once( 'frontend/investor_post_page.php' );
require_once( 'frontend/company_post_page.php' );

// Account
require_once( 'account/login-function.php' );
require_once( 'account/register-function.php' );
require_once( 'account/verification-function.php' );
require_once( 'account/generate-key-function.php' );
require_once( 'account/profile-function.php' );
require_once( 'account/avatar-function.php' );
require_once( 'account/card-files-function.php' );
if(!is_admin()){
    require_once( 'account/create-post-page-functions/create_post_page_function.php' );
    require_once( 'account/create-post-page-functions/create_post_page_investor_function.php' );
    require_once( 'account/create-post-page-functions/create_post_page_company_function.php' );
    require_once( 'account/edit-post-page-functions/delete_attachment_post_page_function.php' );
}
require_once( 'account/edit-post-page-functions/edit_post_page_function.php' );
require_once( 'account/edit-post-page-functions/update_post_page_function.php' );
require_once( 'account/reset-user-data-function.php' );
require_once( 'account/apply-function.php' );

// Use the plugin templates for single card pages
add_filter( 'single_template', 'override_single_template' );
function override_single_template( $single_template ){
    global $post;
    $file = dirname(__FILE__) .'/frontend/template-parts/single-'. $post->post_type .'.php';

    if( file_exists( $file ) ) $single_template = $file;

    return $single_template;
}
