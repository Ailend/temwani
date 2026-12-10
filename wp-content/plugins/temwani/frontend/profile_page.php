<?php

// Profile page: password and data change links, documents, status, role, avatar and cards
function profile_page_shortcode() {
    $current_user = wp_get_current_user();
    $roles = $current_user->roles;
    $role = array_shift($roles);

    echo '<a class="nav-link" href="'.home_url().'/reset-new-password-profile">Reset Password</a></br>';

    if ($role == 'investor'){
        echo "<label class='reset'>Send notification to change email:</label>";
        echo '<a class="nav-link" href="'.home_url().'/reset-user-data">Reset Email</a></br>';
    }
   ?>
   <br>
   <tr>
       <?php foreach (temwani_documents() as $option => $label) : ?>
       <td>
           <?php
           $url = temwani_document_url($option);
           if( $url ): ?>
               <a href="<?php echo esc_url($url); ?>" ><?php echo esc_html($label); ?></a>
           <?php endif; ?>
       </td>
       <?php endforeach; ?>
   </tr>
   <div class="container" style="margin-top: 70px; display: flex; flex-direction: column;">
       <div class="status">
           <h3>You status</h3>
           <?php echo '<p>' . get_user_meta($current_user->ID, 'status', true) . '</p>'; ?>
       </div>
       <div class="role">
           <h3>You role</h3>
            <?php echo '<p>' . $role . '</p>'; ?>
       </div>
   </div>
   <div class="avatar">
        <?php echo temwani_avatar_upload_form(); ?>
   </div>
    <?php
    echo do_shortcode('[create_post_page]');
}

add_shortcode('profile_page', 'profile_page_shortcode');
