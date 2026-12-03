<?php
/**
 * Title: صفحهٔ اصلی: تازه‌ترین مقاله‌ها
 * Slug: elmira/home-blog
 * Categories: elmira-home
 * Description: سه نوشتهٔ تازهٔ مجله (حلقهٔ پرس‌وجو) با دسته و زمان مطالعه.
 */
?>
<!-- wp:group {"tagName":"section","className":"blog-sec","layout":{"type":"default"}} -->
<section class="wp-block-group blog-sec"><!-- wp:group {"className":"wrap","layout":{"type":"default"}} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"blog-head x-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group blog-head x-reveal--up"><!-- wp:heading {"className":"font-display sec-title","anchor":"blog-title"} -->
<h2 class="wp-block-heading font-display sec-title" id="blog-title">تازه‌ترین مقاله‌ها</h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-link ic-arrow-left"} -->
<div class="wp-block-button is-style-link ic-arrow-left"><a class="wp-block-button__link wp-element-button" href="/blog/">همهٔ مقالات</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":11,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"blog-query"} -->
<div class="wp-block-query blog-query"><!-- wp:post-template {"className":"blog-grid","layout":{"type":"default"}} -->
<!-- wp:group {"className":"post-card group x-reveal--up x-cursor--بخوانید","layout":{"type":"default"}} -->
<div class="wp-block-group post-card group x-reveal--up x-cursor--بخوانید"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"zoom img-ph post-img"} /-->

<!-- wp:group {"className":"post-body","layout":{"type":"default"}} -->
<div class="wp-block-group post-body"><!-- wp:group {"className":"post-meta","layout":{"type":"default"}} -->
<div class="wp-block-group post-meta"><!-- wp:post-terms {"term":"category","className":"tag tag-soft post-cat"} /-->

<!-- wp:group {"className":"post-time","layout":{"type":"default"}} -->
<div class="wp-block-group post-time"><!-- wp:elmira/icon {"icon":"clock"} /-->

<!-- wp:post-time-to-read {"displayAsRange":false} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true,"className":"font-display post-card-title"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
