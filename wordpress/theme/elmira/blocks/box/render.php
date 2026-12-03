<?php
/**
 * جعبه: ظرف ساده یا لینکی که کل محتوایش را قابل کلیک می‌کند.
 *
 * @var array  $attributes
 * @var string $content
 */
$allowed = array( 'div', 'span', 'article', 'figure', 'figcaption', 'nav', 'section', 'aside', 'blockquote', 'p' );
$tag     = in_array( $attributes['tagName'] ?? 'div', $allowed, true ) ? $attributes['tagName'] : 'div';
$url     = trim( $attributes['url'] ?? '' );
$booking = ! empty( $attributes['booking'] );
$extra   = array();

if ( $booking || '' !== $url ) {
	$tag           = 'a';
	$extra['href'] = esc_url( $booking ? elmira_booking_url() : elmira_link( $url ) );
	if ( $booking || ! empty( $attributes['newTab'] ) ) {
		$extra['target'] = '_blank';
		$extra['rel']    = 'noopener';
	}
	if ( $booking ) {
		$extra['data-booking'] = '';
	}
}
if ( ! empty( $attributes['label'] ) ) {
	$extra['aria-label'] = $attributes['label'];
}

printf( '<%1$s %2$s>%3$s</%1$s>', $tag, get_block_wrapper_attributes( $extra ), $content );
