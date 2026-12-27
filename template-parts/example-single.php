<?php
/**
 * One small example, in the hero of its own service page. Args: slug.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;

$jd_e = jd_get_examples()[ $args['slug'] ] ?? null;
if ( ! $jd_e ) {
	return;
}
?>
<div class="cr js one" role="img" aria-label="<?php echo esc_attr( $jd_e['alt'] ); ?>">
	<div class="cs on">
		<p class="hx-cap"><?php echo esc_html( $jd_e['cap'] ); ?></p>
		<div class="cs-m"><?php get_template_part( 'template-parts/example/' . $args['slug'] ); ?></div>
	</div>
</div>
<p class="hx-ex">Small example with made-up names</p>
