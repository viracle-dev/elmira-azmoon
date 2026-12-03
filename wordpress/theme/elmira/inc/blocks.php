<?php
/**
 * بلاک‌های سفارشی، قالب‌بندی‌های متن، سبک‌های بلاک و الگوها.
 */

defined( 'ABSPATH' ) || exit;

/** عدد لاتین → رقم فارسی (۱۲۳٬۴۵۶). */
function elmira_fa( $value ) {
	$s = str_replace( ',', '٬', (string) $value );
	return strtr( $s, array( '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹' ) );
}

/** لینک نسبی مثل «/shop/» را به آدرس کامل سایت تبدیل می‌کند. */
function elmira_link( $url ) {
	$url = trim( (string) $url );
	if ( '' !== $url && '/' === $url[0] && ( ! isset( $url[1] ) || '/' !== $url[1] ) ) {
		return home_url( $url );
	}
	return $url;
}

/** تعداد اقلام سبد خرید ووکامرس. */
function elmira_cart_count() {
	if ( function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}
	return 0;
}

add_filter( 'block_categories_all', function ( $cats ) {
	array_unshift( $cats, array( 'slug' => 'elmira', 'title' => 'المیرا آزمون', 'icon' => null ) );
	return $cats;
} );

add_action( 'init', function () {
	wp_register_script(
		'elmira-blocks-editor',
		ELMIRA_URI . '/assets/js/blocks-editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-rich-text', 'wp-i18n', 'wp-data', 'wp-compose', 'wp-hooks' ),
		elmira_ver( 'assets/js/blocks-editor.js' ),
		true
	);

	foreach ( glob( ELMIRA_DIR . '/blocks/*', GLOB_ONLYDIR ) as $dir ) {
		register_block_type( $dir );
	}

	// سبک‌های دکمهٔ هسته: همان دکمه‌های طرح.
	$styles = array(
		'blush'   => 'صورتی (اصلی)',
		'dark'    => 'تیره',
		'outline' => 'خطی',
		'ghost'   => 'خطی روی تیره',
		'soft'    => 'ملایم',
		'link'    => 'لینک با فلش',
		'arrow'   => 'لینک زیرخط‌دار',
	);
	foreach ( $styles as $name => $label ) {
		register_block_style( 'core/button', array( 'name' => $name, 'label' => $label ) );
	}

	register_block_style( 'core/details', array( 'name' => 'acc', 'label' => 'آکاردئون طرح' ) );
	register_block_style( 'core/heading', array( 'name' => 'display', 'label' => 'تیتر نمایشی' ) );

	register_block_pattern_category( 'elmira-home', array( 'label' => 'المیرا آزمون: صفحهٔ اصلی' ) );
	register_block_pattern_category( 'elmira-parts', array( 'label' => 'المیرا آزمون: اجزا' ) );
} );

// قالب‌بندی‌های متن و بلاک‌ها در ویرایشگر.
add_action( 'enqueue_block_editor_assets', function () {
	wp_enqueue_script( 'elmira-blocks-editor' );
} );
