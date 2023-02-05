<?php

//create new post link function, if user approved
function create_post_page_shortcode() {
    $cur_user_id = get_current_user_id();
    $status = get_user_meta($cur_user_id,'status',true);
        if ($status == 'Approved'){
            ?>
            <div class="create_post">
                <a href="<?php echo home_url('create-post-page'); ?>">Create New Post</a>
            </div>
            <div class="list-posts">
                <?php
                    echo post_page_link_function();
                ?>
            </div>
        <?php
        }
}
add_shortcode('create_post_page', 'create_post_page_shortcode');



add_action ( 'save_post_company_function', 'wpshout_save_post_if_submitted', 10, 3 );
add_action ( 'save_post_investor_function', 'wpshout_save_post_investor_if_submitted', 10, 3 );











