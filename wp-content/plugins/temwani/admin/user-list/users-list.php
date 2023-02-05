<?php

// All Users List
$users = get_users( [
    'blog_id'      => $GLOBALS['blog_id'],
    'role'         => '',
    'role__in'     => array(),
    'role__not_in' => array(),
    'meta_key'     => '',
    'meta_value'   => '',
    'meta_compare' => '',
    'meta_query'   => array(),
    'include'      => array(),
    'exclude'      => array(),
    'orderby'      => 'login',
    'order'        => 'ASC',
    'offset'       => '',
    'search'       => '',
    'search_columns' => array(),
    'number'       => '',
    'paged'        => 1,
    'count_total'  => false,
    'fields'       => 'all',
    'who'          => '',
    'has_published_posts' => null,
    'date_query'   => array()
] );

if (!empty($users)) {
    echo '<div class="admin-user-list">';
    /* Loop through each available user, creating a list item with a link to the user's archive. */
    foreach ($users as $user) {
        $url = get_author_posts_url($user->ID, $user->user_nicename);
        echo "<ul class='list' style='display: flex'>";
        echo "<li class='admin-user-data'><a href='../wp-admin/user-edit.php?user_id=$user->ID'>{$user->display_name} | {$user->user_email}</a></li>\n";
        echo "<li class='admin-user-data' style='margin-left: 20px;'>{$user->roles[0]}</li>\n";
        echo "<li class='admin-user-data' style='margin-left: 20px;'>{$user->status}</li>\n";
        echo "</ul>";

    }
    echo '</div>';
}