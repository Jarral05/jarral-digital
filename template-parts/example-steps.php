<?php
/**
 * A ticked list with a closing note, in the hero of the Process page and the
 * page for agencies. Args: cap, items, note, sub.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="cr js one">
	<div class="cs on">
		<p class="hx-cap"><?php echo esc_html( $args['cap'] ); ?></p>
		<div class="cs-m">
			<ul class="ck">
				<?php foreach ( $args['items'] as $jd_item ) : ?>
					<li><?php echo esc_html( $jd_item ); ?></li>
				<?php endforeach; ?>
			</ul>
			<div class="hx-n t2"><i></i><div><strong><?php echo esc_html( $args['note'] ); ?></strong><span><?php echo esc_html( $args['sub'] ); ?></span></div></div>
		</div>
	</div>
</div>
