<?php

// Allow Word documents in uploads
add_filter('upload_mimes','doublee_add_custom_mime_types');
function doublee_add_custom_mime_types($mimes){
    return array_merge($mimes,array (
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    ));
}