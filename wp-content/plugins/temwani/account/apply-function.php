<?php


//create new post link function, if user approved
function apply_shortcode()
{
    global $post;

    $post_id = absint($_GET['true'] ?? 0);
    $card = $post_id ? get_post($post_id) : null;
    if (!$card) {
        return;
    }

   if (isset ($_POST['action'])) {
//       $current_user = wp_get_current_user();
//       $user_ID = $current_user->ID;
       update_user_meta($post_id, 'true_apply', true);
       //var_dump(get_user_meta($user_ID, 'true_apply') );
   }

    echo '<p class="applied">You have applied!</p>';

    //$post_url_post = 'wp-admin/post.php?post='.$post_id.'&action=edit';

    //$url = '<a href="'.$post_url_post.'">Saw</a>';

    $current_user = wp_get_current_user();
    $current_user_name = $current_user->first_name;
    $current_email = $current_user->user_email;
    $admin_email = get_option('admin_email');

    // send to admin email
    $to = $admin_email;
    $subject = 'Temwani - Applied';
    $message =  $current_user_name . ' | ' . $current_email . ' | Applied | Card ID='. $post_id ;
    wp_mail($to, $subject, $message);


    $user_info = get_userdata($card->post_author);
    if (!$user_info) {
        return;
    }
    $user_email = $user_info->user_email;


    // send to author card email
    $to = $user_email;
    $subject = 'Temwani - Applied';
    $message =  $current_user_name . ' | ' . $current_email . ' | Applied You Card ID='. $post_id ;
    wp_mail($to, $subject, $message);
}

add_shortcode('apply', 'apply_shortcode');