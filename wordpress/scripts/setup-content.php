<?php
/**
 * محتوای نمونهٔ مرحلهٔ ۱ المیرا آزمون: عکس‌ها، محصولات، نوشته‌ها، برگه‌ها و صفحهٔ اصلی.
 * اجرا (دوباره اجرا کردنش امن است):
 *   docker compose run --rm -v ./scripts:/scripts:ro -v ../elmira-theme/assets/img:/src-img:ro wpcli wp eval-file /scripts/setup-content.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

function say( $m ) { WP_CLI::log( $m ); }

/* ---------- ۱. عکس‌ها در کتابخانهٔ رسانه ---------- */
$needed = array(
	'p_bun-96x96', 'p_laugh-96x96', 'p_red-96x96', 'p_stripe-96x96', 'redhair-900x1100',
	'interior_round-800x1000', 'palette-800x1000', 'brushes-800x1000', 'eye_makeup-300x300',
	'hair_iron-640x450', 'nails-640x450', 'eye_makeup-640x450', 'dropper-640x450', 'facial-640x450', 'wash-640x450',
	'wash-440x560', 'balayage-440x560', 'facial-440x560', 'nails-440x560', 'eye_makeup-440x560', 'face_makeup-440x560',
	'face_makeup-900x560', 'tools-900x560', 'interior_round-1240x1400',
	'p_bun-500x620', 'p_laugh-500x620', 'p_red-500x620', 'p_stripe-500x620',
	'serum-600x600', 'green_jars-600x600', 'palette-600x600', 'cream-600x600',
	'facial-700x470', 'wash-700x470', 'brushes-700x470',
	'face_makeup-200x200', 'nailart-200x200', 'balayage-200x200', 'interior_round-200x200', 'cream_swipe-200x200', 'curly_pink-200x200',
);
$map = get_option( 'elmira_media', array() );
foreach ( $needed as $key ) {
	if ( isset( $map[ $key ] ) && get_post( $map[ $key ] ) ) {
		continue;
	}
	$src = "/src-img/$key.webp";
	if ( ! file_exists( $src ) ) {
		WP_CLI::warning( "missing $src" );
		continue;
	}
	$tmp = wp_tempnam( $key );
	copy( $src, $tmp );
	$id = media_handle_sideload( array( 'name' => "$key.webp", 'tmp_name' => $tmp ), 0, 'المیرا آزمون: ' . $key );
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( "$key: " . $id->get_error_message() );
		continue;
	}
	$map[ $key ] = $id;
}
update_option( 'elmira_media', $map, false );
say( 'media: ' . count( $map ) );
$img = function ( $key ) use ( $map ) { return isset( $map[ $key ] ) ? (int) $map[ $key ] : 0; };

/* ---------- ۲. تنظیمات ووکامرس ---------- */
$wc = array(
	'woocommerce_currency'           => 'IRT',
	'woocommerce_currency_pos'       => 'right_space',
	'woocommerce_price_num_decimals' => '0',
	'woocommerce_price_thousand_sep' => ',',
	'woocommerce_price_decimal_sep'  => '.',
	'woocommerce_default_country'    => 'IR:THR',
	'woocommerce_coming_soon'        => 'no',
	'woocommerce_store_pages_only'   => 'no',
	'woocommerce_enable_reviews'     => 'yes',
	'woocommerce_enable_review_rating' => 'yes',
	'woocommerce_onboarding_profile' => array( 'skipped' => true ),
	'woocommerce_task_list_hidden'   => 'yes',
	'woocommerce_show_marketplace_suggestions' => 'no',
	'woocommerce_allow_tracking'     => 'no',
);
foreach ( $wc as $k => $v ) {
	update_option( $k, $v );
}
foreach ( array( 'shop' => 'woocommerce_shop_page_id', 'cart' => 'woocommerce_cart_page_id', 'checkout' => 'woocommerce_checkout_page_id', 'my-account' => 'woocommerce_myaccount_page_id' ) as $slug => $opt ) {
	$pid = (int) get_option( $opt );
	if ( $pid ) {
		wp_update_post( array( 'ID' => $pid, 'post_name' => $slug ) );
	}
}

