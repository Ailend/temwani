<?php

// Create Custom Post Type
add_action('init', 'my_custom_init');
function my_custom_init(){
    register_post_type('global_settings', array(
        'labels'             => array(
            'name'               => 'Global Settings',
            'singular_name'      => 'Global Settings',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New',
            'edit_item'          => 'Edit',
            'new_item'           => 'New',
            'view_item'          => 'Vies',
            'search_items'       => 'Search',
            'not_found'          =>  'Not Found',
            'not_found_in_trash' => 'Not found in trash',
            'parent_item_colon'  => '',
            'menu_name'          => 'Global Settings',

        ),
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => true,
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => null,
        'menu_icon' => 'dashicons-admin-generic',
        'supports'           => array('title','editor','author','thumbnail','excerpt','comments')
    ) );
}