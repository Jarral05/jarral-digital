<?php
/**
 * Homepage: a first job small enough to try. Prices come from
 * jd_service_catalog(); the terms are the ones in jd_get_faqs().
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;

$jd_catalog = jd_service_catalog();
$jd_jobs    = array(
	'One form that ends in a signed PDF' => 'forms-and-pdfs',
	'One month of website care'          => 'care-plans',
	'A small WordPress site'             => 'wordpress-development',
);
?>

<section class="band ss" id="start-small">
	<div class="wrap ss-g">
		<div>
			<h2>New here? Start with one small job.</h2>
			<p class="ss-l">You see how I work before you trust me with something big.</p>
			<ul>
				<li><b>Half to begin,</b> half when it is done.</li>
				<li><b>Not happy after the first milestone?</b> You keep the finished work and we stop there.</li>
				<li><b>Thirty days of fixes</b> are included.</li>
			</ul>
		</div>
		<div class="ss-r">
			<?php foreach ( $jd_jobs as $jd_job => $jd_slug ) : ?>
				<a href="#contact"><b><?php echo esc_html( $jd_job ); ?></b><span><?php echo esc_html( 'From $' . number_format( $jd_catalog[ $jd_slug ]['from'] ) ); ?></span></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
