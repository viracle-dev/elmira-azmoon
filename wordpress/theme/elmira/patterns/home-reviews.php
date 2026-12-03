<?php
/**
 * Title: صفحهٔ اصلی: نظرات مشتری‌ها (اسلایدر)
 * Slug: elmira/home-reviews
 * Categories: elmira-home
 * Description: کارت‌های نظر با نام عمودی و ستاره؛ با کشیدن یا دکمه‌ها جابه‌جا می‌شوند.
 */

$reviews = array(
	array( 'مشتری نمونه', 'برای میکاپ عروسی آمده بودم؛ از مشاوره تا خود روز همه‌چیز سر وقت و آرام بود.' ),
	array( 'مشتری نمونه', 'نوبت را ساعت یازده شب آنلاین گرفتم و صبح پیامک تأیید آمد. دیگر لازم نیست تماس بگیرم.' ),
	array( 'هنرجوی نمونه', 'دورهٔ پایه را این‌جا گذراندم. بیشترین چیزی که یاد گرفتم از دیدن کار روزانهٔ سالن بود.' ),
	array( 'مشتری نمونه', 'سرمی که بعد از فیشیال پیشنهاد دادند را از فروشگاه سایت خریدم و زود به دستم رسید.' ),
	array( 'مشتری نمونه', 'رنگ مو دقیقاً همانی شد که در مشاوره انتخاب کرده بودیم. ممنون از صبر و دقت تیم.' ),
);
?>
<!-- wp:group {"tagName":"section","className":"has-pattern rv-sec x-carousel","layout":{"type":"default"}} -->
<section class="wp-block-group has-pattern rv-sec x-carousel"><!-- wp:group {"className":"pattern-makeup is-dark aria-hidden","layout":{"type":"default"}} -->
<div class="wp-block-group pattern-makeup is-dark aria-hidden"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wrap rv-grid","layout":{"type":"default"}} -->
<div class="wp-block-group wrap rv-grid"><!-- wp:group {"className":"rv-head x-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rv-head x-reveal--up"><!-- wp:heading {"className":"font-display rv-title","anchor":"rev-title"} -->
<h2 class="wp-block-heading font-display rv-title" id="rev-title">مشتری‌های<br>خوشحال ما</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"rv-nav","layout":{"type":"default"}} -->
<div class="wp-block-group rv-nav"><!-- wp:elmira/button {"kind":"button","icon":"arrow-right","label":"نظر قبلی","className":"round-btn rv-btn x-prev"} /-->

<!-- wp:elmira/button {"kind":"button","icon":"arrow-left","label":"نظر بعدی","className":"round-btn rv-btn x-next"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"rv-track x-track focusable","layout":{"type":"default"}} -->
<div class="wp-block-group rv-track x-track focusable"><?php foreach ( $reviews as $r ) : ?>
<!-- wp:elmira/box {"tagName":"figure","className":"rv-card"} -->
<!-- wp:elmira/box {"tagName":"figcaption","className":"rv-name"} -->
<!-- wp:paragraph -->
<p><?php echo esc_html( $r[0] ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:elmira/box -->

<!-- wp:group {"className":"rv-body","layout":{"type":"default"}} -->
<div class="wp-block-group rv-body"><!-- wp:elmira/box {"tagName":"blockquote","className":"rv-quote"} -->
<!-- wp:paragraph -->
<p><?php echo esc_html( $r[1] ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:elmira/box -->

<!-- wp:paragraph {"className":"stars"} -->
<p class="stars">★★★★★</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:elmira/box -->
<?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
