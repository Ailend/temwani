<?php

// install plugins
require_once dirname(__FILE__).'/class-tgm-plugin-activation.php';
add_action('tgmpa_register','my_theme_register_required_plugins');

function my_theme_register_required_plugins(){
    $plugins = array(
        array(
            'name' => 'WP User Avatar',
            'slug' => 'wp-user-avatar',
            'source' => plugin_dir_url(__FILE__).'plugins/wp-user-avatar.2.2.7.zip',
            'required' => true,
        ),
        array(
            'name' => 'Meta Box',
            'slug' => 'meta-box',
            'source' => plugin_dir_url(__FILE__).'plugins/meta-box.5.3.3.zip',
            'required' => true,
        ),
        array(
            'name' => 'WP Mail SMTP',
            'slug' => 'wp-mail-smtp',
            'source' => plugin_dir_url(__FILE__).'plugins/wp-mail-smtp.2.3.1.zip',
            'required' => true,
        ),
        array(
            'name' => 'Advanced Custom Fields',
            'slug' => 'advanced-custom-fields',
            'source' => plugin_dir_url(__FILE__).'plugins/advanced-custom-fields.5.9.1.zip',
            'required' => true,
        ),
    );
    tgmpa( $plugins );
}