/* ---------- ۳. محصولات نمونه ---------- */
function elmira_term( $name, $tax, $slug ) {
	$t = get_term_by( 'slug', $slug, $tax );
	if ( $t ) {
		return (int) $t->term_id;
	}
	$r = wp_insert_term( $name, $tax, array( 'slug' => $slug ) );
	return is_wp_error( $r ) ? 0 : (int) $r['term_id'];
}
$cat_skin = elmira_term( 'مراقبت پوست', 'product_cat', 'skin-care' );
$cat_hair = elmira_term( 'مراقبت مو', 'product_cat', 'hair-care' );
$cat_mkup = elmira_term( 'آرایشی', 'product_cat', 'makeup' );
$tag_off  = elmira_term( '٪۱۵ تخفیف', 'product_tag', 'off-15' );
$tag_new  = elmira_term( 'جدید', 'product_tag', 'new' );

$products = array(
	array( 'serum-brightening', 'سرم روشن‌کنندهٔ پوست', 565000, 480000, $cat_skin, $tag_off, 4, 'serum-600x600', 40 ),
	array( 'hair-mask', 'ماسک تقویت‌کنندهٔ مو', 320000, '', $cat_hair, $tag_new, 5, 'green_jars-600x600', 30 ),
	array( 'eyeshadow-palette', 'پالت سایهٔ چشم', 690000, '', $cat_mkup, 0, 4, 'palette-600x600', 20 ),
	array( 'sunscreen-spf50', 'کرم ضدآفتاب SPF50', 390000, '', $cat_skin, 0, 5, 'cream-600x600', 10 ),
);
foreach ( $products as $p ) {
	list( $slug, $name, $regular, $sale, $cat, $tag, $rating, $image, $sales ) = $p;
	$existing = get_page_by_path( $slug, OBJECT, 'product' );
	$product  = $existing ? wc_get_product( $existing->ID ) : new WC_Product_Simple();
	$product->set_name( $name );
	$product->set_slug( $slug );
	$product->set_status( 'publish' );
	$product->set_regular_price( (string) $regular );
	$product->set_sale_price( '' === $sale ? '' : (string) $sale );
	$product->set_category_ids( array( $cat ) );
	$product->set_tag_ids( $tag ? array( $tag ) : array() );
	$product->set_image_id( $img( $image ) );
	$product->set_short_description( '[متن نمونه] توضیح کوتاه محصول؛ پیش از انتشار با متن واقعی جایگزین شود.' );
	$product->set_reviews_allowed( true );
	$product->set_manage_stock( false );
	$product->set_stock_status( 'instock' );
	$id = $product->save();
	update_post_meta( $id, 'total_sales', $sales );

	if ( ! get_comments( array( 'post_id' => $id, 'count' => true ) ) ) {
		$cid = wp_insert_comment( array(
			'comment_post_ID'  => $id,
			'comment_author'   => 'مشتری نمونه',
			'comment_content'  => '[نظر نمونه] از نتیجه راضی بودم.',
			'comment_type'     => 'review',
			'comment_approved' => 1,
		) );
		update_comment_meta( $cid, 'rating', $rating );
	}
	$product = wc_get_product( $id );
	$product->set_rating_counts( array( $rating => 1 ) );
	$product->set_average_rating( $rating );
	$product->set_review_count( 1 );
	$product->save();
	say( "product $id $name" );
}
delete_transient( 'wc_products_onsale' );

/* ---------- ۴. نوشته‌های مجله ---------- */
foreach ( array( 1 ) as $default ) {
	$hello = get_post( 1 );
	if ( $hello && 'post' === $hello->post_type ) {
		wp_delete_post( 1, true );
	}
}
$sample = get_page_by_path( 'sample-page' );
if ( $sample ) {
	wp_delete_post( $sample->ID, true );
}
$pc_skin = elmira_term( 'مراقبت پوست', 'category', 'skin-care' );
$pc_hair = elmira_term( 'مو و رنگ', 'category', 'hair-color' );
$pc_edu  = elmira_term( 'آموزش', 'category', 'tutorials' );

