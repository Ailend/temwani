<?php

// Extra fields on the user profile screen
function custom_user_profile_fields($user){
    $phone = $role = $status = '';
    if (is_object($user)) {
        $phone = esc_attr( get_the_author_meta( 'phone', $user->ID ) );
        $role = get_user_meta($user->ID,'roles',true);
        $status = get_user_meta($user->ID,'status',true);
    }
    ?>
    <h3>Extra profile information</h3>
    <table class="form-table">
        <tr>
            <th><label for="phone">Phone Number</label></th>
            <td>
                <input type="text" class="regular-text" name="phone" value="<?php echo $phone; ?>" id="phone" /><br />
            </td>
        </tr>
        <tr>
            <th><label for="roles">User Role Type:</label></th>
            <td>
                <input type="text" class="regular-text" name="roles" value="<?php echo $role; ?>" id="roles" /><br />
            </td>
        </tr>
        <tr>
            <th><label for="status">User Status:</label></th>
            <td>
                <select name="status" id="status_select">
                    <option value="Pending" <?php selected( $status, 'Pending' ); ?>>Your profile is pending</option>
                    <option value="Approved" <?php selected( $status, 'Approved' ); ?>>Approved</option>
                    <option value="NoApproved" <?php selected( $status, 'NoApproved' ); ?>>NoApproved</option>
                </select>
            </td>
        </tr>
    </table>
    <?php
}
add_action( 'show_user_profile', 'custom_user_profile_fields' );
add_action( 'edit_user_profile', 'custom_user_profile_fields' );
add_action( "user_new_form", "custom_user_profile_fields" );

// Save the extra fields; only administrators can change them
function save_custom_user_profile_fields($user_id){
    if(!current_user_can('manage_options'))
        return false;

    foreach (array('phone', 'roles', 'status') as $field) {
        if (isset($_POST[$field])) {
            update_user_meta($user_id, $field, sanitize_text_field(wp_unslash($_POST[$field])));
        }
    }
}
add_action('user_register', 'save_custom_user_profile_fields');
add_action('profile_update', 'save_custom_user_profile_fields');
