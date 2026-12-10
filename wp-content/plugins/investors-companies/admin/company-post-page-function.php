<?php

// Company offers page shortcode
function company_offers_page_function() {
    echo do_shortcode('[company_offers_page_content]');
}
add_shortcode('company_offers_page', 'company_offers_page_function');