<?php

// Card edit form shortcode, available only to the card author
function edit_post_page_function() {
    global $wp_query;
    $current_user = get_current_user_id();

    if (!empty($_GET["id"])) {
        $userFormID = $_GET["id"];
        $the_post = get_post($userFormID);
        if ($current_user == $the_post->post_author) {
            echo edit_post_page_fields();
        } else {
            $wp_query->set_404();
            status_header( 404 );
            get_template_part( 404 ); exit();
        }
    }
}
add_shortcode('edit_post_page_link', 'edit_post_page_function');
