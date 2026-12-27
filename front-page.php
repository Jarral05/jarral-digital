<?php
/**
 * Homepage.
 *
 * Each section is its own file in /template-parts/home/ so you can edit one
 * without scrolling past the other ten.
 *
 * .homepage scopes this page's spacing and layouts. The service pages carry
 * the same class, plus .svcp for what is theirs alone.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="homepage">
	<?php
	get_template_part( 'template-parts/home/hero' );
	get_template_part( 'template-parts/home/demos' );
	get_template_part( 'template-parts/home/problem' );
	get_template_part( 'template-parts/home/process' );
	get_template_part( 'template-parts/home/services' );
	get_template_part( 'template-parts/home/estimator' );
	get_template_part( 'template-parts/home/work' );
	get_template_part( 'template-parts/home/start-small' );
	get_template_part( 'template-parts/home/payment' );
	get_template_part( 'template-parts/home/about' );
	get_template_part( 'template-parts/home/faq' );
	get_template_part( 'template-parts/home/contact' );
	get_template_part( 'template-parts/price-bar', null, array( 'text' => 'Fixed price, in writing', 'href' => '#estimator', 'label' => 'See your price' ) );
	?>
</div>

<?php
get_footer();
