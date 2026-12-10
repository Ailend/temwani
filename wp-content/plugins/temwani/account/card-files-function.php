<?php

// Attach the files from the "fileToUpload[]" form field to a card and keep their list in the "post_files" meta
function temwani_upload_card_files($post_id) {
    $files = $_FILES['fileToUpload'] ?? null;
    if (empty($files['name'][0])) {
        return;
    }

    $post_files = get_post_meta($post_id, 'post_files', true);
    if (!is_array($post_files)) {
        $post_files = array();
    }

    require_once ABSPATH . 'wp-admin/includes/image.php';
    $upload_dir = wp_upload_dir();

    foreach ($files['name'] as $y => $name) {
        if ($files['error'][$y])
            die($files['error'][$y]);

        if ($files['size'][$y] > wp_max_upload_size())
            die('It is too large than expected.');

        $mime = mime_content_type($files['tmp_name'][$y]);
        if (!in_array($mime, get_allowed_mime_types()))
            die('WordPress doesn\'t allow this type of uploads.');

        // Prefix the name with a counter while a file with the same name exists
        $new_file_path = $upload_dir['path'] . '/' . $name;
        $i = 0;
        while (file_exists($new_file_path)) {
            $i++;
            $new_file_path = $upload_dir['path'] . '/' . $i . '_' . $name;
        }

        if (!move_uploaded_file($files['tmp_name'][$y], $new_file_path)) {
            continue;
        }

        $upload_id = wp_insert_attachment(array(
            'guid'           => $new_file_path,
            'post_mime_type' => $mime,
            'post_title'     => preg_replace('/\.[^.]+$/', '', $name),
            'post_content'   => '',
            'post_status'    => 'inherit',
            'post_parent'    => $post_id,
        ), $new_file_path);

        wp_update_attachment_metadata($upload_id, wp_generate_attachment_metadata($upload_id, $new_file_path));

        $post_files[] = array(
            'url'  => addslashes(wp_get_attachment_url($upload_id)),
            'name' => $name,
            'type' => $files['type'][$y],
        );
        update_post_meta($post_id, 'post_files', $post_files);
    }
}
