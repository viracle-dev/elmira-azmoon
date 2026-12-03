<?php
/**
 * کشوی سبد خرید با اقلام واقعی سبد ووکامرس.
 *
 * @var array $attributes
 */
$title = $attributes['title'] ?? 'سبد خرید';
$items = array();
$total = '';

if ( function_exists( 'WC' ) && WC()->cart ) {
	foreach ( WC()->cart->get_cart() as $key => $item ) {
		$product = $item['data'];
		if ( ! $product ) {
			continue;
		}
		$items[] = array(
			'key'   => $key,
			'name'  => $product->get_name(),
			'qty'   => (int) $item['quantity'],
			'price' => (float) wc_get_price_to_display( $product ),
			'img'   => wp_get_attachment_image_url( $product->get_image_id(), array( 160, 160 ) ),
		);
	}
	$total = elmira_fa( number_format( (float) WC()->cart->get_cart_contents_total() + (float) WC()->cart->get_cart_contents_tax() ) ) . ' تومان';
}
$cart_url     = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
$checkout_url = function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' );
?>
<aside class="drawer from-end <?php echo esc_attr( $attributes['className'] ?? '' ); ?>" id="cart-drawer" aria-hidden="true" aria-label="<?php echo esc_attr( $title ); ?>">
	<div class="drawer-head">
		<h2 class="font-display drawer-title"><?php echo esc_html( $title ); ?></h2>
		<button type="button" class="hdr-icon inline-grid" data-close aria-label="بستن <?php echo esc_attr( $title ); ?>"><i class="ph-light ph-x" aria-hidden="true"></i></button>
	</div>
	<div class="drawer-body">
		<?php foreach ( $items as $it ) : ?>
		<div class="mini-item" data-line data-key="<?php echo esc_attr( $it['key'] ); ?>">
			<?php if ( $it['img'] ) : ?><img src="<?php echo esc_url( $it['img'] ); ?>" alt="" class="mini-img" loading="lazy" width="160" height="160"><?php endif; ?>
			<div class="mini-text"><p class="mini-name"><?php echo esc_html( $it['name'] ); ?></p><p class="mini-meta"><?php echo esc_html( elmira_fa( $it['qty'] ) . ' × ' . elmira_fa( number_format( $it['price'] ) ) . ' ت' ); ?></p></div>
			<button type="button" class="hdr-icon inline-grid mini-remove" data-remove aria-label="<?php echo esc_attr( 'حذف ' . $it['name'] . ' از سبد' ); ?>"><i class="ph-light ph-trash" aria-hidden="true"></i></button>
		</div>
		<?php endforeach; ?>
		<p class="mini-empty"<?php echo $items ? ' hidden' : ''; ?>><?php echo esc_html( $attributes['emptyText'] ?? '' ); ?></p>
	</div>
	<div class="drawer-foot">
		<div class="mini-sum"><span>جمع کالاها</span><strong class="num" data-mini-total><?php echo esc_html( $total ); ?></strong></div>
		<a href="<?php echo esc_url( $cart_url ); ?>" class="btn btn-outline w-full">مشاهدهٔ سبد</a>
		<a href="<?php echo esc_url( $checkout_url ); ?>" class="btn btn-blush w-full">تسویه حساب <i class="ph-light ph-arrow-left" aria-hidden="true"></i></a>
	</div>
</aside>
