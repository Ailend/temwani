<?php

// Create Custom Post Type Investor
add_action('init', 'investor_post_list_init');
function investor_post_list_init(){
    register_post_type('investor_post_list', array(
        'labels'             => array(
            'name'               => 'Investor Post List',
            'singular_name'      => 'Investor Post List',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New',
            'edit_item'          => 'Edit',
            'new_item'           => 'New',
            'view_item'          => 'Vies',
            'search_items'       => 'Search',
            'not_found'          =>  'Not Found',
            'not_found_in_trash' => 'Not found in trash',
            'parent_item_colon'  => '',
            'menu_name'          => 'Investor Post List',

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
        'menu_icon' => 'dashicons-format-aside',
        'supports'           => array('title','editor','author','thumbnail','excerpt','comments', 'custom-fields')
    ) );
}

// Create Custom Post Type Company
add_action('init', 'company_post_list_init');
function company_post_list_init(){
    register_post_type('company_post_list', array(

        'labels'             => array(
            'name'               => 'Company Post List',
            'singular_name'      => 'Company Post List',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New',
            'edit_item'          => 'Edit',
            'new_item'           => 'New',
            'view_item'          => 'Vies',
            'search_items'       => 'Search',
            'not_found'          =>  'Not Found',
            'not_found_in_trash' => 'Not found in trash',
            'parent_item_colon'  => '',
            'menu_name'          => 'Company Post List',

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
        'menu_icon' => 'dashicons-format-aside',
        'supports'           => array('title','editor','author','thumbnail','excerpt','comments', 'custom-fields')
    ) );
}

//categories company
function categories_company_taxonomies() {
    register_taxonomy('categories_company',
        array('company_post_list'),
        array(
            'hierarchical' => false,
            'labels' => array(
                'name' => 'Categories',
                'singular_name' => 'Categories',
                'search_items' =>  'Search Categories',
                'popular_items' => 'Popular Categories',
                'all_items' => 'All Categories',
                'parent_item' => null,
                'parent_item_colon' => null,
                'edit_item' => 'Edit Category',
                'update_item' => 'Update Category',
                'add_new_item' => 'Add New Category',
                'new_item_name' => 'Name New Category',
                'separate_items_with_commas' => 'Separate categories with commas',
                'add_or_remove_items' => 'Add or remove platform',
                'choose_from_most_used' => 'Choose from the most commonly used platforms',
                'menu_name' => 'Categories'
            ),
            'public' => true,
            'show_in_nav_menus' => true,
            'show_ui' => true,
            'show_tagcloud' => true,
            'update_count_callback' => '_update_post_term_count',
            'query_var' => true,
            'rewrite' => array(
                'slug' => 'categories',
                'hierarchical' => false

            ),
        )
    );
}
add_action( 'init', 'categories_company_taxonomies', 0 );

//categories investor
function categories_investor_taxonomies() {
    register_taxonomy('categories_investor',
        array('investor_post_list'),
        array(
            'hierarchical' => false,
            'labels' => array(
                'name' => 'Categories',
                'singular_name' => 'Categories',
                'search_items' =>  'Search Categories',
                'popular_items' => 'Popular Categories',
                'all_items' => 'All Categories',
                'parent_item' => null,
                'parent_item_colon' => null,
                'edit_item' => 'Edit Category',
                'update_item' => 'Update Category',
                'add_new_item' => 'Add New Category',
                'new_item_name' => 'Name New Category',
                'separate_items_with_commas' => 'Separate categories with commas',
                'add_or_remove_items' => 'Add or remove platform',
                'choose_from_most_used' => 'Choose from the most commonly used platforms',
                'menu_name' => 'Categories'
            ),
            'public' => true,
            'show_in_nav_menus' => true,
            'show_ui' => true,
            'show_tagcloud' => true,
            'update_count_callback' => '_update_post_term_count',
            'query_var' => true,
            'rewrite' => array(
                'slug' => 'categories',
                'hierarchical' => false

            ),
        )
    );
}
add_action( 'init', 'categories_investor_taxonomies', 0 );





