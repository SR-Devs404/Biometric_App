#!/bin/bash

set -e

echo "================================="
echo "Chronix Deployment Started"
echo "================================="

# Laravel project directory
cd /home/YOUR_USERNAME/domains/biometric.juz4u.com/public_html/version1

echo "Installing Composer dependencies..."

composer install --no-dev --optimize-autoloader

echo "Creating public/.htaccess..."

cat > public/.htaccess <<'EOF'
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
EOF

echo "Clearing Laravel cache..."

php artisan optimize:clear

echo "Creating storage link..."

php artisan storage:link || true

echo "================================="
echo "Chronix Deployment Completed"
echo "================================="