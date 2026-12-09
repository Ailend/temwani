<?php

function wpshout_save_post_if_submitted()

{
    global $meta_boxes;
    // Stop running function if form wasn't submitted
    if (!isset($_POST['title'])) {
        return;
    }

    // Check that the nonce was set and valid
    if (!wp_verify_nonce($_POST['_wpnonce'] ?? '', 'wps-frontend-post')) {
        echo 'Did not save because your form seemed to be invalid. Sorry';
        return;
    }

    // Do some minor form validation to make sure there is content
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


    // Add the content of the form to $post as an array
    $post = array(
        'post_title' => $_POST['title'],
        'post_content' => $_POST['content'],
        'post_status' => 'draft',   // Could be: publish
        'post_type' => 'company_post_list' ,// Could be: `page` or your CPT
    );
    $newPost = wp_insert_post($post);
    wp_set_post_terms($newPost, $_POST['category_list'], 'categories_company');

    $field_key_mit = "mit";
    $value_mit = $_POST['mit'];
    update_field( $field_key_mit, $value_mit, $newPost );

    $field_key_po = "po";
    $value_po = $_POST['po'];
    update_field( $field_key_po, $value_po, $newPost );

    $field_key_quotation = "quotation";
    $value_quotation = $_POST['quotation'];
    update_field( $field_key_quotation, $value_quotation, $newPost );


        $y = 0;
        $postFiles = array();


        foreach ($_FILES['fileToUpload']['name'] as $file){
            if ($y >= count($_FILES['fileToUpload']['name'])) {
                exit;
            }

            $wordpress_upload_dir = wp_upload_dir();
            $i = 0; // number of tries when the file with the same name is already exists

            $profilepicture = $_FILES['fileToUpload'];
            $new_file_path = $wordpress_upload_dir['path'] . '/' . $profilepicture['name'][$y];

            $new_file_mime = mime_content_type( $profilepicture['tmp_name'][$y] );

            if( empty( $profilepicture ) )
                die( 'File is not selected.' );

            if( $profilepicture['error'][$y] )
                die( $profilepicture['error'][$y] );

            if( $profilepicture['size'][$y] > wp_max_upload_size() )
                die( 'It is too large than expected.' );

            if( !in_array( $new_file_mime, get_allowed_mime_types() ) )
                die( 'WordPress doesn\'t allow this type of uploads.' );

            while( file_exists( $new_file_path ) ) {
                $i++;
                $new_file_path = $wordpress_upload_dir['path'] . '/' . $i . '_' . $profilepicture['name'][$y];

            }


            // looks like everything is OK
            if( move_uploaded_file( $profilepicture['tmp_name'][$y], $new_file_path ) ) {

                $upload_id = wp_insert_attachment( array(
                    'guid'           => $new_file_path,
                    'post_mime_type' => $new_file_mime,
                    'post_title'     => preg_replace( '/\.[^.]+$/', '', $profilepicture['name'][$y] ),
                    'post_content'   => '',
                    'post_status'    => 'inherit',
                    'post_parent' => $newPost
                ), $new_file_path );

                $filePath = wp_get_attachment_url($upload_id);
                // wp_generate_attachment_metadata() won't work if you do not include this file
                require_once( ABSPATH . 'wp-admin/includes/image.php' );

                // Generate and save the attachment metas into the database
                wp_update_attachment_metadata( $upload_id, wp_generate_attachment_metadata( $upload_id, $new_file_path ) );


                array_push($postFiles, array(
                    'url' => addslashes($filePath),
                    'name'=> $profilepicture['name'][$y],
                    'type' =>  $profilepicture['type'][$y]
                ));
                update_post_meta($newPost, 'post_files', $postFiles);

            }
            $y++;

        ?>

<?php

    }

    $post_url =  get_permalink($newPost);

    $current_user = wp_get_current_user();
    $current_user_name = $current_user->first_name;
    $current_email = $current_user->user_email;
    $admin_email = get_option('admin_email');

    // send to admin email
    $to = $admin_email;
    $subject = 'Temwani New card';
    $message = 'User Company created new card: ' . $current_user_name . ' | '. $current_email .' | ID Card = '. $newPost . ' | Link: ' . $post_url;
    wp_mail($to, $subject, $message);


    echo 'Saved your post successfully! :)';
}