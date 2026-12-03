#!/bin/sh
# First-time WordPress install (Persian). Run with:
#   docker compose run --rm -v ./scripts:/scripts:ro wpcli sh /scripts/install.sh
set -eu
cd /var/www/html

if ! wp core is-installed 2>/dev/null; then
  wp core install \
    --url="$WP_URL" \
    --title="المیرا آزمون" \
    --admin_user="$WP_ADMIN_USER" \
    --admin_password="$WP_ADMIN_PASSWORD" \
    --admin_email="$WP_ADMIN_EMAIL" \
    --skip-email
fi

wp option update blogdescription "سالن زیبایی، فروشگاه و آموزشگاه"
wp option update timezone_string "Asia/Tehran"
wp option update date_format "j F Y"
wp option update permalink_structure "/%postname%/"
wp rewrite flush --hard 2>/dev/null || wp rewrite flush

echo "--- locale"
wp language core list --status=active --fields=language,english_name,status
echo "--- checksums (fa_IR)"
wp core verify-checksums --locale=fa_IR || true
