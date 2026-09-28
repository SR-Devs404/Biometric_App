#!/bin/bash
set -e

# Run from the folder this script lives in (version1)
cd "$(dirname "$0")"

echo "================================="
echo "Chronix Deployment Started"
echo "================================="

[ -f .env ] || { echo ".env missing"; exit 1; }

# --- 1. Composer install ---
if command -v composer >/dev/null 2>&1; then
    COMPOSER="composer"
else
    if [ ! -f composer.phar ]; then
        echo "Composer not found, downloading composer.phar..."
        php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
        php composer-setup.php --quiet
        rm -f composer-setup.php
    fi
    COMPOSER="php composer.phar"
fi

echo "Installing Composer dependencies..."
$COMPOSER install --no-dev --optimize-autoloader --no-interaction

# --- 2. Create public/.htaccess ---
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

# --- 3. Laravel housekeeping ---
echo "Clearing Laravel cache..."
php artisan optimize:clear

echo "Creating storage link..."
php artisan storage:link || true

echo "================================="
echo "Chronix Deployment Completed"
echo "================================="