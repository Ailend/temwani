<?php

// Investor users with their status
$users = get_users(array('role' => 'investor', 'orderby' => 'login', 'order' => 'ASC'));

if (!empty($users)) {
    echo '<ul class="admin-user-list">';
    foreach ($users as $user) {
        echo "<li class='admin-user-data'><a href='../wp-admin/user-edit.php?user_id=$user->ID'>{$user->display_name} | {$user->user_email}</a></li>\n";
        echo "<li class='admin-user-data' style='margin-left: 20px;'>{$user->status}</li>\n";
    }
    echo '</ul>';
}
