<?php
include 'config/db.php';

// Array of users to reset passwords
$users = [
    ['email' => 'admin@rakita.com', 'new_password' => 'admin123'],
    ['email' => 'guide@rakita.com', 'new_password' => 'guide123'],
    ['email' => 'jane@rakita.com', 'new_password' => 'jane123']
];

foreach($users as $user){
    $hash = password_hash($user['new_password'], PASSWORD_DEFAULT);

    $sql = "UPDATE users SET password='$hash' WHERE email='{$user['email']}'";
    mysqli_query($conn, $sql);

    echo "Password reset for {$user['email']} to {$user['new_password']}<br>";
}

echo "<br>All passwords have been reset successfully!";
?>