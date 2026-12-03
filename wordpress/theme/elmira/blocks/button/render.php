<?php
/**
 * دکمهٔ آیکونی.
 *
 * @var array $attributes
 */
$kind  = $attributes['kind'] ?? 'link';
$class = trim( $attributes['className'] ?? '' );
$label = $attributes['label'] ?? '';
$icon  = sanitize_html_class( $attributes['icon'] ?? 'arrow-left' );

if ( 'theme' === $kind ) {
	printf(
		'<button type="button" class="%s" data-theme-toggle aria-label="%s"><i class="ph-light ph-sun sun" aria-hidden="true"></i><i class="ph-light ph-moon-stars moon" aria-hidden="true"></i></button>',
		esc_attr( trim( $class . ' theme-toggle' ) ),
		esc_attr( $label ? $label : 'تغییر حالت روشن و تیره' )
	);
	return;
}

if ( 'heart' === $kind ) {
	$name = isset( $block->context['postId'] ) ? get_the_title( $block->context['postId'] ) : get_the_title();
	printf(
		'<button type="button" class="%s" aria-pressed="false" aria-label="%s"><i class="ph-light ph-heart" aria-hidden="true"></i><i class="ph-fill ph-heart" aria-hidden="true"></i></button>',
		esc_attr( trim( 'heart ' . $class ) ),
		esc_attr( $label ? $label : 'افزودن ' . $name . ' به علاقه‌مندی‌ها' )
	);
	return;
}

if ( 'cart' === $kind ) {
	$n = elmira_cart_count();
	printf(
		'<button type="button" class="%s" data-open="cart-drawer" aria-controls="cart-drawer" aria-expanded="false" aria-label="%s"><i class="ph-light ph-%s" aria-hidden="true"></i><span class="cart-count" data-n="%d">%s</span></button>',
		esc_attr( trim( $class . ' cart-target' ) ),
		esc_attr( $label ? $label : 'سبد خرید' ),
		esc_attr( $icon ),
		$n,
		esc_html( elmira_fa( $n ) )
	);
	return;
}

$i   = sprintf( '<i class="ph-light ph-%s" aria-hidden="true"></i>', esc_attr( $icon ) );
$url = trim( $attributes['url'] ?? '' );

if ( 'link' === $kind && '' !== $url ) {
	printf(
		'<a href="%s" class="%s"%s%s>%s</a>',
		esc_url( elmira_link( $url ) ),
		esc_attr( $class ),
		$label ? ' aria-label="' . esc_attr( $label ) . '"' : '',
		! empty( $attributes['newTab'] ) ? ' target="_blank" rel="noopener"' : '',
		$i // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
	return;
}

printf( '<button type="button" class="%s"%s>%s</button>', esc_attr( $class ), $label ? ' aria-label="' . esc_attr( $label ) . '"' : '', $i ); // phpcs:ignore
