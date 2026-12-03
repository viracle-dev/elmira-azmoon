<?php
/**
 * Title: صفحهٔ اصلی: خدمات و منوی قیمت
 * Slug: elmira/home-services
 * Categories: elmira-home
 * Description: شش کارت خدمت و منوی قیمت دوستونه با عکس طاقی وسط که با ردیف فعال عوض می‌شود.
 */

$services = array(
	array( 'hair_iron-640x450', 'فرم‌دهی مو با اتوی حالت‌دهنده', 'رنگ و حالت مو', 'کوتاهی، رنگ، مش و براشینگ', '' ),
	array( 'nails-640x450', 'ناخن‌های مانیکورشده با لاک نود', 'ناخن', 'مانیکور، پدیکور و طراحی', ' d-1' ),
	array( 'eye_makeup-640x450', 'اجرای میکاپ چشم و لب', 'میکاپ', 'مجلسی و عروس', ' d-2' ),
	array( 'dropper-640x450', 'قطره‌چکان سرم پوست در دست', 'مراقبت پوست', 'متناسب با نوع پوست شما', '' ),
	array( 'facial-640x450', 'اجرای ماسک صورت روی تخت پاکسازی', 'پاکسازی و فیشیال', 'پوستی شفاف و آرام', ' d-1' ),
	array( 'wash-640x450', 'شست‌وشوی مو روی صندلی سالن', 'مراقبت مو', 'ماسک، کراتینه و ترمیم', ' d-2' ),
);

$menu = array(
	array( 'hair', 'drop-half', 'شست‌وشو و براشینگ', 'حالت‌دهی سریع', '۲۵۰٬۰۰۰' ),
	array( 'hair', 'palette', 'رنگ و مش مو', '۱۲۰ دقیقه', '۸۵۰٬۰۰۰' ),
	array( 'skin', 'leaf', 'پاکسازی و فیشیال', '۴۵ دقیقه', '۵۵۰٬۰۰۰' ),
	array( 'nail', 'hand', 'مانیکور و پدیکور', '۶۰ دقیقه', '۴۵۰٬۰۰۰' ),
	array( 'bride', 'sparkle', 'میکاپ مجلسی', '۶۰ دقیقه', '۶۵۰٬۰۰۰' ),
	array( 'bride', 'crown-simple', 'میکاپ عروس', '۹۰ دقیقه', '۱٬۲۰۰٬۰۰۰' ),
);

$menu_row = function ( $i, $m ) {
	$cls = 'mn-row' . ( 0 === $i ? ' is-on' : '' ) . ' x-mn-row--' . $i;
	?>
<!-- wp:elmira/box {"url":"/services/#<?php echo esc_attr( $m[0] ); ?>","className":"<?php echo esc_attr( $cls ); ?>"} -->
<!-- wp:elmira/icon {"icon":"<?php echo esc_attr( $m[1] ); ?>","wrapClass":"mn-ic"} /-->

<!-- wp:paragraph {"className":"mn-name"} -->
<p class="mn-name"><b><?php echo esc_html( $m[2] ); ?></b><small><?php echo esc_html( $m[3] ); ?></small></p>
<!-- /wp:paragraph -->

<!-- wp:elmira/box {"tagName":"span","className":"mn-dots aria-hidden"} /-->

<!-- wp:paragraph {"className":"mn-price"} -->
<p class="mn-price"><b><?php echo esc_html( $m[4] ); ?></b><small>تومان</small></p>
<!-- /wp:paragraph -->
<!-- /wp:elmira/box -->
	<?php
};
?>
<!-- wp:group {"tagName":"section","className":"svc","layout":{"type":"default"}} -->
<section class="wp-block-group svc"><!-- wp:group {"className":"wrap","layout":{"type":"default"}} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"sec-head svc-head x-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sec-head svc-head x-reveal--up"><!-- wp:heading {"className":"font-display sec-title","anchor":"services-title"} -->
<h2 class="wp-block-heading font-display sec-title" id="services-title">مو، پوست، ناخن و میکاپ</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"svc-grid","layout":{"type":"default"}} -->
<div class="wp-block-group svc-grid"><?php foreach ( $services as $s ) : ?>
<!-- wp:elmira/box {"url":"/services/","className":"group svc-card x-reveal--up x-cursor--جزئیات<?php echo esc_attr( $s[4] ); ?>"} -->
<?php echo elmira_image( $s[0], $s[1], 'zoom img-ph svc-img' ); ?>

<!-- wp:heading {"level":3,"className":"font-display svc-name"} -->
<h3 class="wp-block-heading font-display svc-name"><?php echo esc_html( $s[2] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"svc-sub"} -->
<p class="svc-sub"><?php echo esc_html( $s[3] ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:elmira/box -->
<?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mn x-mn","layout":{"type":"default"}} -->
<div class="wp-block-group mn x-mn"><!-- wp:group {"className":"mn-head","layout":{"type":"default"}} -->
<div class="wp-block-group mn-head"><!-- wp:elmira/logo {"link":false,"className":"mn-mark"} /-->

<!-- wp:heading {"level":3,"className":"mn-title"} -->
<h3 class="wp-block-heading mn-title">منوی قیمت سالن</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mn-sub"} -->
<p class="mn-sub">شش خدمت پرطرفدار؛ مدت، کارشناس و قیمت هر ۲۴ خدمت در صفحهٔ خدمات است.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mn-grid","layout":{"type":"default"}} -->
<div class="wp-block-group mn-grid"><!-- wp:group {"className":"mn-col","layout":{"type":"default"}} -->
<div class="wp-block-group mn-col"><?php for ( $i = 0; $i < 3; $i++ ) { $menu_row( $i, $menu[ $i ] ); } ?></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mn-visual aria-hidden","layout":{"type":"default"}} -->
<div class="wp-block-group mn-visual aria-hidden"><!-- wp:elmira/box {"tagName":"span","className":"mn-arch-line"} /-->

<!-- wp:group {"className":"mn-arch","layout":{"type":"default"}} -->
<div class="wp-block-group mn-arch"><?php
$imgs = array( 'wash', 'balayage', 'facial', 'nails', 'eye_makeup', 'face_makeup' );
foreach ( $imgs as $i => $k ) {
	echo elmira_image( $k . '-440x560', '', trim( ( 0 === $i ? 'is-on ' : '' ) . 'x-mn-img--' . $i ) ) . "\n\n";
}
?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mn-col","layout":{"type":"default"}} -->
<div class="wp-block-group mn-col"><?php for ( $i = 3; $i < 6; $i++ ) { $menu_row( $i, $menu[ $i ] ); } ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mn-foot","layout":{"type":"default"}} -->
<div class="wp-block-group mn-foot"><!-- wp:paragraph -->
<p>قیمت‌ها به تومان و از شروع هر خدمت است.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-arrow ic-arrow-left mn-all-btn"} -->
<div class="wp-block-button is-style-arrow ic-arrow-left mn-all-btn"><a class="wp-block-button__link wp-element-button" href="/services/">همهٔ ۲۴ خدمت</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-dark btn-sm x-booking"} -->
<div class="wp-block-button is-style-dark btn-sm x-booking"><a class="wp-block-button__link wp-element-button">رزرو نوبت</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
