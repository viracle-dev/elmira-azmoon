<?php
/**
 * سه کپسول پله‌ای که یک عکس را برش می‌دهند (SVG clipPath).
 *
 * @var array $attributes
 */
$url = '';
if ( ! empty( $attributes['imageId'] ) ) {
	$url = wp_get_attachment_image_url( (int) $attributes['imageId'], 'full' );
}
if ( ! $url ) {
	$url = $attributes['imageUrl'] ?? '';
}
$id    = wp_unique_id( 'salon-pills-' );
$class = trim( 'salon-pills ' . ( $attributes['className'] ?? '' ) );
?>
<svg class="<?php echo esc_attr( $class ); ?>" viewBox="0 0 620 700" role="img" aria-label="<?php echo esc_attr( $attributes['label'] ?? '' ); ?>">
	<defs><clipPath id="<?php echo esc_attr( $id ); ?>"><rect class="pill" style="--p:0" x="28" y="210" width="166" height="430" rx="83"/><rect class="pill" style="--p:1" x="227" y="140" width="166" height="460" rx="83"/><rect class="pill" style="--p:2" x="426" y="70" width="166" height="490" rx="83"/></clipPath></defs>
	<g class="salon-pills-line" aria-hidden="true"><rect x="19" y="201" width="184" height="448" rx="92"/><rect x="218" y="131" width="184" height="478" rx="92"/><rect x="417" y="61" width="184" height="508" rx="92"/></g>
	<?php if ( $url ) : ?>
	<image href="<?php echo esc_url( $url ); ?>" x="0" y="0" width="620" height="700" preserveAspectRatio="xMidYMid slice" clip-path="url(#<?php echo esc_attr( $id ); ?>)"/>
	<?php endif; ?>
</svg>
