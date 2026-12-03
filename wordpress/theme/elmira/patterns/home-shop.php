<?php
/**
 * Title: صفحهٔ اصلی: پرفروش‌های فروشگاه
 * Slug: elmira/home-shop
 * Categories: elmira-home
 * Description: چهار محصول پرفروش واقعی از ووکامرس (مجموعهٔ محصولات) با دکمهٔ افزودن به سبد.
 */
?>
<!-- wp:group {"tagName":"section","className":"has-pattern shop-sec","layout":{"type":"default"}} -->
<section class="wp-block-group has-pattern shop-sec"><!-- wp:group {"className":"pattern-makeup is-dark aria-hidden","layout":{"type":"default"}} -->
<div class="wp-block-group pattern-makeup is-dark aria-hidden"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wrap","layout":{"type":"default"}} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"sec-head shop-head x-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sec-head shop-head x-reveal--up"><!-- wp:heading {"className":"font-display sec-title","anchor":"shop-title"} -->
<h2 class="wp-block-heading font-display sec-title" id="shop-title">پرفروش‌های فروشگاه</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"queryId":21,"query":{"perPage":4,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"popularity","search":"","exclude":[],"inherit":false,"taxQuery":[],"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true}},"tagName":"div","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"collection":"woocommerce/product-collection/best-sellers","hideControls":["inherit","order","filterable"],"queryContextIncludes":["collection"],"className":"pc-grid"} -->
<div class="wp-block-woocommerce-product-collection pc-grid"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"tagName":"article","className":"pc-card group x-reveal--up","layout":{"type":"default"}} -->
<article class="wp-block-group pc-card group x-reveal--up"><!-- wp:group {"className":"pc-media zoom img-ph x-cursor--مشاهده","layout":{"type":"default"}} -->
<div class="wp-block-group pc-media zoom img-ph x-cursor--مشاهده"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"isDescendentOfQueryLoop":true,"aspectRatio":"1","className":"pc-img"} /-->

<!-- wp:post-terms {"term":"product_tag","className":"tag tag-blush pc-tag"} /-->

<!-- wp:elmira/button {"kind":"heart","className":"pc-heart"} /-->

<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true,"className":"pc-add"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"pc-info","layout":{"type":"default"}} -->
<div class="wp-block-group pc-info"><!-- wp:post-terms {"term":"product_cat","className":"pc-cat"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"font-display pc-title"} /-->

<!-- wp:woocommerce/product-rating {"isDescendentOfQueryLoop":true,"className":"pc-rating"} /-->

<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"className":"pc-price"} /--></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection -->

<!-- wp:buttons {"className":"shop-more"} -->
<div class="wp-block-buttons shop-more"><!-- wp:button {"className":"is-style-outline ic-arrow-left"} -->
<div class="wp-block-button is-style-outline ic-arrow-left"><a class="wp-block-button__link wp-element-button" href="/shop/">مشاهدهٔ فروشگاه</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
