<IfModule mod_rewrite.c>
    RewriteEngine On

    # If user requests /version1/public, redirect to clean URL
    RewriteCond %{THE_REQUEST} \s/version1/public/([^\s?]*) [NC]
    RewriteRule ^version1/public/(.*)$ /$1 [L,R=301]

    # Internally rewrite everything else to version1/public
    RewriteCond %{REQUEST_URI} !^/version1/public
    RewriteRule ^(.*)$ version1/public/$1 [L]
</IfModule>