<?php

// Styles of the user list pages
function icp_admin_stylesheet() {
    wp_enqueue_style("style-admin", plugin_dir_url(__FILE__) . "css/admin-style.css");
}

add_action('admin_head', 'icp_admin_stylesheet');

// User list pages in the admin menu
function setup_menu() {
    add_menu_page(icp_site_name() . ' Users', icp_site_name() . ' Users', 'manage_options', 'users-list', 'menu_users', 'dashicons-groups', 6);
    add_submenu_page('users-list', 'Investors', 'Investors', 'manage_options', 'investor-list', 'menu_inv');
    add_submenu_page('users-list', 'Company', 'Company', 'manage_options', 'company-list', 'menu_com');
}

add_action('admin_menu', 'setup_menu');

function menu_users() {
    require_once plugin_dir_path(__FILE__) . 'users-list.php';
}

function menu_inv() {
    require_once plugin_dir_path(__FILE__) . 'investor-users-list.php';
}

function menu_com() {
    require_once plugin_dir_path(__FILE__) . 'company-users-list.php';
}

