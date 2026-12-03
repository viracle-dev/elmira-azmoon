<?php
/**
 * Title: صفحهٔ اصلی: تیم سالن (اسلایدر)
 * Slug: elmira/home-team
 * Categories: elmira-home
 * Description: متن و آمار در یک طرف، اسلایدر کارت کارشناس‌ها با پخش خودکار در طرف دیگر.
 */

$team = array(
	array( 'p_bun-500x620', 'المیرا آزمون', 'مؤسس · میکاپ و پوست' ),
	array( 'p_laugh-500x620', 'سارا محمدی', 'مو و رنگ' ),
	array( 'p_red-500x620', 'نگین رضایی', 'ناخن و مژه' ),
	array( 'p_stripe-500x620', '[نام کارشناس]', 'مراقبت پوست' ),
);
?>
<!-- wp:group {"tagName":"section","className":"has-pattern team-sec x-carousel x-autoplay--3800","layout":{"type":"default"}} -->
<section class="wp-block-group has-pattern team-sec x-carousel x-autoplay--3800"><!-- wp:group {"className":"wrap team-grid","layout":{"type":"default"}} -->
<div class="wp-block-group wrap team-grid"><!-- wp:group {"className":"team-text x-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group team-text x-reveal--up"><!-- wp:heading {"className":"font-display team-title","anchor":"team-title"} -->
<h2 class="wp-block-heading font-display team-title" id="team-title">دست‌هایی که<br>زیبایی می‌سازند</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"team-lead"} -->
<p class="team-lead">هر کدام از کارشناس‌های ما در یک تخصص کار می‌کنند و سال‌ها تجربه دارند؛ نوبتتان را مستقیم با کارشناس دلخواهتان بگیرید.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"team-stats","layout":{"type":"default"}} -->
<div class="wp-block-group team-stats"><!-- wp:paragraph {"className":"stars team-stars"} -->
<p class="stars team-stars">★★★★★</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"count team-count x-count--3000 x-prefix--+"} -->
<p class="count team-count x-count--3000 x-prefix--+">+۳٬۰۰۰</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>مشتری تا امروز</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"team-note"} -->
<p class="team-note">(نمونه)</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"team-nav","layout":{"type":"default"}} -->
<div class="wp-block-group team-nav"><!-- wp:elmira/button {"kind":"button","icon":"arrow-right","label":"کارشناس قبلی","className":"round-btn x-prev"} /-->

<!-- wp:elmira/button {"kind":"button","icon":"arrow-left","label":"کارشناس بعدی","className":"round-btn x-next"} /-->

<!-- wp:elmira/box {"tagName":"span","className":"team-progress aria-hidden"} -->
<!-- wp:elmira/box {"tagName":"span","className":"x-progress"} /-->
<!-- /wp:elmira/box --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-link ic-arrow-left team-all"} -->
<div class="wp-block-button is-style-link ic-arrow-left team-all"><a class="wp-block-button__link wp-element-button" href="/about/#team">آشنایی با همهٔ تیم</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"team-rail x-reveal--up d-2","layout":{"type":"default"}} -->
<div class="wp-block-group team-rail x-reveal--up d-2"><!-- wp:group {"className":"team-track x-track focusable","layout":{"type":"default"}} -->
<div class="wp-block-group team-track x-track focusable"><?php foreach ( $team as $m ) : ?>
<!-- wp:elmira/box {"tagName":"figure","className":"team-card group"} -->
<!-- wp:group {"className":"team-photo zoom img-ph","layout":{"type":"default"}} -->
<div class="wp-block-group team-photo zoom img-ph"><?php echo elmira_image( $m[0], 'عکس نمونهٔ ' . $m[1], 'fill' ); ?>

<!-- wp:group {"className":"team-social","layout":{"type":"default"}} -->
<div class="wp-block-group team-social"><!-- wp:elmira/button {"icon":"instagram-logo","label":"اینستاگرام <?php echo esc_attr( $m[1] ); ?>","url":"#","className":"round-btn soc-btn"} /-->

<!-- wp:elmira/button {"icon":"images","label":"نمونه‌کارهای <?php echo esc_attr( $m[1] ); ?>","url":"/gallery/","className":"round-btn soc-btn"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:elmira/box {"tagName":"figcaption"} -->
<!-- wp:paragraph -->
<p><strong><?php echo esc_html( $m[1] ); ?></strong><small><?php echo esc_html( $m[2] ); ?></small></p>
<!-- /wp:paragraph -->
<!-- /wp:elmira/box -->
<!-- /wp:elmira/box -->
<?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
