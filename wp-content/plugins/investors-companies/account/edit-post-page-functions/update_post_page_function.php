<?php

// Update a card from the front-end edit form
function wpshout_update_post_if_submitted()
{
    if (!isset($_POST['title']) || empty($_GET["id"])) {
        return;
    }

    if (!wp_verify_nonce($_POST['_wpnonce'] ?? '', 'wps-frontend-post')) {
        echo 'Did not save because your form seemed to be invalid. Sorry';
        return;
    }

    if (strlen($_POST['title']) < 3) {
        echo 'Please enter a title. Titles must be at least three characters long.';
        return;
    }
    if (strlen($_POST['content'] ?? '') < 10) {
        echo 'Please enter content more than 10 characters in length';
        return;
    }

    $userFormID = $_GET["id"];

    // An edited card goes back to draft for another review
    $data = array(
        'ID'           => $userFormID,
        'post_title'   => $_POST['title'],
        'post_name'    => sanitize_title($_POST['title']),
        'post_content' => $_POST['content'],
        'post_status'  => 'draft'
    );

    $taxonomies = get_object_taxonomies(get_post_type($userFormID));
    wp_set_post_terms($userFormID, array(absint($_POST['category_list'] ?? 0)), $taxonomies[0], false);

    wp_update_post($data);

    icp_save_card_fields($userFormID, $_POST);
    icp_upload_card_files($userFormID);

    $post_url = get_permalink($userFormID);

    $current_user = wp_get_current_user();
    $current_user_name = $current_user->first_name;
    $current_email = $current_user->user_email;

    // Notify the administrator
    $to = get_option('admin_email');
    $subject = icp_site_name() . ' - New card';
    $message = 'User Company updating card: ' . $current_user_name . ' | '. $current_email .' | ID Card = '. $userFormID . ' | Link: ' . $post_url;
    wp_mail($to, $subject, $message);

    wp_safe_redirect( home_url('edit-post').'?id='.$userFormID.'&success=true');
}
