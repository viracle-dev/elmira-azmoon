<?php
/**
 * Title: صفحهٔ اصلی: درباره (سه بخش المیرا)
 * Slug: elmira/home-about
 * Categories: elmira-home
 * Description: سه ردیف سالن، فروشگاه و آموزشگاه؛ با رفتن روی هر ردیف عکس قاب طاقی عوض می‌شود.
 */
?>
<!-- wp:group {"tagName":"section","className":"ab x-ab","layout":{"type":"default"}} -->
<section class="wp-block-group ab x-ab"><!-- wp:group {"className":"wrap ab-grid","layout":{"type":"default"}} -->
<div class="wp-block-group wrap ab-grid"><!-- wp:group {"className":"ab-text","layout":{"type":"default"}} -->
<div class="wp-block-group ab-text"><!-- wp:heading {"className":"ab-title","anchor":"about-title"} -->
<h2 class="wp-block-heading ab-title" id="about-title">سالنی که محصولاتش را<br>خودش انتخاب می‌کند و<br><em>حرفه‌اش را آموزش می‌دهد</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ab-lead"} -->
<p class="ab-lead">المیرا آزمون سه بخش دارد که زیر یک سقف کار می‌کنند: کارشناس‌های سالن همان محصولاتی را استفاده می‌کنند که در فروشگاه می‌فروشیم، و دوره‌های آموزشگاه کنار کار روزانهٔ سالن برگزار می‌شوند.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"ab-rows","layout":{"type":"default"}} -->
<div class="wp-block-group ab-rows"><?php
$rows = array(
	array( '/services/', 'scissors', 'سالن', '۲۴ خدمت مو، پوست، ناخن و میکاپ' ),
	array( '/shop/', 'drop', 'فروشگاه', 'مراقبت پوست، مو و ناخن؛ همان محصولات سالن' ),
	array( '/academy/', 'graduation-cap', 'آموزشگاه', '۶ دورهٔ حضوری، از میکاپ تا مدیریت سالن' ),
);
foreach ( $rows as $i => $r ) :
	$cls = 'ab-row' . ( 0 === $i ? ' is-on' : '' ) . ' x-ab-row--' . $i;
	?>
<!-- wp:elmira/box {"url":"<?php echo esc_attr( $r[0] ); ?>","className":"<?php echo esc_attr( $cls ); ?>"} -->
<!-- wp:elmira/icon {"icon":"<?php echo esc_attr( $r[1] ); ?>","wrapClass":"ab-row-ic"} /-->

<!-- wp:paragraph {"className":"ab-row-text"} -->
<p class="ab-row-text"><b><?php echo esc_html( $r[2] ); ?></b><small><?php echo esc_html( $r[3] ); ?></small></p>
<!-- /wp:paragraph -->

<!-- wp:elmira/icon {"icon":"arrow-up-left","className":"ab-row-go"} /-->
<!-- /wp:elmira/box -->
<?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"ab-actions"} -->
<div class="wp-block-buttons ab-actions"><!-- wp:button {"className":"is-style-dark ic-arrow-left"} -->
<div class="wp-block-button is-style-dark ic-arrow-left"><a class="wp-block-button__link wp-element-button" href="/about/">دربارهٔ المیرا</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-arrow ic-arrow-left"} -->
<div class="wp-block-button is-style-arrow ic-arrow-left"><a class="wp-block-button__link wp-element-button" href="/gallery/">نمونه‌کارهای سالن</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ab-visual aria-hidden","layout":{"type":"default"}} -->
<div class="wp-block-group ab-visual aria-hidden"><!-- wp:elmira/box {"tagName":"span","className":"ab-arch-line"} /-->

<!-- wp:group {"className":"ab-arch","layout":{"type":"default"}} -->
<div class="wp-block-group ab-arch"><?php echo elmira_image( 'interior_round-800x1000', '', 'is-on x-ab-img--0' ); ?>

<?php echo elmira_image( 'palette-800x1000', '', 'x-ab-img--1' ); ?>

<?php echo elmira_image( 'brushes-800x1000', '', 'x-ab-img--2' ); ?></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ab-detail","layout":{"type":"default"}} -->
<div class="wp-block-group ab-detail"><?php echo elmira_image( 'eye_makeup-300x300' ); ?></div>
<!-- /wp:group -->

<!-- wp:elmira/logo {"link":false,"className":"ab-mark"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
