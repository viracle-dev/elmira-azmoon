#!/bin/bash
# Unpack the Persian WordPress package (from fa.wordpress.org) into the site volume.
set -euo pipefail
cd /var/www/html
if [ -f wp-includes/version.php ]; then
  echo "WordPress core already present:"; grep -E 'wp_version =|wp_local_package' wp-includes/version.php; exit 0
fi
php -r '$z = new ZipArchive; if ($z->open("/dl/wordpress-fa_IR.zip") !== true) exit(1); $z->extractTo("/tmp/x"); $z->close();'
cp -a /tmp/x/wordpress/. .
rm -rf /tmp/x
chown -R www-data:www-data .
grep -E 'wp_version =|wp_local_package' wp-includes/version.php
