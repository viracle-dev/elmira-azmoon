<?php
/**
 * فرم خبرنامهٔ پانویس.
 *
 * @var array $attributes
 */
$id = wp_unique_id( 'ft-email-' );
?>
<form class="ft-news <?php echo esc_attr( $attributes['className'] ?? '' ); ?>" onsubmit="event.preventDefault(); this.classList.add('is-done');">
	<label for="<?php echo esc_attr( $id ); ?>" class="ft-news-label"><?php echo esc_html( $attributes['label'] ?? '' ); ?></label>
	<div class="ft-news-row">
		<input id="<?php echo esc_attr( $id ); ?>" type="email" required placeholder="<?php echo esc_attr( $attributes['placeholder'] ?? '' ); ?>" dir="ltr" autocomplete="email">
		<button type="submit" aria-label="عضویت در خبرنامه"><i class="ph-light ph-paper-plane-tilt" aria-hidden="true"></i></button>
	</div>
	<small class="ft-news-ok"><?php echo esc_html( $attributes['okText'] ?? '' ); ?></small>
</form>
