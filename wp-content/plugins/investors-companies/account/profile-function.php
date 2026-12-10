<?php

// Change password form for a logged-in user
function pippin_change_password_form() {
    global $post;

    if (is_singular()) :
        $current_url = get_permalink($post->ID);
    else :
        $current_url = home_url(wp_unslash($_SERVER['REQUEST_URI'] ?? '/'));
    endif;
    $redirect = $current_url;

    ob_start();

    pippin_show_error_messages(); ?>

    <?php if(isset($_GET['password-reset']) && $_GET['password-reset'] == 'true') { ?>
        <div class="pippin_message success">
            <span><?php _e('Password changed successfully', 'rcp'); ?></span>
        </div>
    <?php } ?>
    <form id="pippin_password_form" method="POST" action="<?php echo $current_url; ?>">
        <fieldset>
            <p>
                <label for="pippin_user_pass"><?php _e('New Password', 'rcp'); ?></label>
                <input name="pippin_user_pass" id="pippin_user_pass" class="required" type="password"/>
            </p>
            <p>
                <label for="pippin_user_pass_confirm"><?php _e('Password Confirm', 'rcp'); ?></label>
                <input name="pippin_user_pass_confirm" id="pippin_user_pass_confirm" class="required" type="password"/>
            </p>
            <p>
                <input type="hidden" name="pippin_action" value="reset-password"/>
                <input type="hidden" name="pippin_redirect" value="<?php echo $redirect; ?>"/>
                <input type="hidden" name="pippin_password_nonce" value="<?php echo wp_create_nonce('rcp-password-nonce'); ?>"/>
                <input id="pippin_password_submit" type="submit" value="<?php _e('Change Password', 'pippin'); ?>"/>
            </p>
        </fieldset>
    </form>
    <?php
    return ob_get_clean();
}

// Change password form shortcode
function pippin_reset_password_form() {
    if(is_user_logged_in()) {
        return pippin_change_password_form();
    }
}
add_shortcode('password_form', 'pippin_reset_password_form');


// Save the new password
function pippin_reset_password() {
    if(isset($_POST['pippin_action']) && $_POST['pippin_action'] == 'reset-password') {

        global $user_ID;

        if(!is_user_logged_in())
            return;

        if(wp_verify_nonce($_POST['pippin_password_nonce'], 'rcp-password-nonce')) {

            if($_POST['pippin_user_pass'] == '' || $_POST['pippin_user_pass_confirm'] == '') {
                pippin_errors()->add('password_empty', __('Please enter a password, and confirm it', 'pippin'));
            }
            if($_POST['pippin_user_pass'] != $_POST['pippin_user_pass_confirm']) {
                pippin_errors()->add('password_mismatch', __('Passwords do not match', 'pippin'));
            }

            $errors = pippin_errors()->get_error_messages();

            if(empty($errors)) {
                $user_data = array(
                    'ID' => $user_ID,
                    'user_pass' => $_POST['pippin_user_pass']
                );
                wp_update_user($user_data);
                wp_redirect(add_query_arg('password-reset', 'true', $_POST['pippin_redirect']));
                exit;
            }
        }
    }
}
add_action('init', 'pippin_reset_password');

// Name and phone form for a logged-in user
function icp_profile_details_form() {
    $user = wp_get_current_user();

    ob_start();
    ?>
    <form id="icp_profile_form" class="icp-profile-form" method="post">
        <?php if (isset($_GET['profile-updated'])) : ?>
            <p class="icp-profile-message">Profile updated.</p>
        <?php endif; ?>
        <p>
            <label for="icp_first_name">Name Company or Investor</label>
            <input type="text" name="icp_first_name" id="icp_first_name" value="<?php echo esc_attr($user->first_name); ?>" required />
        </p>
        <p>
            <label for="icp_phone">Phone (format: xxxx-xxx-xxxx)</label>
            <input type="text" name="icp_phone" id="icp_phone" value="<?php echo esc_attr(get_user_meta($user->ID, 'phone', true)); ?>" pattern="^\d{4}-\d{3}-\d{4}$" required />
        </p>
        <?php wp_nonce_field('icp-profile', 'icp_profile_nonce'); ?>
        <input type="submit" value="Save profile" />
    </form>
    <?php
    return ob_get_clean();
}

// Save the name and phone
function icp_save_profile_details() {
    if (!isset($_POST['icp_profile_nonce']) || !is_user_logged_in()) {
        return;
    }
    if (!wp_verify_nonce($_POST['icp_profile_nonce'], 'icp-profile')) {
        return;
    }

    $user_id = get_current_user_id();
    $name = sanitize_text_field(wp_unslash($_POST['icp_first_name'] ?? ''));
    $phone = sanitize_text_field(wp_unslash($_POST['icp_phone'] ?? ''));

    if ($name !== '') {
        // The status email is only for changes made by the administrator
        remove_action('profile_update', 'notify_me_by_email', 10);
        wp_update_user(array('ID' => $user_id, 'first_name' => $name, 'display_name' => $name));
    }
    if ($phone !== '') {
        update_user_meta($user_id, 'phone', $phone);
    }

    wp_safe_redirect(add_query_arg('profile-updated', '1', remove_query_arg('profile-updated', wp_get_raw_referer() ?: home_url('/account/'))));
    exit;
}
add_action('template_redirect', 'icp_save_profile_details');
