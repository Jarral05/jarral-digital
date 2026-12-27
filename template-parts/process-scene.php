<?php
/**
 * "How a project runs": the picture beside the steps, and the steps.
 *
 * The HTML is the finished picture. assets/js/scene.js plays it from the
 * start as the visitor scrolls; without the script, or for whoever asks for
 * less motion, nothing is missing (see "Movement" in main.css).
 *
 * Args:
 *   scene  A key of jd_get_scene().
 *   steps  Four array( h, p ). Or:
 *   text   Ready HTML of the four steps (Process page, already filtered).
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;

$jd_sc      = jd_get_scene( $args['scene'] );
$jd_address = 'sample-co.example' . $jd_sc['path'];
$jd_is_care = 'care' === $args['scene'];

wp_enqueue_script( 'jd-scene' );
?>
<div class="mo<?php echo empty( $args['text'] ) ? '' : ' mo-text'; ?>">
	<div class="mo-r">
		<div class="st <?php echo esc_attr( $args['scene'] ); ?>" role="img" aria-label="<?php echo esc_attr( 'Example with a made-up firm: ' . $jd_sc['alt'] ); ?>">
			<div class="w">
				<div class="w-bar"><i></i><i></i><i></i>
					<div class="url">
						<?php if ( ! $jd_is_care ) : ?>
							<span class="u1" style="visibility:hidden"><?php echo esc_html( 'staging.' . $jd_address ); ?></span>
						<?php endif; ?>
						<span class="u2"><?php echo esc_html( $jd_address ); ?></span>
					</div>
				</div>
				<div class="w-body">
					<div class="b1">
						<div class="hl">
							<?php if ( $jd_sc['old'] ) : ?>
								<span class="h-old" style="clip-path:inset(0 0 0 100%)"><?php echo esc_html( $jd_sc['old'] ); ?></span>
							<?php endif; ?>
							<span class="h-new"><?php echo esc_html( $jd_sc['new'] ); ?></span>
						</div>
						<?php echo $jd_sc['b1']; // phpcs:ignore WordPress.Security.EscapeOutput -- fixed HTML from jd_get_scene(). ?>
					</div>
					<?php echo $jd_sc['b2'] . $jd_sc['b3']; // phpcs:ignore WordPress.Security.EscapeOutput -- fixed HTML from jd_get_scene(). ?>
				</div>
				<div class="sheet">
					<div class="paper"></div>
					<h4><?php echo esc_html( $jd_sc['title'] ); ?></h4>
					<?php foreach ( $jd_sc['rows'] as $jd_row ) : ?>
						<p class="row"><?php echo esc_html( $jd_row ); ?></p>
					<?php endforeach; ?>
					<p class="sum"><?php echo esc_html( $jd_sc['sum'] ); ?></p>
				</div>
				<div class="note"><b><?php echo esc_html( $jd_sc['note_h'] ); ?></b><?php echo esc_html( $jd_sc['note'] ); ?></div>
				<div class="arr"><?php echo esc_html( $jd_sc['arr'] ); ?></div>
			</div>
			<?php if ( ! $jd_is_care ) : ?>
				<div class="under">
					<span class="not"><?php echo esc_html( 'Not included: ' . $jd_sc['no'] ); ?></span>
					<div class="slot">
						<div class="vid"><span>Your walkthrough video</span><u><i></i></u></div>
						<div class="d30"><span>30 days of fixes</span><u><?php echo str_repeat( '<i></i>', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput -- one mark a day. ?></u></div>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="mo-l">
		<?php if ( ! empty( $args['text'] ) ) : ?>
			<div class="steps"><?php echo $args['text']; // phpcs:ignore WordPress.Security.EscapeOutput -- the_content output. ?></div>
		<?php else : ?>
			<div class="rail"><i></i></div>
			<ol class="steps">
				<?php foreach ( $args['steps'] as $jd_i => $jd_step ) : ?>
					<li class="step">
						<span class="step-n"><?php echo esc_html( str_pad( (string) ( $jd_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<div>
							<h3><?php echo esc_html( $jd_step['h'] ); ?></h3>
							<p><?php echo esc_html( $jd_step['p'] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
	</div>
</div>
