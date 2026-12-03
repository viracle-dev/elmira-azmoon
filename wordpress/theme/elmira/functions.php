<?php
/**
 * قالب بلاکی المیرا آزمون.
 *
 * محتوا همه با بلاک‌ها ساخته می‌شود؛ این فایل فقط ابزارهای قالب را بار می‌کند:
 * استایل و اسکریپت، بلاک‌های سفارشی، تنظیم لینک نوبت‌دهی و پل کلاس به data-attribute.
 */

defined( 'ABSPATH' ) || exit;

define( 'ELMIRA_VERSION', '0.1.0' );
define( 'ELMIRA_DIR', get_template_directory() );
define( 'ELMIRA_URI', get_template_directory_uri() );

require ELMIRA_DIR . '/inc/setup.php';
require ELMIRA_DIR . '/inc/bridge.php';
require ELMIRA_DIR . '/inc/media.php';
require ELMIRA_DIR . '/inc/blocks.php';
require ELMIRA_DIR . '/inc/woocommerce.php';
