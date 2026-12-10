<?php

// Investor cards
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
            'view_item'          => 'View',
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

// Company cards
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
            'view_item'          => 'View',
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

// Company card categories
function categories_company_taxonomies() {
    register_taxonomy('categories_company',
        array('company_post_list'),
        array(
            'hierarchical' => true,
            'labels' => array(
                'name' => 'Categories',
                'singular_name' => 'Categories',
                'search_items' =>  'Search Categories',
                'popular_items' => 'Popular Categories',
                'all_items' => 'All Categories',
                'parent_item' => 'Parent Category',
                'parent_item_colon' => 'Parent Category:',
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

// Investor card categories
function categories_investor_taxonomies() {
    register_taxonomy('categories_investor',
        array('investor_post_list'),
        array(
            'hierarchical' => true,
            'labels' => array(
                'name' => 'Categories',
                'singular_name' => 'Categories',
                'search_items' =>  'Search Categories',
                'popular_items' => 'Popular Categories',
                'all_items' => 'All Categories',
                'parent_item' => 'Parent Category',
                'parent_item_colon' => 'Parent Category:',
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

// Default card categories: parent => children
function icp_default_categories() {
    return array(
        'Energy'      => array('Renewable Energy', 'Oil & Gas'),
        'Technology'  => array('Software', 'Fintech', 'E-commerce'),
        'Agriculture' => array('Agritech', 'Food Processing'),
        'Real Estate' => array('Commercial', 'Residential'),
        'Industry'    => array('Manufacturing', 'Logistics', 'Construction'),
        'Healthcare'  => array('Pharmaceuticals', 'Medical Devices'),
    );
}

// Find a term by name at any level, or create it
function icp_ensure_term($name, $taxonomy, $parent = 0) {
    $term = get_term_by('name', $name, $taxonomy);
    if ($term) {
        if ((int) $term->parent !== $parent) {
            wp_update_term($term->term_id, $taxonomy, array('parent' => $parent));
        }
        return (int) $term->term_id;
    }
    $result = wp_insert_term($name, $taxonomy, array('parent' => $parent));
    return is_wp_error($result) ? 0 : (int) $result['term_id'];
}

// Create the default categories once, after the taxonomies are registered
add_action('init', 'icp_create_default_categories', 20);
function icp_create_default_categories() {
    if (get_option('icp_default_categories_created')) {
        return;
    }
    foreach (array('categories_company', 'categories_investor') as $taxonomy) {
        foreach (icp_default_categories() as $parent => $children) {
            $parent_id = icp_ensure_term($parent, $taxonomy);
            foreach ($children as $child) {
                icp_ensure_term($child, $taxonomy, $parent_id);
            }
        }
    }
    update_option('icp_default_categories_created', 1);
}

// Category select for the front-end card forms, with child categories indented under their parents
function icp_category_dropdown($taxonomy, $selected = 0) {
    wp_dropdown_categories(array(
        'taxonomy'     => $taxonomy,
        'name'         => 'category_list',
        'class'        => 'categories',
        'hide_empty'   => false,
        'hierarchical' => true,
        'orderby'      => 'name',
        'selected'     => (int) $selected,
    ));
}
