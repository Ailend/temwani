<?php

// All users with their role and status
$users = get_users(array('orderby' => 'login', 'order' => 'ASC'));

if (!empty($users)) {
    echo '<div class="admin-user-list">';
    foreach ($users as $user) {
        echo "<ul class='list' style='display: flex'>";
        echo "<li class='admin-user-data'><a href='../wp-admin/user-edit.php?user_id=$user->ID'>{$user->display_name} | {$user->user_email}</a></li>\n";
        echo "<li class='admin-user-data' style='margin-left: 20px;'>{$user->roles[0]}</li>\n";
        echo "<li class='admin-user-data' style='margin-left: 20px;'>{$user->status}</li>\n";
        echo "</ul>";
    }
    echo '</div>';
}
