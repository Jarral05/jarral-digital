<?php
/**
 * Homepage: hero, with six small examples and the three figures beside it.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;
?>

<header class="hero">
	<div class="wrap hero-grid">
		<div class="hero-copy">
			<h1>Websites and web apps that actually do the work</h1>
			<p class="lede">Your WordPress and web app developer for professional services firms in the US, UK, Europe and the Gulf: custom sites, client portals, document automation and AI agents.</p>

			<div class="hero-actions">
				<a href="#estimator" class="btn btn-invert hx-cta">See your price in 2 taps</a>
				<a href="#work" class="btn btn-ghost-light">See the work</a>
			</div>

			<?php get_template_part( 'template-parts/photo-line' ); ?>
		</div>

		<div class="hx">
			<?php get_template_part( 'template-parts/example-row' ); ?>
			<dl class="hero-stats">
				<?php foreach ( jd_get_hero_stats() as $stat ) : ?>
					<div class="hero-stat">
						<dt><?php echo esc_html( $stat['k'] ); ?></dt>
						<dd><?php echo esc_html( $stat['v'] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</div>
	</div>
</header>
