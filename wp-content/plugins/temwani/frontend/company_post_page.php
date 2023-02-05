<?php

// list company posts
function company_offers_page_content() {
    $current_user = wp_get_current_user();

    $posts = get_posts( array(
        'posts_per_page' => -1,
        'orderby'     => 'date',
        'order'       => 'DESC',
        'post_type'   => 'company_post_list',
        'post_status' => 'publish'
    ) );

    echo '<div class="box_post">';
    foreach( $posts as $post ){
        setup_postdata($post);
        ?>
        <li class="title"><?php the_title(); ?></li>
        <span class="author"><?php echo get_the_author($post); ?></span>

        <?php
           $author = get_the_author();
           if ($current_user->display_name ==  $author) {
               echo '<a href="'.home_url('edit-post'). '?id='.$post->ID.'" class="edit" data-postid="'.$post->ID.'">Edit</a>';
           } elseif(current_user_can('investor'))  { ?>
               <?php
               $true_apply = get_user_meta($post->ID, 'true_apply', true);
               $access = get_post_meta($post->ID, 'user_access', true);
               if ($true_apply != true){
                   ?>
                   <form id="send-form" class="form" action="../apply/?true=<?php echo $post->ID; ?>" method="POST">
                       <input type="hidden" name="action" value="apply" class="form-control"/>
                       <input type="submit" name="apply" class="form-control" value="Apply"/>
                   </form>
                   <?php
               } elseif($access == $current_user->user_email) {
                   echo '<a href="'. get_permalink($post->ID).'">Reading</a>';
               }
         }
    }
    echo '</div>';
    ?>

    <?php
    wp_reset_postdata();

}
add_shortcode('company_offers_page_content', 'company_offers_page_content');