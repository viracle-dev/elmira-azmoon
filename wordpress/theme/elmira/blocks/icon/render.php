<?php
/**
 * آیکون Phosphor؛ اگر «کلاس قاب» داشته باشد داخل یک span با آن کلاس قرار می‌گیرد.
 *
 * @var array $attributes
 */
$icon    = sanitize_html_class( $attributes['icon'] ?? 'sparkle' );
$variant = 'fill' === ( $attributes['variant'] ?? '' ) ? 'fill' : 'light';
$extra   = trim( $attributes['className'] ?? '' );
$wrap    = trim( $attributes['wrapClass'] ?? '' );

$i = sprintf( '<i class="%s" aria-hidden="true"></i>', esc_attr( trim( "ph-$variant ph-$icon " . ( $wrap ? '' : $extra ) ) ) );

if ( $wrap ) {
	printf( '<span class="%s" aria-hidden="true">%s</span>', esc_attr( trim( $wrap . ' ' . $extra ) ), $i );
} else {
	echo $i; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