$para = '<!-- wp:paragraph --><p>[متن نمونه] این پاراگراف جای متن واقعی مقاله است. پیش از انتشار، متن کامل را نویسندهٔ مجله یا کارشناس سالن می‌نویسد؛ نکته‌ها، مراحل و توصیه‌هایی که برای خواننده کاربردی است، همراه با تصویر و جمع‌بندی کوتاه در انتها. طول این متن طوری انتخاب شده که زمان مطالعهٔ نمایش داده‌شده در صفحهٔ اصلی با طرح یکی باشد.</p><!-- /wp:paragraph -->';
$posts = array(
	array( 'skin-after-facial', 'روتین پوست بعد از فیشیال: ۴۸ ساعت اول', $pc_skin, 'facial-700x470', 5, '-1 days' ),
	array( 'hair-color-last-longer', 'چطور رنگ مو دیرتر بشوید؟', $pc_hair, 'wash-700x470', 8, '-2 days' ),
	array( 'wash-makeup-brushes', 'برس‌های آرایشی را چطور بشوییم', $pc_edu, 'brushes-700x470', 4, '-3 days' ),
);
foreach ( $posts as $p ) {
	list( $slug, $title, $cat, $image, $minutes, $when ) = $p;
	// بلاک «زمان مطالعه» ۱۸۹ کلمه در دقیقه حساب می‌کند؛ هر پاراگراف نمونه ۶۳ کلمه است.
	$content = str_repeat( $para . "\n\n", (int) round( $minutes * 189 / 63 ) );
	$existing = get_page_by_path( $slug, OBJECT, 'post' );
	$data     = array(
		'post_type'     => 'post',
		'post_status'   => 'publish',
		'post_name'     => $slug,
		'post_title'    => $title,
		'post_content'  => $content,
		'post_category' => array( $cat ),
		'post_date'     => gmdate( 'Y-m-d H:i:s', strtotime( $when ) + 3.5 * HOUR_IN_SECONDS ),
	);
	if ( $existing ) {
		$data['ID'] = $existing->ID;
	}
	$pid = wp_insert_post( $data );
	set_post_thumbnail( $pid, $img( $image ) );
	say( "post $pid $title" );
}

/* ---------- ۵. برگه‌های مرحله‌های بعد ---------- */
$soon = '<!-- wp:paragraph {"className":"ph2-sub"} --><p class="ph2-sub">این صفحه در مرحله‌های بعدی پروژه ساخته می‌شود.</p><!-- /wp:paragraph -->';
$pages = array(
	'services' => 'خدمات سالن',
	'academy'  => 'آموزشگاه',
	'gallery'  => 'گالری نمونه‌کار',
	'about'    => 'درباره ما',
	'contact'  => 'تماس با ما',
	'enroll'   => 'ثبت‌نام در دوره',
	'blog'     => 'مجلهٔ زیبایی',
);
$ids = array();
foreach ( $pages as $slug => $title ) {
	$existing = get_page_by_path( $slug );
	$ids[ $slug ] = $existing ? $existing->ID : wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_name'    => $slug,
		'post_title'   => $title,
		'post_content' => 'blog' === $slug ? '' : $soon,
	) );
}

/* ---------- ۶. صفحهٔ اصلی از الگوهای قالب ---------- */
$sections = array( 'home-hero', 'home-about', 'home-services', 'home-features', 'home-shop', 'home-quality', 'home-tips', 'home-team', 'home-reviews', 'home-blog' );
$registry = WP_Block_Patterns_Registry::get_instance();
$parts    = array();
foreach ( $sections as $s ) {
	$pattern = $registry->get_registered( 'elmira/' . $s );
	if ( ! $pattern ) {
		WP_CLI::error( "pattern elmira/$s not registered" );
	}
	$parts[] = trim( $pattern['content'] );
}
$home    = get_page_by_path( 'home' );
// wp_insert_post بک‌اسلش‌ها را برمی‌دارد؛ بدون wp_slash، «--» در ویژگی‌های بلاک خراب می‌شود.
$home_id = wp_insert_post( wp_slash( array(
	'ID'           => $home ? $home->ID : 0,
	'post_type'    => 'page',
	'post_status'  => 'publish',
	'post_name'    => 'home',
	'post_title'   => 'خانه',
	'post_content' => implode( "\n\n", $parts ),
) ) );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home_id );
update_option( 'page_for_posts', $ids['blog'] );
update_option( 'blogname', 'المیرا آزمون' );
say( "home page $home_id (" . strlen( implode( '', $parts ) ) . ' bytes)' );

flush_rewrite_rules();
WP_CLI::success( 'content ready' );
