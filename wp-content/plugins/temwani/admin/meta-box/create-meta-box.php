<?php

//Meta Box Data Files
add_action('add_meta_boxes', 'add_contact_form_meta_box');

function add_contact_form_meta_box() {
    add_meta_box('contact-form-meta-box-id', 'Data Files', 'contact_form_meta_box', 'company_post_list', 'normal', 'high');
    add_meta_box('contact-form-meta-box-id', 'Data Files', 'contact_form_meta_box', 'investor_post_list', 'normal', 'high');
}

function contact_form_meta_box($post) {
    $postFiles = get_post_meta($post->ID, 'post_files', true);

    echo '<div class="data_files" style="margin: 20px 0;">';


        if ($postFiles) {
            $attachments = get_children(array(
                'post_type' => 'attachment',
                'posts_per_page' => -1,
                'post_parent' => $post->ID,
                'exclude' => get_post_thumbnail_id()
            ));

            foreach ($attachments as $attachment_id => $attachment) {
                $parsed = parse_url( wp_get_attachment_url( $attachment->ID ) );
                $url = dirname( $parsed [ 'path' ] ) . '/' . rawurlencode( basename( $parsed[ 'path' ] ) );
                ?>
                    <a class="file_src" style="padding: 10px 0; : 100%;" href="<?php echo $url;?>" download>
                        <?php echo $attachment->post_title; ?>
                    </a></br>
                <?php
            }
        } else {
            echo 'No files found!';
        }
    echo '</div>';
}




//Meta Box Select User
function user_list_metabox() {
    add_meta_box(
        'user_list_metabox',
        __( 'Users Data', 'kvkoolitus'),
        'user_list_metabox_callback',
        'investor_post_list',
        'normal',
        'default'
    );
    add_meta_box(
        'user_list_metabox',
        __( 'Course Price', 'kvkoolitus'),
        'user_list_metabox_callback',
        'company_post_list',
        'normal',
        'default'
    );
}
add_action( 'add_meta_boxes', 'user_list_metabox' );


function user_list_metabox_callback( $post ) {

    wp_nonce_field( 'user_list_metabox_nonce', 'user_list_nonce' ); ?>

    <?php

    $user_data   = get_post_meta( $post->ID, 'user_access', true );

    ?>

    <?php
    echo '<select class="users" name="user_list">';
        $admin_email = get_option('admin_email');
        $users = get_users();
        foreach( $users as $user ){
          ?>
            <option <?php
            if (empty($user_data) && $user->user_email == $admin_email){
                echo 'selected';
            }
            if ($user_data == $user->user_email)
                echo 'selected'?>
                    value="<?php echo $user->user_email;?>"><?php echo $user->user_email; ?>
            </option>
          <?php

        }
        echo '</select>';
        $selected_user = $user_data ? get_user_by('email', $user_data) : false;
        if ($selected_user) {
            echo '<span>' . esc_html($selected_user->display_name) . '</span>';
        }

    ?>
        <script type="text/javascript">

            // select categories
            let select = document.querySelector('.users');
            let options = document.querySelectorAll('option')

            options[0].setAttribute("name", "user_list")

            select.addEventListener("change", () => {
                for (let i = 0; i < options.length; i++) {
                    options[i].removeAttribute("name")
                }

                for (let i = 0; i < options.length; i++) {
                    if (select.value === options[i].value) {
                        options[i].setAttribute("name", "user_list")
                    }
                }
            })
            console.log(options);
        </script>
<?php }

function user_list_save_meta( $post_id ) {

    if( !isset( $_POST['user_list_nonce'] ) || !wp_verify_nonce( $_POST['user_list_nonce'],'user_list_metabox_nonce') )
        return;

    if ( !current_user_can( 'edit_post', $post_id ))
        return;

    if ( isset($_POST['user_list']) ) {
        update_post_meta($post_id, 'user_access', sanitize_text_field($_POST['user_list']));
    }

}
add_action('save_post', 'user_list_save_meta');


