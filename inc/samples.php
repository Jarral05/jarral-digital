<?php
/**
 * Working samples to try, sent to people by link.
 *
 * A sample is a plain page of its own under assets/samples/{folder}/. It has
 * no site header, no tracking and nothing to fill in under Pages. WordPress
 * has no page with these addresses, so they are in no sitemap and no menu.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;

/**
 * The sample for this address, or an empty string.
 *
 * @return string Folder name under assets/samples/.
 */
function jd_current_sample() {
	$samples = array( 'account-form-sample' => 'account-form' );
	$request = isset( $GLOBALS['wp']->request ) ? (string) $GLOBALS['wp']->request : '';
	return $samples[ $request ] ?? '';
}

/**
 * There is no post behind the address, and that is fine: not a 404.
 *
 * @param bool $handled Whether something else has decided already.
 * @return bool
 */
function jd_sample_is_found( $handled ) {
	return jd_current_sample() ? true : $handled;
}
add_filter( 'pre_handle_404', 'jd_sample_is_found' );

/**
 * Samples are for the people who get the link, not for search engines.
 *
 * @param array $headers Headers WordPress is about to send.
 * @return array
 */
function jd_sample_headers( $headers ) {
	if ( jd_current_sample() ) {
		$headers['X-Robots-Tag'] = 'noindex';
	}
	return $headers;
}
add_filter( 'wp_headers', 'jd_sample_headers' );

/**
 * Prints the sample's own index.html. The file also opens by double click,
 * so its addresses are relative; here they get the theme's address and the
 * file's date. data-files tells the script where its PDF library is, even
 * when a cache plugin moves the script into another file.
 */
function jd_show_sample() {
	$sample = jd_current_sample();
	if ( ! $sample ) {
		return;
	}
	$folder = '/assets/samples/' . $sample . '/';
	$html   = file_get_contents( JD_DIR . $folder . 'index.html' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$html   = str_replace( '<html lang="en">', '<html lang="en" data-files="' . esc_url( JD_URI . $folder ) . '">', $html );
	$html   = preg_replace_callback(
		'/(href|src)="([a-z-]+\.(?:css|js))"/',
		static function ( $m ) use ( $folder ) {
			return $m[1] . '="' . esc_url( jd_asset_url( $folder . $m[2] ) ) . '"';
		},
		$html
	);
	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- our own file, no visitor input in it.
	exit;
}
// After redirect_canonical() at 10, which adds the closing slash.
add_action( 'template_redirect', 'jd_show_sample', 20 );
