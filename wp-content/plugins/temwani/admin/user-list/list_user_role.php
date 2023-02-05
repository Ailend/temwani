<?php
/**
 * Admin UI and Logic.
 *
 * @author Ailend
 */


// Add New Custom Menu

function tem_admin_stylesheet() {
    wp_enqueue_style("style-admin", plugin_dir_url(__FILE__) . "css/tem-style.css");
}

add_action('admin_head', 'tem_admin_stylesheet');

function notic_admin_menu($data) {
    if (!empty(get_option('count_menu'))) {
        $count_menu = get_option('count_menu');
        return $item_menu = $data . " <span class='update-plugins count-" . $count_menu . "><span class='update-count'>" . $count_menu . "</span></span>";
    } else {
        return $item_menu = $data;
    }
}

function setup_menu() {
    add_menu_page('Temwani Users', notic_admin_menu('Temwani Users'), 'manage_options', 'users-list', 'menu_users', 'dashicons-groups', 6);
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

