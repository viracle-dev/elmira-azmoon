<?php
/**
 * Title: صفحهٔ اصلی: سردر (کارت‌های در هم قفل‌شده)
 * Slug: elmira/home-hero
 * Categories: elmira-home
 * Description: کارت اصلی با تیتر و دو اقدام، کارت عکس پیشنهاد فصل، و کارت خدمات با چهار دسته.
 */
?>
<!-- wp:group {"tagName":"section","className":"bh x-hero","layout":{"type":"default"}} -->
<section class="wp-block-group bh x-hero"><!-- wp:group {"className":"bh-pattern aria-hidden","layout":{"type":"default"}} -->
<div class="wp-block-group bh-pattern aria-hidden"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wrap bh-grid","layout":{"type":"default"}} -->
<div class="wp-block-group wrap bh-grid"><!-- wp:group {"className":"bh-main x-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group bh-main x-reveal--up"><!-- wp:elmira/logo {"link":false,"className":"bh-watermark"} /-->

<!-- wp:elmira/box {"url":"/about/","className":"bh-team"} -->
<!-- wp:elmira/box {"tagName":"span","className":"bh-team-faces"} -->
<?php echo elmira_image( 'p_bun-96x96' ); ?>

<?php echo elmira_image( 'p_laugh-96x96' ); ?>

<?php echo elmira_image( 'p_red-96x96' ); ?>

<?php echo elmira_image( 'p_stripe-96x96' ); ?>
<!-- /wp:elmira/box -->

<!-- wp:paragraph {"className":"bh-team-text"} -->
<p class="bh-team-text"><b>۴ کارشناس، هر کدام در یک تخصص</b><small>نوبت را با کارشناس دلخواهتان بگیرید</small></p>
<!-- /wp:paragraph -->
<!-- /wp:elmira/box -->

<!-- wp:heading {"level":1,"className":"bh-title x-split"} -->
<h1 class="wp-block-heading bh-title x-split">سالن زیبایی، فروشگاه<br>و آموزشگاه <em>المیرا</em></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bh-lead"} -->
<p class="bh-lead">مو، پوست، ناخن و میکاپ عروس؛ محصولاتی که خود سالن استفاده می‌کند؛ و دوره‌های حضوری آرایشگری.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"bh-actions","layout":{"type":"default"}} -->
<div class="wp-block-group bh-actions"><!-- wp:elmira/box {"booking":true,"className":"bh-book x-magnetic"} -->
<!-- wp:paragraph {"className":"bh-book-text"} -->
<p class="bh-book-text"><b>رزرو نوبت آنلاین</b><small>خدمت، کارشناس و ساعت را خودتان انتخاب کنید</small></p>
<!-- /wp:paragraph -->

<!-- wp:elmira/icon {"icon":"calendar-check","wrapClass":"bh-book-ic"} /-->
<!-- /wp:elmira/box -->

<!-- wp:elmira/box {"url":"/contact/","className":"bh-ask"} -->
<!-- wp:elmira/icon {"icon":"chat-circle-text","wrapClass":"bh-ask-ic"} /-->

<!-- wp:paragraph -->
<p><b>مشاورهٔ پیش از خدمت</b><small>پیش از رنگ، میکاپ یا پاکسازی بپرسید</small></p>
<!-- /wp:paragraph -->
<!-- /wp:elmira/box --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bh-hours","layout":{"type":"default"}} -->
<div class="wp-block-group bh-hours"><!-- wp:elmira/icon {"icon":"clock","wrapClass":"bh-hours-ic"} /-->

<!-- wp:paragraph -->
<p><b>شنبه تا چهارشنبه</b><small>۹ صبح تا ۸ شب</small></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:elmira/box {"tagName":"span","className":"bh-cut aria-hidden"} /--></div>
<!-- /wp:group -->

<!-- wp:elmira/box {"url":"/services/","label":"میکاپ عروس؛ جزئیات خدمت","className":"bh-photo group x-reveal--up d-2"} -->
<?php echo elmira_image( 'redhair-900x1100', 'پرترهٔ بانویی با موی مسی و رژ قرمز' ); ?>

<!-- wp:paragraph {"className":"bh-photo-tag"} -->
<p class="bh-photo-tag">پیشنهاد این فصل</p>
<!-- /wp:paragraph -->

<!-- wp:elmira/box {"tagName":"span","className":"bh-pick"} -->
<!-- wp:paragraph -->
<p><b>میکاپ عروس</b><small>۹۰ دقیقه · کارشناس: المیرا</small></p>
<!-- /wp:paragraph -->

<!-- wp:elmira/box {"tagName":"span","className":"bh-pick-row"} -->
<!-- wp:paragraph -->
<p>از ۱٬۲۰۰٬۰۰۰ تومان</p>
<!-- /wp:paragraph -->

<!-- wp:elmira/icon {"icon":"arrow-up-left"} /-->
<!-- /wp:elmira/box -->
<!-- /wp:elmira/box -->
<!-- /wp:elmira/box -->

<!-- wp:group {"className":"bh-services","layout":{"type":"default"}} -->
<div class="wp-block-group bh-services"><!-- wp:group {"className":"bh-services-head","layout":{"type":"default"}} -->
<div class="wp-block-group bh-services-head"><!-- wp:paragraph {"className":"bh-services-title"} -->
<p class="bh-services-title">خدمات سالن<br><em>با مدت و قیمت</em></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bh-services-note"} -->
<p class="bh-services-note">۲۴ خدمت فعال؛ هر دسته را باز کنید تا مدت، کارشناس و قیمت هر خدمت را ببینید.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-blush ic-arrow-up-left x-booking x-magnetic"} -->
<div class="wp-block-button is-style-blush ic-arrow-up-left x-booking x-magnetic"><a class="wp-block-button__link wp-element-button">رزرو نوبت</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:elmira/box {"tagName":"nav","label":"دسته‌های خدمات","className":"bh-tiles"} -->
<?php
$tiles = array(
	array( 'hair', 'scissors', 'مو و رنگ', 'رنگ و مش، کوتاهی، کراتینه', 'از ۳۵۰٬۰۰۰ تومان' ),
	array( 'skin', 'drop', 'پوست و فیشیال', 'پاکسازی و فیشیال', 'از ۵۵۰٬۰۰۰ تومان' ),
	array( 'nail', 'hand', 'ناخن و مژه', 'مانیکور، لیفت و لمینت مژه', 'از ۴۵۰٬۰۰۰ تومان' ),
	array( 'bride', 'sparkle', 'آرایش عروس', 'با مشاورهٔ پیش از مراسم', 'از ۱٬۲۰۰٬۰۰۰ تومان' ),
);
foreach ( $tiles as $t ) :
	?>
<!-- wp:elmira/box {"url":"/services/#<?php echo esc_attr( $t[0] ); ?>","className":"bh-tile"} -->
<!-- wp:elmira/icon {"icon":"<?php echo esc_attr( $t[1] ); ?>","wrapClass":"bh-tile-ic"} /-->

<!-- wp:paragraph {"className":"bh-tile-text"} -->
<p class="bh-tile-text"><b><?php echo esc_html( $t[2] ); ?></b><small><?php echo esc_html( $t[3] ); ?></small></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bh-tile-price"} -->
<p class="bh-tile-price"><?php echo esc_html( $t[4] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:elmira/icon {"icon":"arrow-up-left","className":"bh-tile-go"} /-->
<!-- /wp:elmira/box -->

<?php endforeach; ?>
<!-- /wp:elmira/box --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
