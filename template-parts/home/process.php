<?php
/**
 * Homepage: the four project stages, beside a scene that follows the scroll.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;
?>

<section class="band band-dark" id="process">
	<div class="wrap">
		<div class="sec-head">
			<div class="sec-title">
				<h2>How a project runs</h2>
			</div>
			<p>The same four steps every time, so you always know what happens next.</p>
		</div>

		<?php get_template_part( 'template-parts/process-scene', null, array( 'scene' => 'site', 'steps' => jd_get_process() ) ); ?>
	</div>
</section>
