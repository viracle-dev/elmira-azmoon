<?php
/**
 * پل کلاس → data-attribute.
 *
 * بلاک‌های گوتنبرگ فقط «کلاس CSS اضافی» دارند، نه data-attribute. رفتارهای قالب (ورود به دید،
 * دکمهٔ مغناطیسی، اسلایدر و ...) با data-attribute فعال می‌شوند. پس در کلاس بلاک می‌نویسیم:
 *
 *   x-reveal--up      →  data-reveal="up"
 *   x-magnetic        →  data-magnetic
 *   x-mn-row--2       →  data-mn-row="2"
 *   x-booking         →  data-booking + لینک سامانهٔ نوبت‌دهی (تنظیمات › عمومی)
 *   aria-hidden       →  aria-hidden="true"
 *
 * فقط روی اولین تگ خروجی هر بلاک اعمال می‌شود (همان تگی که کلاس بلاک رویش است).
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'render_block', 'elmira_class_bridge', 20, 2 );
add_filter( 'render_block_core/navigation-link', 'elmira_nav_current', 10, 2 );

/**
 * لینک‌های سفارشی منو (مثل /shop/) وقتی همان صفحه باز است «فعال» علامت بخورند،
 * همان کاری که طرح با aria-current می‌کرد.
 */
function elmira_nav_current( $html, $block ) {
	$url = $block['attrs']['url'] ?? '';
	if ( '' === $url || '#' === $url[0] || false !== strpos( $html, 'current-menu-item' ) ) {
		return $html;
	}
	$link_path = trailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) );
	$here      = trailingslashit( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH ) );
	$base      = trailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
	if ( '/' !== $link_path[0] ) {
		$link_path = $base . ltrim( $link_path, '/' );
	}
	if ( $link_path !== $here ) {
		return $html;
	}
	$p = new WP_HTML_Tag_Processor( $html );
	if ( $p->next_tag( 'li' ) ) {
		$p->add_class( 'current-menu-item' );
		if ( $p->next_tag( 'a' ) ) {
			$p->set_attribute( 'aria-current', 'page' );
		}
	}
	return $p->get_updated_html();
}

function elmira_class_bridge( $html, $block ) {
	if ( ! is_string( $html ) || '' === $html ) {
		return $html;
	}
	if ( false === strpos( $html, 'x-' ) && false === strpos( $html, 'aria-' ) && false === strpos( $html, 'focusable' ) ) {
		return $html;
	}

	$p = new WP_HTML_Tag_Processor( $html );
	if ( ! $p->next_tag() ) {
		return $html;
	}
	$class = $p->get_attribute( 'class' );
	if ( ! is_string( $class ) || '' === trim( $class ) ) {
		return $html;
	}

	$keep    = array();
	$changed = false;
	$booking = false;

	foreach ( preg_split( '/\s+/', trim( $class ) ) as $token ) {
		if ( preg_match( '/^x-([a-z0-9-]+?)(?:--(.+))?$/u', $token, $m ) ) {
			$name  = $m[1];
			$value = isset( $m[2] ) ? $m[2] : '';
			$p->set_attribute( 'data-' . $name, '' === $value ? true : $value );
			if ( 'booking' === $name ) {
				$booking = true;
			}
			$changed = true;
			continue;
		}
		if ( 'aria-hidden' === $token ) {
			$p->set_attribute( 'aria-hidden', 'true' );
			$changed = true;
			continue;
		}
		if ( 'aria-live' === $token ) {
			$p->set_attribute( 'aria-live', 'polite' );
			$changed = true;
			continue;
		}
		if ( 'focusable' === $token ) {
			$p->set_attribute( 'tabindex', '0' );
			$changed = true;
			continue;
		}
		$keep[] = $token;
	}

	if ( ! $changed ) {
		return $html;
	}

	if ( $keep ) {
		$p->set_attribute( 'class', implode( ' ', $keep ) );
	} else {
		$p->remove_attribute( 'class' );
	}

	if ( $booking ) {
		// خود عنصر لینک است یا اولین لینک داخلش (مثل دکمهٔ هسته که <a> داخل <div> است).
		if ( 'A' === $p->get_tag() || $p->next_tag( 'a' ) ) {
			$p->set_attribute( 'href', esc_url( elmira_booking_url() ) );
			$p->set_attribute( 'target', '_blank' );
			$p->set_attribute( 'rel', 'noopener' );
		}
	}

	return $p->get_updated_html();
}
