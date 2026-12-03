<?php
/**
 * راه‌اندازی قالب: پشتیبانی‌ها، استایل‌ها، اسکریپت‌ها و تنظیمات.
 */

defined( 'ABSPATH' ) || exit;

/** نسخهٔ فایل برای شکستن کش هنگام توسعه. */
function elmira_ver( $rel ) {
	$file = ELMIRA_DIR . '/' . $rel;
	return file_exists( $file ) ? ELMIRA_VERSION . '.' . filemtime( $file ) : ELMIRA_VERSION;
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'woocommerce' );
	remove_theme_support( 'core-block-patterns' );

	// همان استایل‌های سایت داخل ویرایشگر، تا ظاهر ویرایشگر و سایت یکی باشد.
	add_editor_style( array(
		'assets/css/base.css',
		'assets/icons/light/style.css',
		'assets/icons/fill/style.css',
		'assets/css/theme.css',
		'assets/css/blocks.css',
		'assets/css/home.css',
		'assets/css/editor.css',
	) );
} );

/** فهرست استایل‌های سایت به ترتیب. */
function elmira_styles() {
	return array(
		'elmira-base'     => 'assets/css/base.css',
		'elmira-ph-light' => 'assets/icons/light/style.css',
		'elmira-ph-fill'  => 'assets/icons/fill/style.css',
		'elmira-theme'    => 'assets/css/theme.css',
		'elmira-blocks'   => 'assets/css/blocks.css',
		'elmira-home'     => 'assets/css/home.css',
	);
}

// بعد از global-styles بار می‌شوند تا استایل‌های قالب برنده شوند.
add_action( 'wp_enqueue_scripts', function () {
	$prev = array( 'global-styles' );
	foreach ( elmira_styles() as $handle => $rel ) {
		wp_enqueue_style( $handle, ELMIRA_URI . '/' . $rel, $prev, elmira_ver( $rel ) );
		$prev = array( $handle );
	}

	wp_enqueue_script( 'elmira-theme', ELMIRA_URI . '/assets/js/theme.js', array(), elmira_ver( 'assets/js/theme.js' ), array( 'in_footer' => true ) );
	wp_localize_script( 'elmira-theme', 'elmiraTheme', array(
		'bookingUrl' => elmira_booking_url(),
		'storeApi'   => esc_url_raw( rest_url( 'wc/store/v1/cart' ) ),
		'nonce'      => wp_create_nonce( 'wc_store_api' ),
	) );
}, 20 );

// فونت‌های اصلی زودتر دانلود شوند.
add_action( 'wp_head', function () {
	foreach ( array( 'vazirmatn-wght.woff2', 'markazi-text-arabic-wght.woff2' ) as $f ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( ELMIRA_URI . '/assets/fonts/' . $f ) );
	}
}, 2 );

// حالت تیره/روشن قبل از نقاشی صفحه تنظیم شود (بدون پرش رنگ).
add_action( 'wp_head', function () {
	echo "<script>(function(){var t;try{t=localStorage.getItem('ea-theme');}catch(e){}var d=t?t==='dark':matchMedia('(prefers-color-scheme: dark)').matches;document.documentElement.classList.add(d?'dark':'light');})();</script>\n";
	echo '<meta name="theme-color" content="#7f264b">' . "\n";
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" type="image/png" sizes="32x32" href="%s">' . "\n", esc_url( ELMIRA_URI . '/assets/brand/icon-32.png' ) );
		printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( ELMIRA_URI . '/assets/brand/icon-180.png' ) );
	}
}, 1 );

// اجزای ثابت صفحه که محتوا نیستند: پرده، نوار پیشرفت، لینک پرش.
add_action( 'wp_body_open', function () {
	?>
<div class="curtain" aria-hidden="true">
  <div class="curtain-mark"><span class="logo-full"></span><div class="curtain-bar"></div></div>
</div>
<noscript><style>.curtain{display:none}</style></noscript>
<div class="scroll-progress" aria-hidden="true"><span></span></div>
<a href="#main" class="skip">پرش به محتوای اصلی</a>
	<?php
} );

add_action( 'wp_footer', function () {
	?>
<div class="overlay" aria-hidden="true"></div>
<div class="toasts" aria-live="polite"></div>
<button type="button" class="to-top" aria-label="برگشت به بالای صفحه">
  <svg viewBox="0 0 50 50" aria-hidden="true"><circle cx="25" cy="25" r="23"/></svg>
  <i class="ph-light ph-arrow-up" aria-hidden="true"></i>
</button>
	<?php
}, 5 );

// ایموجی وردپرس لازم نیست.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/* ---------- تنظیم لینک سامانهٔ نوبت‌دهی (تنظیمات › عمومی) ---------- */

function elmira_booking_url() {
	$url = get_option( 'elmira_booking_url', '' );
	return $url ? $url : '#booking-system-url';
}

add_action( 'admin_init', function () {
	register_setting( 'general', 'elmira_booking_url', array(
		'type'              => 'string',
		'sanitize_callback' => 'esc_url_raw',
		'default'           => '',
		'show_in_rest'      => true,
	) );
	add_settings_field( 'elmira_booking_url', 'لینک سامانهٔ نوبت‌دهی سالن', function () {
		printf(
			'<input type="url" name="elmira_booking_url" id="elmira_booking_url" value="%s" class="regular-text ltr" placeholder="https://"><p class="description">همهٔ دکمه‌های «رزرو نوبت» سایت به این آدرس می‌روند و در تب جدید باز می‌شوند.</p>',
			esc_attr( get_option( 'elmira_booking_url', '' ) )
		);
	}, 'general', 'default', array( 'label_for' => 'elmira_booking_url' ) );
} );
