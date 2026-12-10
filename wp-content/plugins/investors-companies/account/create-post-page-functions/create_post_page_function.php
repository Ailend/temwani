<?php

// Card creation form shortcode
function create_post_page_function() {
   echo custom_post_page_fields();
}
add_shortcode('create_new_post_page', 'create_post_page_function');