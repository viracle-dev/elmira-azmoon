<?php
/**
 * هماهنگی ووکامرس با طرح: ارقام فارسی، تومان، و حذف استایل‌های اضافه.
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

// قیمت‌ها با رقم فارسی نمایش داده شوند.
add_filter( 'formatted_woocommerce_price', function ( $formatted ) {
	return elmira_fa( $formatted );
}, 20 );

// «تومان» بعد از عدد با فاصله.
add_filter( 'woocommerce_currency_symbol', function ( $symbol, $currency ) {
	return 'IRT' === $currency ? 'تومان' : $symbol;
}, 10, 2 );

// متن کوتاه دکمهٔ افزودن، مثل طرح.
add_filter( 'woocommerce_product_add_to_cart_text', function ( $text, $product ) {
	return $product && $product->is_purchasable() && $product->is_in_stock() ? 'افزودن به سبد' : $text;
}, 10, 2 );

// تعداد سبد در پاسخ‌های AJAX ووکامرس به‌روز شود (برای صفحه‌های کلاسیک).
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$n = elmira_cart_count();
	$fragments['span.cart-count'] = sprintf( '<span class="cart-count" data-n="%d">%s</span>', $n, esc_html( elmira_fa( $n ) ) );
	return $fragments;
} );
