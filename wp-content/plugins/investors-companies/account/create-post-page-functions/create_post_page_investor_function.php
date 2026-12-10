<?php

// Create an investor card from the front-end form
function wpshout_save_post_investor_if_submitted()
{
    if (!isset($_POST['title'])) {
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
    if (empty($_FILES['fileToUpload']['name'][0])) {
        echo 'Please select a file to upload.';
        return;
    }

    // New cards stay in draft until the administrator publishes them
    $newPost = wp_insert_post(array(
        'post_title'   => $_POST['title'],
        'post_content' => $_POST['content'],
        'post_status'  => 'draft',
        'post_type'    => 'investor_post_list',
    ));
    wp_set_post_terms($newPost, array(absint($_POST['category_list'] ?? 0)), 'categories_investor');

    icp_save_card_fields($newPost, $_POST);
    icp_upload_card_files($newPost);

    $post_url = get_permalink($newPost);

    $current_user = wp_get_current_user();
    $current_user_name = $current_user->first_name;
    $current_email = $current_user->user_email;

    // Notify the administrator
    $to = get_option('admin_email');
    $subject = icp_site_name() . ' - New card';
    $message = 'User Investor created new card: ' . $current_user_name . ' | '. $current_email .' | ID Card = '. $newPost . ' | Link: ' . $post_url;
    wp_mail($to, $subject, $message);

    echo 'Saved your post successfully! :)';
}
