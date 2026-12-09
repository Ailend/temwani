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
        __( 'Users Data', 'kvkoolitus'),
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


// Card fields (meta key => label and unit)
function temwani_card_fields() {
    return array(
        'mit'       => array('label' => 'Minimum Investment Threshold', 'unit' => '$'),
        'po'        => array('label' => 'PO', 'unit' => '%'),
        'quotation' => array('label' => 'Quotation', 'unit' => '$'),
    );
}

// Save card fields from a request array
function temwani_save_card_fields($post_id, $source) {
    foreach (array_keys(temwani_card_fields()) as $key) {
        if (isset($source[$key])) {
            update_post_meta($post_id, $key, sanitize_text_field(wp_unslash($source[$key])));
        }
    }
}

//Meta Box Card Details
function card_details_metabox() {
    add_meta_box('card_details_metabox', 'Card Details', 'card_details_metabox_callback', array('investor_post_list', 'company_post_list'), 'normal', 'high');
}
add_action('add_meta_boxes', 'card_details_metabox');

function card_details_metabox_callback($post) {
    wp_nonce_field('card_details_metabox_nonce', 'card_details_nonce');
    echo '<table class="form-table" role="presentation">';
    foreach (temwani_card_fields() as $key => $field) {
        ?>
        <tr>
            <th scope="row"><label for="card-<?php echo esc_attr($key); ?>"><?php echo esc_html($field['label']); ?></label></th>
            <td>
                <input type="number" min="0.001" step="0.001" id="card-<?php echo esc_attr($key); ?>" name="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr(get_post_meta($post->ID, $key, true)); ?>" />
                <?php echo esc_html($field['unit']); ?>
            </td>
        </tr>
        <?php
    }
    echo '</table>';
}

function card_details_save_meta($post_id) {
    if (!isset($_POST['card_details_nonce']) || !wp_verify_nonce($_POST['card_details_nonce'], 'card_details_metabox_nonce'))
        return;

    if (!current_user_can('edit_post', $post_id))
        return;

    temwani_save_card_fields($post_id, $_POST);
}
add_action('save_post', 'card_details_save_meta');


