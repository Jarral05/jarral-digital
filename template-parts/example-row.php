<?php
/**
 * The six small examples as a row that moves on by itself, on the home page
 * and the Services page. main.js runs it; without JavaScript it is a row to
 * swipe. Whoever asks for less motion gets it standing still.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;

$jd_examples = jd_get_examples();
$jd_catalog  = jd_service_catalog();
$jd_n        = 0;
?>
<section class="cr" id="cr" aria-roledescription="carousel" aria-label="What I build, in six small examples">
	<div class="cr-t" id="crT">
		<?php foreach ( $jd_examples as $jd_slug => $jd_e ) : ?>
			<div class="cs" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( ++$jd_n . ' of ' . count( $jd_examples ) . ': ' . $jd_e['name'] ); ?>">
				<p class="hx-cap"><?php echo esc_html( $jd_e['cap'] ); ?></p>
				<div class="cs-m"><?php get_template_part( 'template-parts/example/' . $jd_slug ); ?></div>
				<a class="cs-f" href="<?php echo esc_url( '/services/' . $jd_slug . '/' ); ?>"><b><?php echo esc_html( $jd_e['name'] ); ?></b><span><?php echo esc_html( jd_service_price( $jd_catalog[ $jd_slug ] ) ); ?></span></a>
			</div>
		<?php endforeach; ?>
	</div>
	<div class="cr-n">
		<div class="cr-b" id="crB">
			<?php foreach ( $jd_examples as $jd_e ) : ?>
				<button type="button" aria-label="<?php echo esc_attr( 'Show ' . $jd_e['name'] ); ?>"><?php echo esc_html( $jd_e['tab'] ); ?></button>
			<?php endforeach; ?>
		</div>
		<button type="button" class="cr-p" id="crP" aria-label="Pause the examples"></button>
	</div>
</section>
<p class="hx-ex">Small examples with made-up names</p>
