<?php
/**
 * Title: پانویس: عکس‌های اینستاگرام
 * Slug: elmira/footer-insta
 * Categories: elmira-parts
 * Inserter: no
 * Description: شش عکس کوچک که به گالری لینک می‌شوند.
 */

$insta = array( 'face_makeup', 'nailart', 'balayage', 'interior_round', 'cream_swipe', 'curly_pink' );
?>
<!-- wp:group {"className":"ft-insta-grid","layout":{"type":"default"}} -->
<div class="wp-block-group ft-insta-grid"><?php foreach ( $insta as $k ) : ?>
<?php echo elmira_image( $k . '-200x200', '', '', '/gallery/' ); ?>

<?php endforeach; ?></div>
<!-- /wp:group -->
