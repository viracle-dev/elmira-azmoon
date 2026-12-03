<?php
/**
 * تصاویر الگوها از کتابخانهٔ رسانه.
 *
 * اسکریپت نصب (scripts/setup-content.php) عکس‌های طرح را در کتابخانهٔ رسانه بارگذاری می‌کند
 * و نقشهٔ «نام-عرضxارتفاع → شناسه» را در گزینهٔ elmira_media ذخیره می‌کند. الگوها با این
 * تابع‌ها بلاک تصویر استاندارد هسته می‌سازند تا مشتری بتواند عکس را از ویرایشگر عوض کند.
 */

defined( 'ABSPATH' ) || exit;

/** @return array{id:int,url:string} */
function elmira_media( $key ) {
	$map = get_option( 'elmira_media', array() );
	if ( isset( $map[ $key ] ) ) {
		$id  = (int) $map[ $key ];
		$url = wp_get_attachment_url( $id );
		if ( $url ) {
			return array( 'id' => $id, 'url' => $url );
		}
	}
	return array( 'id' => 0, 'url' => '' );
}

/** آدرس عکس (برای جاهایی که بلاک تصویر نیست، مثل SVG کپسول‌ها). */
function elmira_media_url( $key ) {
	return elmira_media( $key )['url'];
}

/**
 * بلاک تصویر هسته (core/image) به‌صورت متن سریال‌شده.
 *
 * @param string $key   نام فایل بدون پسوند، مثل serum-600x600.
 * @param string $alt   متن جایگزین.
 * @param string $class کلاس‌های اضافه روی <figure>.
 * @param string $href  اگر داده شود، عکس به این آدرس لینک می‌شود.
 */
function elmira_image( $key, $alt = '', $class = '', $href = '' ) {
	$m     = elmira_media( $key );
	$attrs = array();
	if ( $m['id'] ) {
		$attrs['id'] = $m['id'];
	}
	$attrs['sizeSlug']        = 'full';
	$attrs['linkDestination'] = $href ? 'custom' : 'none';
	if ( $class ) {
		$attrs['className'] = $class;
	}

	$img = sprintf(
		'<img src="%s" alt="%s"%s/>',
		esc_url( $m['url'] ),
		esc_attr( $alt ),
		$m['id'] ? ' class="wp-image-' . $m['id'] . '"' : ''
	);
	if ( $href ) {
		$img = sprintf( '<a href="%s">%s</a>', esc_url( $href ), $img );
	}

	return '<!-- wp:image ' . wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . " -->\n"
		. '<figure class="' . esc_attr( trim( 'wp-block-image size-full ' . $class ) ) . '">' . $img . "</figure>\n"
		. '<!-- /wp:image -->';
}
