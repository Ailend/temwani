<?php

// Profile Page
function profile_page_shortcode($user) {
    global $post;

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
        <!-- get file mandate -->
       <td>
           <?php
           $file = get_field('mandate', 149);
           if( $file ):
               $url = wp_get_attachment_url( $file ); ?>
               <a href="<?php echo esc_html($url); ?>" >Mandate</a>
           <?php endif; ?>
       </td>
       <!-- get file nda -->
       <td>
           <?php
           $file = get_field('nda', 149);
           if( $file ):
               $url = wp_get_attachment_url( $file ); ?>
               <a href="<?php echo esc_html($url); ?>" >NDA</a>
           <?php endif; ?>
       </td>
   </tr>
   <div class="container" style="margin-top: 70px; display: flex; flex-direction: column;">
       <div class="status">
           <h3>You status</h3>
           <?php
           // user status
                $current_user = wp_get_current_user();
                $user_id = $current_user->ID;
                $status = get_user_meta($user_id, 'status', true);
                echo '<p>' . $status . '</p>';
           ?>
       </div>
       <div class="role">
           <h3>You role</h3>
            <?php
            // user role
                global $wp_roles;

                $current_user = wp_get_current_user();
                $roles = $current_user->roles;
                $role = array_shift( $roles );
                echo '<p>' . $role . '</p>';
            ?>
       </div>
   </div>
   <div class="avatar">
        <?php
            echo do_shortcode('[avatar_upload]');
        ?>
   </div>
    <?php
    //create post page
        echo do_shortcode('[create_post_page]');
    ?>

<?php
}

add_shortcode('profile_page', 'profile_page_shortcode');





