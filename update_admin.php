<?php
// Script untuk update password admin WordPress
require_once('/var/www/html/wp-config.php');
require_once('/var/www/html/wp-includes/pluggable.php');

$password = '230578';
$hash = wp_hash_password($password);

echo "Password yang akan diset: " . $password . "\n";
echo "Hash: " . $hash . "\n";

// Update password di database
global $wpdb;

// Cek apakah user admin sudah ada
$user = $wpdb->get_row("SELECT * FROM wp_users WHERE user_login = 'admin'");

if ($user) {
    // Update password user admin yang sudah ada
    $result = $wpdb->update(
        'wp_users',
        array('user_pass' => $hash),
        array('user_login' => 'admin'),
        array('%s'),
        array('%s')
    );
    echo "Password admin berhasil diupdate!\n";
} else {
    // Buat user admin baru
    $result = $wpdb->insert(
        'wp_users',
        array(
            'user_login' => 'admin',
            'user_pass' => $hash,
            'user_nicename' => 'admin',
            'user_email' => 'admin@indoblue.local',
            'user_registered' => current_time('mysql'),
            'user_status' => 0,
            'display_name' => 'Administrator'
        )
    );
    
    if ($result) {
        $user_id = $wpdb->insert_id;
        
        // Set user sebagai administrator
        $wpdb->insert(
            'wp_usermeta',
            array(
                'user_id' => $user_id,
                'meta_key' => 'wp_capabilities',
                'meta_value' => 'a:1:{s:13:"administrator";b:1;}'
            )
        );
        
        $wpdb->insert(
            'wp_usermeta',
            array(
                'user_id' => $user_id,
                'meta_key' => 'wp_user_level',
                'meta_value' => '10'
            )
        );
        
        echo "User admin berhasil dibuat!\n";
    }
}

echo "Login credentials:\n";
echo "Username: admin\n";
echo "Password: 230578\n";
echo "URL: http://localhost:8080/wp-admin\n";
?>
