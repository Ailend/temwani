<?php
/**
 * Temwani
 *
 * Plugin Name: Temwani plugin
 * Description: User Role.
 * Version:     1.0.0
 * Author:      Ailend
 * Author URI:  https://github.com/Ailend
 * License:     GPLv2 or later
 * Text Domain: temwani
 */
if (!defined('ABSPATH')) {
    die('Invalid request.');
}

add_action( 'admin_menu', 'extra_post_info_menu' );
function extra_post_info_menu() {
    $page_title = 'WordPress Extra Post Info';
    $menu_title = 'Temwani';
    $capability = 'manage_options';
    $menu_slug  = 'extra-post-info';
    $function   = 'temwani_plugin';
    $icon_url   = 'dashicons-admin-network';
    $position   = 4;

    add_menu_page( $page_title, $menu_title,  $capability, $menu_slug, $function, $icon_url,  $position );
}


function temwani_plugin() {
    require_once( ABSPATH . 'wp-admin/includes/plugin.php' ); ?>

    <div class="plugin_list">
        <h2 class="plugin-title">Temwani custom plugin</h2>
        <div class="acf">
            <?php
            if (is_plugin_active('advanced-custom-fields/acf.php')) {
                echo 'Plugin Advanced Custom Fields activated';
            } else {
                echo 'Plugin Advanced Custom Fields not active';
                echo '<a href="plugins.php?action=activate&amp;plugin=advanced-custom-fields%2Facf.php&amp;plugin_status=all&amp;paged=1&amp;s&amp;_wpnonce=4eb745fe4f" id="activate-advanced-custom-fields" class="edit" aria-label="Activate Advanced Custom Fields">Activate</a>';
            }
            ?>
        </div>
        <div class="smtp">
            <?php
            if (is_plugin_active('wp-mail-smtp/wp-mail-smtp.php')) {
                echo 'Plugin WP Mail SMTP activated';
            } else {
                echo 'Plugin WP Mail SMTP not active';
                echo '<a href="plugins.php?action=activate&amp;plugin=wp-mail-smtp%2Fwp_mail_smtp.php&amp;plugin_status=all&amp;paged=1&amp;s&amp;_wpnonce=549b592338" id="activate-wp-mail-smtp" class="edit" aria-label="Activate WP Mail SMTP">Activate</a>';
            }
            ?>
        </div>
        <div class="user-avatar">
            <?php
            if (is_plugin_active('wp-user-avatar/wp-user-avatar.php')) {
                echo 'Plugin WP User Avatar activated';
            } else {
                echo 'Plugin WP User Avatar not active';
                echo '<a href="plugins.php?action=activate&amp;plugin=wp-user-avatar%2Fwp-user-avatar.php&amp;plugin_status=all&amp;paged=1&amp;s&amp;_wpnonce=ba7b9c4ac0" id="activate-wp-user-avatar" class="edit" aria-label="Activate WP User Avatar">Activate</a>';
            }
            ?>
        </div>
        <div class="meta-box">
            <?php
            if (is_plugin_active('meta-box/meta-box.php')) {
                echo 'Plugin Meta Box activated';
            } else {
                echo 'Plugin Meta Box not active';
                echo '<a href="plugins.php?action=activate&amp;plugin=meta-box%2Fmeta-box.php&amp;plugin_status=all&amp;paged=1&amp;s&amp;_wpnonce=8eed8655af" id="activate-meta-box" class="edit" aria-label="Activate Meta Box">Activate</a>';
            }
            ?>
        </div>
        <h2 class="fields-content-import-title">Import fields content</h2>
        <div class="import-acf">
            <p class="import-acf-description">The file is in the folder "data" plugin.</p>
            <a href="edit.php?post_type=acf-field-group&amp;page=acf-tools" class="current" aria-current="page">Import</a>
            <span class="warning">If the file cannot be imported, change the encoding UTF-8 BOM -> UTF-8</span>
        </div>
    </div>
<?php
}




//show deshboard
add_action( 'init', 'blockusers_init' );
function blockusers_init() {
    if ( is_admin() && ! current_user_can( 'administrator' ) &&
        ! ( defined( 'DOING_AJAX' ) && DOING_AJAX ) ) {
        wp_redirect( home_url() );
        exit;
    }
    //show admin panel
    if ( ! current_user_can( 'manage_options' ) ) {
        show_admin_bar( false );
    }

}

require_once ('functions.php');

//admin panel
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

//frontend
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

//account
require_once( 'account/login-function.php' );
require_once( 'account/register-function.php' );
require_once( 'account/verification-function.php' );
require_once( 'account/generate-key-function.php' );
require_once( 'account/profile-function.php' );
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

add_filter( 'single_template', 'override_single_template' );
function override_single_template( $single_template ){
    global $post;
    var_dump('fff');
    $file = dirname(__FILE__) .'/frontend/template-parts/single-'. $post->post_type .'.php';

    if( file_exists( $file ) ) $single_template = $file;

    return $single_template;

}




