<?php
/**
 * Styles and scripts.
 *
 * Fonts are SELF-HOSTED, not loaded from Google's CDN. Loading fonts from
 * Google sends your EU visitors' IP addresses to Google, which a German court
 * ruled a GDPR violation in 2022. Since you are selling to EU clients, this
 * matters commercially as well as legally.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load front-end assets.
 */
function jd_assets() {

	// Main stylesheet. filemtime() busts the cache automatically whenever
	// you edit the file, so you never see a stale version while building.
	$css = JD_DIR . '/assets/css/main.css';
	wp_enqueue_style(
		'jd-main',
		JD_URI . '/assets/css/main.css',
		array(),
		file_exists( $css ) ? filemtime( $css ) : JD_VERSION
	);

	// Front-end JavaScript. Loaded in the footer, deferred.
	$js = JD_DIR . '/assets/js/main.js';
	wp_enqueue_script(
		'jd-main',
		JD_URI . '/assets/js/main.js',
		array(),
		file_exists( $js ) ? filemtime( $js ) : JD_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	// The estimator's service names and starting prices, from the same list
	// the service pages use (inc/services.php).
	if ( is_front_page() ) {
		wp_add_inline_script( 'jd-main', 'window.jdServices=' . wp_json_encode( jd_estimator_services() ) . ';', 'before' );
	}
}
add_action( 'wp_enqueue_scripts', 'jd_assets' );

/**
 * A theme file's address with its date, so a new release is never served
 * from an old browser cache.
 *
 * @param string $path Path inside the theme, starting with a slash.
 * @return string
 */
function jd_asset_url( $path ) {
	return add_query_arg( 'ver', file_exists( JD_DIR . $path ) ? filemtime( JD_DIR . $path ) : JD_VERSION, JD_URI . $path );
}

/**
 * The moving scene. Only registered here: template-parts/process-scene.php
 * asks for it, so pages without the scene never load it. GSAP itself is
 * fetched by scene.js when a visitor comes near.
 */
function jd_register_scene() {
	wp_register_script(
		'jd-scene',
		jd_asset_url( '/assets/js/scene.js' ),
		array(),
		null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters -- the date is in the address already.
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
	wp_add_inline_script(
		'jd-scene',
		'window.jdScene=' . wp_json_encode( array( jd_asset_url( '/assets/js/gsap/gsap.min.js' ), jd_asset_url( '/assets/js/gsap/ScrollTrigger.min.js' ) ) ) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'jd_register_scene' );

/**
 * Movement that has to be ready before the first paint, so it is printed in
 * the page: as a file of its own it made the first screen of a slow phone
 * wait longer.
 *
 * head.js marks the page as "may move", unless the visitor asks for less
 * motion. It also gives a clicked picture and the one on the next page the
 * same name, and the browser then grows one into the other. window.jdLists
 * are the pages with cards on them. Nothing is stored in the browser.
 */
function jd_motion_head() {
	$lists = array( home_url( '/' ), home_url( '/services/' ), get_post_type_archive_link( 'jd_project' ), get_post_type_archive_link( 'post' ) );
	$paths = array();
	foreach ( array_filter( $lists ) as $list ) {
		$paths[] = (string) wp_parse_url( $list, PHP_URL_PATH );
	}
	$script = file_get_contents( JD_DIR . '/assets/js/head.js' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	wp_print_inline_script_tag( 'window.jdLists=' . wp_json_encode( $paths ) . ';' . $script, array( 'id' => 'jd-head' ) );
}
add_action( 'wp_head', 'jd_motion_head', 2 );

/**
 * Preload the two font files that appear above the fold.
 * Without this the headline renders in a fallback font and then jumps.
 */
function jd_preload_fonts() {
	$fonts = array(
		'/assets/fonts/space-grotesk-600.woff2',
		'/assets/fonts/ibm-plex-sans-400.woff2',
	);
	foreach ( $fonts as $font ) {
		if ( file_exists( JD_DIR . $font ) ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( JD_URI . $font )
			);
		}
	}
}
add_action( 'wp_head', 'jd_preload_fonts', 1 );

/**
 * Remove the block library CSS on the homepage.
 * The homepage uses no blocks, so this is roughly 30KB of dead weight.
 */
function jd_trim_block_css() {
	if ( is_front_page() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}
}
add_action( 'wp_enqueue_scripts', 'jd_trim_block_css', 100 );
