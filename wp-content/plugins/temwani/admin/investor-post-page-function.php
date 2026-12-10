<?php

// Investor offers page shortcode
function investor_offers_page_function() {
    echo do_shortcode('[investor_offers_page_content]');
}
add_shortcode('investor_offers_page', 'investor_offers_page_function');