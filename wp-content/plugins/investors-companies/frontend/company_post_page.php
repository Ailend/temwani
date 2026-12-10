<?php

// Published company cards with edit or apply actions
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
        <li class="title"><?php echo get_the_title($post); ?></li>
        <span class="author"><?php echo get_the_author(); ?></span>

        <?php
           $author = get_the_author();
           if ($current_user->display_name ==  $author) {
               echo '<a href="'.home_url('edit-post'). '?id='.$post->ID.'" class="edit" data-postid="'.$post->ID.'">Edit</a>';
           } elseif(current_user_can('investor'))  {
               $true_apply = icp_has_applied($current_user->ID, $post->ID);
               if (!$true_apply){
                   ?>
                   <form id="send-form" class="form" action="../apply/?true=<?php echo $post->ID; ?>" method="POST">
                       <input type="hidden" name="action" value="apply" class="form-control"/>
                       <input type="submit" name="apply" class="form-control" value="Apply"/>
                   </form>
                   <?php
               } elseif (icp_has_access($current_user->user_email, $post->ID)) {
                   echo '<a href="'. get_permalink($post->ID).'">Reading</a>';
               } else {
                   echo '<span class="applied-status">Applied, waiting for access</span>';
               }
         }
    }
    echo '</div>';
    wp_reset_postdata();
}
add_shortcode('company_offers_page_content', 'company_offers_page_content');
