<?php
/**
 * Title: صفحهٔ اصلی: کیفیت و فضای سالن
 * Slug: elmira/home-quality
 * Categories: elmira-home
 * Description: بنر گرادیان با تیتر، آکاردئون سه‌تایی و عکس سالن در سه کپسول.
 */

$acc = array(
	array( 'بهداشت ابزار و فضا', 'ابزار هر مشتری جدا آماده می‌شود و فضای کار پیش از هر نوبت مرتب و ضدعفونی می‌شود.', true ),
	array( 'مشاوره پیش از هر خدمت', 'پیش از رنگ، میکاپ یا پاکسازی، نوع مو و پوست بررسی می‌شود تا نتیجه با انتظار شما یکی باشد.', false ),
	array( 'مراقبت پس از خدمت', 'بعد از هر خدمت می‌گوییم در روزهای بعد چه کنید و کدام محصول به ماندگاری نتیجه کمک می‌کند.', false ),
);
?>
<!-- wp:group {"tagName":"section","className":"grad spotlight q-sec","layout":{"type":"default"}} -->
<section class="wp-block-group grad spotlight q-sec"><!-- wp:group {"className":"aurora aria-hidden","layout":{"type":"default"}} -->
<div class="wp-block-group aurora aria-hidden"><!-- wp:elmira/box {"tagName":"span"} /-->

<!-- wp:elmira/box {"tagName":"span"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"pattern-makeup aria-hidden","layout":{"type":"default"}} -->
<div class="wp-block-group pattern-makeup aria-hidden"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"q-grid","layout":{"type":"default"}} -->
<div class="wp-block-group q-grid"><!-- wp:group {"className":"q-text","layout":{"type":"default"}} -->
<div class="wp-block-group q-text"><!-- wp:heading {"className":"font-display q-title x-split","anchor":"q-title"} -->
<h2 class="wp-block-heading font-display q-title x-split" id="q-title">دقت در جزئیات،<br>آرامش در تجربه.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"q-lead x-reveal--up d-2"} -->
<p class="q-lead x-reveal--up d-2">فضایی آرام و روشن، ایستگاه‌های کاری جدا و تیمی که هر خدمت را با حوصله و وسواس انجام می‌دهد.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"q-acc acc-group x-reveal--up d-3","layout":{"type":"default"}} -->
<div class="wp-block-group q-acc acc-group x-reveal--up d-3"><?php foreach ( $acc as $a ) : ?>
<!-- wp:details {"className":"is-style-acc"<?php echo $a[2] ? ',"showContent":true' : ''; ?>} -->
<details class="wp-block-details is-style-acc"<?php echo $a[2] ? ' open' : ''; ?>><summary><?php echo esc_html( $a[0] ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( $a[1] ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:group {"className":"q-actions x-reveal--up d-4","layout":{"type":"default"}} -->
<div class="wp-block-group q-actions x-reveal--up d-4"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-blush ic-arrow-up-left x-booking x-magnetic"} -->
<div class="wp-block-button is-style-blush ic-arrow-up-left x-booking x-magnetic"><a class="wp-block-button__link wp-element-button">رزرو نوبت</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:elmira/box {"url":"/gallery/","className":"hero-link"} -->
<!-- wp:elmira/icon {"icon":"images","wrapClass":"hero-link-icon"} /-->

<!-- wp:paragraph {"className":"hero-link-text"} -->
<p class="hero-link-text">گالری سالن</p>
<!-- /wp:paragraph -->
<!-- /wp:elmira/box --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"salon-pills-wrap x-reveal--up x-pills","layout":{"type":"default"}} -->
<div class="wp-block-group salon-pills-wrap x-reveal--up x-pills"><!-- wp:group {"className":"salon-pills-box","layout":{"type":"default"}} -->
<div class="wp-block-group salon-pills-box"><!-- wp:paragraph {"className":"salon-word aria-hidden"} -->
<p class="salon-word aria-hidden">Studio</p>
<!-- /wp:paragraph -->

<?php $pill = elmira_media( 'interior_round-1240x1400' ); ?>
<!-- wp:elmira/salon-pills {"imageId":<?php echo (int) $pill['id']; ?>,"imageUrl":"<?php echo esc_url( $pill['url'] ); ?>","label":"فضای داخلی سالن المیرا آزمون"} /-->

<!-- wp:group {"className":"hero-chip salon-chip salon-chip-a","layout":{"type":"default"}} -->
<div class="wp-block-group hero-chip salon-chip salon-chip-a"><!-- wp:elmira/icon {"icon":"shield-check","wrapClass":"salon-chip-icon"} /-->

<!-- wp:paragraph {"className":"chip-txt"} -->
<p class="chip-txt"><b>ابزار استریل</b><small>برای هر مشتری جدا</small></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hero-chip salon-chip salon-chip-b","layout":{"type":"default"}} -->
<div class="wp-block-group hero-chip salon-chip salon-chip-b"><!-- wp:elmira/icon {"icon":"clock","wrapClass":"salon-chip-icon"} /-->

<!-- wp:paragraph {"className":"chip-txt"} -->
<p class="chip-txt"><b>شنبه تا چهارشنبه</b><small>۹ صبح تا ۸ شب</small></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
