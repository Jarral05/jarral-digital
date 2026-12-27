<?php
/**
 * Homepage: three short films of working demos, from jd_get_demos().
 *
 * The browser's own controls are in the HTML, so a film plays without
 * JavaScript. main.js swaps them for one clear button until it is pressed.
 * preload="none" keeps the films off the wire until then.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;

// The file's date in the address, because browsers keep these for a year.
$jd_demo_src = static function ( $name ) {
	$path = '/assets/demos/' . $name;
	return JD_URI . $path . '?ver=' . ( file_exists( JD_DIR . $path ) ? filemtime( JD_DIR . $path ) : JD_VERSION );
};
?>

<section class="band band-tint" id="demos">
	<div class="wrap">
		<div class="sec-head">
			<div class="sec-title">
				<p class="eyebrow">Working demos</p>
				<h2>See it working</h2>
			</div>
			<p>Three demos, each shown in about a minute. Every business and person in them is made up.</p>
		</div>

		<div class="demos">
			<?php foreach ( jd_get_demos() as $d ) : ?>
				<article class="demo-card">
					<div class="demo-frame">
						<video class="demo-film" controls preload="none" playsinline width="1920" height="1080"
							poster="<?php echo esc_url( $jd_demo_src( $d['file'] . '.webp' ) ); ?>"
							aria-label="<?php echo esc_attr( $d['h'] . ' demo film' ); ?>">
							<source src="<?php echo esc_url( $jd_demo_src( $d['file'] . '.mp4' ) ); ?>" type="video/mp4">
							<track kind="captions" srclang="en" label="English" src="<?php echo esc_url( $jd_demo_src( $d['file'] . '.vtt' ) ); ?>">
						</video>
					</div>
					<div class="demo-body">
						<p class="demo-for"><?php echo esc_html( $d['for'] ); ?></p>
						<h3><?php echo esc_html( $d['h'] ); ?></h3>
						<p class="demo-text"><?php echo esc_html( $d['p'] ); ?></p>
						<div class="demo-actions">
							<?php if ( $d['live'] ) : ?>
								<a class="btn btn-solid" href="<?php echo esc_url( $d['live'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( 'Try it live: ' . $d['h'] ); ?>">Try it live<span aria-hidden="true"> &#8599;</span></a>
								<a class="demo-more" href="<?php echo esc_url( home_url( $d['story'] ) ); ?>" aria-label="<?php echo esc_attr( 'How it was built: ' . $d['h'] ); ?>">How it was built</a>
							<?php else : ?>
								<a class="btn btn-solid" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Ask about booking</a>
							<?php endif; ?>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
