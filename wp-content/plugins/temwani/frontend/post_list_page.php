<?php
function post_page_link_function() {

    global $post;

    $current_user = wp_get_current_user();
    $roles = $current_user->roles;
    $role = array_shift($roles);

    if ($role == 'investor'){
        $posts = get_posts( array(
            'posts_per_page' => -1,
            'orderby'     => 'date',
            'order'       => 'DESC',
            'include'     => array(),
            'exclude'     => array(),
            'meta_key'    => '',
            'meta_value'  =>'',
            'post_type'   => 'investor_post_list',
            'suppress_filters' => true,
            'author'        =>  $current_user->ID,
            'post_status' => 'any'
        ) );

        echo '<div class="box_post">';
        foreach( $posts as $post ){
            setup_postdata($post);
            ?>
            <li><a href="<?php echo home_url('edit-post'); ?>?id=<?php echo $post->ID; ?>"  data-postid="<?php echo $post->ID; ?>" class="post_box"><?php the_title(); ?></a></li>

            <?php
        }
        echo '</div>';
        ?>

        <?php
        wp_reset_postdata();
    } elseif ($role == 'company'){

        $posts = get_posts( array(
            'posts_per_page' => -1,
            'orderby'     => 'date',
            'order'       => 'DESC',
            'include'     => array(),
            'exclude'     => array(),
            'meta_key'    => '',
            'meta_value'  =>'',
            'post_type'   => 'company_post_list',
            'suppress_filters' => true,
            'author'        =>  $current_user->ID,
            'post_status' => 'any'
        ) );

        echo '<div class="box_post">';
        foreach( $posts as $post ){
            setup_postdata($post);
            ?>
                <li><a href="<?php echo home_url('edit-post'); ?>?id=<?php echo $post->ID; ?>"  data-postid="<?php echo $post->ID; ?>" class="post_box"><?php the_title(); ?></a></li>

        <?php
        }
        echo '</div>';
        ?>

        <?php
        wp_reset_postdata();
    }

}


