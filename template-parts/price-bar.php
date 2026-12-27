<?php
/**
 * Phones only: a bar at the foot of the screen that keeps the price button in
 * reach. main.js shows it while no hero, price box, form or footer is on
 * screen. Args: text, strong (true to set the text as a price), href, label.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="sx" id="sx">
	<span><?php echo ! empty( $args['strong'] ) ? '<b>' . esc_html( $args['text'] ) . '</b>' : esc_html( $args['text'] ); ?></span>
	<a class="btn" href="<?php echo esc_attr( $args['href'] ); ?>"><?php echo esc_html( $args['label'] ); ?></a>
</div>
