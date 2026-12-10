<?php

// Hide the profile fields the platform does not use
function true_remove_personal_options(){
    echo "\n" . '<script type="text/javascript">
	jQuery(document).ready(function($) {
	$(\'form#your-profile > h3:first\').hide();
	$(\'form#your-profile > table:first\').hide();
	$(\'form#your-profile > h2:first\').hide();
	$(\'form#your-profile > h2\').hide();
	$(\'form#your-profile > table>tbody>tr.user-last-name-wrap\').hide();
	$(\'form#your-profile > table>tbody>tr.user-url-wrap\').hide();
	$(\'form#your-profile > table>tbody>tr.user-description-wrap\').hide();
	$(\'form#your-profile > table>tbody>tr.user-profile-picture\').hide();
	$(\'form#your-profile\').show(); });
	</script>' . "\n";
}

add_action('admin_head', 'true_remove_personal_options');
