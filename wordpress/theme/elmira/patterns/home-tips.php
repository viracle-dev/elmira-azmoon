<?php
/**
 * Title: صفحهٔ اصلی: نکته‌های زیبایی (چرخشی)
 * Slug: elmira/home-tips
 * Categories: elmira-home
 * Description: نوار نکته‌ها؛ هر پاراگراف داخل «فهرست نکته‌ها» یک نکته است و خودکار می‌چرخد.
 */

$tips = array(
	array( 'ضدآفتاب:', 'حتی در روزهای ابری هر دو تا سه ساعت یک‌بار تمدید کنید.' ),
	array( 'رنگ مو:', 'تا ۴۸ ساعت بعد از رنگ، مو را نشویید تا رنگ بهتر تثبیت شود.' ),
	array( 'برس آرایش:', 'هفته‌ای یک‌بار با شامپوی ملایم بشویید و خوابیده خشک کنید.' ),
	array( 'بعد از فیشیال:', 'تا یک روز از لایه‌بردار و آرایش سنگین دوری کنید.' ),
	array( 'ناخن:', 'روغن کوتیکول را شب‌ها بزنید تا مانیکور دیرتر از بین برود.' ),
);
?>
<!-- wp:group {"tagName":"section","className":"tips x-rotator","layout":{"type":"default"}} -->
<section class="wp-block-group tips x-rotator"><!-- wp:group {"className":"wrap tips-row","layout":{"type":"default"}} -->
<div class="wp-block-group wrap tips-row"><!-- wp:heading {"className":"font-display tips-title"} -->
<h2 class="wp-block-heading font-display tips-title">نکته‌های زیبایی</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"tips-ctrl","layout":{"type":"default"}} -->
<div class="wp-block-group tips-ctrl"><!-- wp:elmira/button {"kind":"button","icon":"arrow-right","label":"نکتهٔ قبلی","className":"round-btn tips-btn x-rot-prev"} /-->

<!-- wp:paragraph {"className":"tips-out x-rot-out aria-live"} -->
<p class="tips-out x-rot-out aria-live"><strong><?php echo esc_html( $tips[0][0] ); ?></strong> <?php echo esc_html( $tips[0][1] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:elmira/button {"kind":"button","icon":"arrow-left","label":"نکتهٔ بعدی","className":"round-btn tips-btn x-rot-next"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"rot-src","metadata":{"name":"فهرست نکته‌ها"},"layout":{"type":"default"}} -->
<div class="wp-block-group rot-src"><?php foreach ( $tips as $t ) : ?>
<!-- wp:paragraph -->
<p><strong><?php echo esc_html( $t[0] ); ?></strong> <?php echo esc_html( $t[1] ); ?></p>
<!-- /wp:paragraph -->
<?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
