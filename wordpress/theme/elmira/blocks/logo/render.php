<?php
/**
 * لوگو به‌صورت ماسک CSS (کلاس‌های logo-mark و logo-full در theme.css).
 *
 * @var array $attributes
 */
$variant = 'full' === ( $attributes['variant'] ?? '' ) ? 'logo-full' : 'logo-mark';
$class   = trim( $attributes['className'] ?? '' );

// لوگوی تزئینی تنها (بدون لینک و متن): فقط خود span لوگو با همهٔ کلاس‌ها.
if ( empty( $attributes['link'] ) && '' === trim( $attributes['text'] ?? '' ) ) {
	printf( '<span class="%s" aria-hidden="true"></span>', esc_attr( trim( $variant . ' ' . ( $attributes['logoClass'] ?? '' ) . ' ' . $class ) ) );
	return;
}

$logo    = sprintf( '<span class="%s" aria-hidden="true"></span>', esc_attr( trim( $variant . ' ' . ( $attributes['logoClass'] ?? '' ) ) ) );
$text    = trim( $attributes['text'] ?? '' );
$inner   = $logo . ( '' !== $text ? '<span>' . esc_html( $text ) . '</span>' : '' );

if ( ! empty( $attributes['link'] ) ) {
	printf( '<a href="%s" class="%s" aria-label="%s">%s</a>', esc_url( home_url( '/' ) ), esc_attr( $class ), esc_attr( get_bloginfo( 'name' ) . '، صفحه اصلی' ), $inner ); // phpcs:ignore
} else {
	printf( '<span class="%s">%s</span>', esc_attr( $class ), $inner ); // phpcs:ignore
}
