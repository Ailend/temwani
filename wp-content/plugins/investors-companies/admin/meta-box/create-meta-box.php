<?php

// Files attached to a card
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

// Users who applied to the card, with a checkbox that grants access to its details
function user_list_metabox() {
    add_meta_box('user_list_metabox', 'Applications', 'user_list_metabox_callback', array('investor_post_list', 'company_post_list'), 'normal', 'high');
}
add_action( 'add_meta_boxes', 'user_list_metabox' );

function user_list_metabox_callback( $post ) {
    wp_nonce_field( 'user_list_metabox_nonce', 'user_list_nonce' );

    $users = get_users(array('meta_key' => ICP_APPLIED_META, 'meta_value' => (string) $post->ID));

    // Users granted access before applications were recorded
    foreach (icp_access_emails($post->ID) as $email) {
        $user = get_user_by('email', $email);
        if ($user && !in_array($user->ID, wp_list_pluck($users, 'ID'), true)) {
            $users[] = $user;
        }
    }

    if (!$users) {
        echo '<p>Nobody has applied to this card yet.</p>';
        return;
    }
    ?>
    <table class="widefat striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Access</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user) : ?>
                <tr>
                    <td><a href="<?php echo esc_url(get_edit_user_link($user->ID)); ?>"><?php echo esc_html($user->display_name); ?></a></td>
                    <td><?php echo esc_html($user->user_email); ?></td>
                    <td><?php echo esc_html(implode(', ', $user->roles)); ?></td>
                    <td>
                        <label>
                            <input type="checkbox" name="user_access[]" value="<?php echo esc_attr($user->user_email); ?>" <?php checked(icp_has_access($user->user_email, $post->ID)); ?> />
                            Granted
                        </label>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p class="description">Checked users see the full card. Save the card to apply the changes.</p>
    <?php
}

function user_list_save_meta( $post_id ) {
    if (!isset($_POST['user_list_nonce']) || !wp_verify_nonce($_POST['user_list_nonce'], 'user_list_metabox_nonce'))
        return;

    if (!current_user_can('edit_post', $post_id))
        return;

    // One meta row per user with access
    delete_post_meta($post_id, 'user_access');
    foreach ((array) ($_POST['user_access'] ?? array()) as $email) {
        $email = sanitize_email(wp_unslash($email));
        if ($email) {
            add_post_meta($post_id, 'user_access', $email);
        }
    }
}
add_action('save_post', 'user_list_save_meta');


// Card fields (meta key => label and unit)
function icp_card_fields() {
    return array(
        'mit'       => array('label' => 'Minimum Investment Threshold', 'unit' => '$'),
        'po'        => array('label' => 'PO', 'unit' => '%'),
        'quotation' => array('label' => 'Quotation', 'unit' => '$'),
    );
}

// Save card fields from a request array
function icp_save_card_fields($post_id, $source) {
    foreach (array_keys(icp_card_fields()) as $key) {
        if (isset($source[$key])) {
            update_post_meta($post_id, $key, sanitize_text_field(wp_unslash($source[$key])));
        }
    }
}

// Card details
function card_details_metabox() {
    add_meta_box('card_details_metabox', 'Card Details', 'card_details_metabox_callback', array('investor_post_list', 'company_post_list'), 'normal', 'high');
}
add_action('add_meta_boxes', 'card_details_metabox');

function card_details_metabox_callback($post) {
    wp_nonce_field('card_details_metabox_nonce', 'card_details_nonce');
    echo '<table class="form-table" role="presentation">';
    foreach (icp_card_fields() as $key => $field) {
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

    icp_save_card_fields($post_id, $_POST);
}
add_action('save_post', 'card_details_save_meta');
