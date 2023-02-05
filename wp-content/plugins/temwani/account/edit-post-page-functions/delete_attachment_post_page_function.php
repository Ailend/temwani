<?php

include('../../../../../wp-includes/pluggable.php');
include('../../../../../wp-load.php' );

//SELECT * from wp_posts where `post_type` = 'attachment'

//function wpshout_delete_attachment_if_submitted()
//{

    if (!empty($_GET["delete"])) {
        $userFormID = $_GET["delete"];
        $post_parent = wp_get_post_parent_id( $userFormID );
        $post_field_files = get_post_meta($userFormID, 'post_files', true);
        $attachments = get_children(array(
            'post_type' => 'attachment',
            'posts_per_page' => -1,
            'post_parent' => $post_field_files,
            'exclude' => get_post_thumbnail_id()
        ));

        foreach ($attachments as $attachment_id => $attachment) {
                echo '<pre>';
                print_r($attachment->ID);
                $del = $_GET['delete'];
                if ($del == $attachment->ID) {
                    if (false === wp_delete_attachment($attachment_id, true)) {
                        echo "Error";
                    } else {
                        echo "Successfully";
                        global $wpdb;
                        $test = $wpdb->delete('wp_posts', array('ID' => $attachment_id, 'post_type' => 'attachment'));
                    }
                }
                echo '</pre>';
        }
        wp_safe_redirect( home_url('edit-post').'?id='.$post_parent.'&deleted=true');
    }
//}

