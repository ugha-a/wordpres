#!/bin/bash

echo "🔧 Memperbaiki permissions admin WordPress..."

# Restart WordPress container untuk clear cache
echo "📦 Restart WordPress container..."
docker-compose restart wordpress

# Tunggu container siap
echo "⏳ Menunggu WordPress siap..."
sleep 10

# Update permissions di WordPress
echo "🔑 Update user permissions..."
docker-compose exec wordpress php -r "
require_once('/var/www/html/wp-config.php');
\$user = get_user_by('login', 'admin');
if (\$user) {
    \$user->remove_all_caps();
    \$user->add_role('administrator');
    echo 'Admin role updated successfully\n';
} else {
    echo 'User admin not found\n';
}
"

echo "✅ Selesai! Coba login lagi ke WordPress admin."
echo "🌐 URL: http://localhost:8080/wp-admin"
echo "👤 Username: admin"
echo "🔐 Password: 230578"
