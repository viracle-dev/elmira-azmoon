<?php
/**
 * Title: صفحهٔ اصلی: دو کارت ویژه
 * Slug: elmira/home-features
 * Categories: elmira-home
 * Description: دو کارت بزرگ تصویری (پکیج عروس و آموزشگاه) با حرکت سه‌بعدی.
 */

$cards = array(
	array( '/services/', 'face_makeup-900x560', 'میکاپ صورت با تمرکز روی پوست و لب', 'پکیج ویژه', 'میکاپ عروس', 'مشاوره، تست و اجرای روز مراسم', '' ),
	array( '/academy/', 'tools-900x560', 'دست‌هایی که قیچی، برس و ابزار آرایش را بالا گرفته‌اند', 'آموزشگاه', 'دوره‌های آرایشگری', 'از پایه تا پیشرفته، حضوری', ' d-1' ),
);
?>
<!-- wp:group {"tagName":"section","className":"feat","layout":{"type":"default"}} -->
<section class="wp-block-group feat"><!-- wp:group {"className":"wrap feat-grid","layout":{"type":"default"}} -->
<div class="wp-block-group wrap feat-grid"><?php foreach ( $cards as $c ) : ?>
<!-- wp:elmira/box {"url":"<?php echo esc_attr( $c[0] ); ?>","className":"group feat-card shade zoom x-tilt--5 x-reveal--up x-cursor--مشاهده<?php echo esc_attr( $c[6] ); ?>"} -->
<?php echo elmira_image( $c[1], $c[2], 'feat-img' ); ?>

<!-- wp:paragraph {"className":"tag tag-white feat-tag"} -->
<p class="tag tag-white feat-tag"><?php echo esc_html( $c[3] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"feat-txt"} -->
<p class="feat-txt"><strong><?php echo esc_html( $c[4] ); ?></strong><small><?php echo esc_html( $c[5] ); ?></small></p>
<!-- /wp:paragraph -->

<!-- wp:elmira/icon {"icon":"arrow-left","wrapClass":"feat-go"} /-->
<!-- /wp:elmira/box -->
<?php endforeach; ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
