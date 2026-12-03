<?php
/**
 * ابزار توسعه: پاک کردن کش الگوهای قالب و نمایش الگوهای ثبت‌شده.
 *   docker compose run --rm -v ./scripts:/scripts:ro wpcli wp eval-file /scripts/dev-reset.php
 */
$theme = wp_get_theme();
if ( method_exists( $theme, 'delete_pattern_cache' ) ) {
	$theme->delete_pattern_cache();
}
wp_cache_flush();
$names = array_map(
	function ( $p ) { return $p['name']; },
	array_filter( WP_Block_Patterns_Registry::get_instance()->get_all_registered(), function ( $p ) { return 0 === strpos( $p['name'], 'elmira/' ); } )
);
WP_CLI::log( 'dev mode: ' . wp_get_development_mode() );
WP_CLI::log( 'patterns: ' . implode( ', ', $names ) );
