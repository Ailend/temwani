<?php

// Cards of the current investor or company with links to edit them
function post_page_link_function() {
    global $post;

    $post_types = array(
        'investor' => 'investor_post_list',
        'company'  => 'company_post_list',
    );

    $current_user = wp_get_current_user();
    $roles = $current_user->roles;
    $role = array_shift($roles);

    if (!isset($post_types[$role])) {
        return;
    }

    $posts = get_posts( array(
        'posts_per_page'   => -1,
        'orderby'          => 'date',
        'order'            => 'DESC',
        'post_type'        => $post_types[$role],
        'suppress_filters' => true,
        'author'           => $current_user->ID,
        'post_status'      => 'any'
    ) );

    echo '<div class="box_post">';
    foreach( $posts as $post ){
        setup_postdata($post);
        ?>
        <li><a href="<?php echo home_url('edit-post'); ?>?id=<?php echo $post->ID; ?>"  data-postid="<?php echo $post->ID; ?>" class="post_box"><?php the_title(); ?></a></li>
        <?php
    }
    echo '</div>';
    wp_reset_postdata();
}
