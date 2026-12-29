<?php
/**
 * Homepage: the six services, two of them as wide tiles with a small picture.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;

// The order of the tiles: a wide one first and last. True marks a wide one.
$jd_tiles = array(
	'ai-agents'               => true,
	'forms-and-pdfs'          => false,
	'wordpress-development'   => false,
	'web-applications'        => false,
	'care-plans'              => false,
	'portals-and-memberships' => true,
);
$jd_catalog = jd_service_catalog();
?>

<section class="band band-tint" id="services">
	<div class="wrap">
		<div class="sec-head">
			<div class="sec-title">
				<h2>WordPress, web apps and automation</h2>
			</div>
			<p>Six things I do properly, rather than everything done adequately. You work with me directly on all of them.</p>
		</div>

		<div class="svc bx">
			<?php foreach ( $jd_tiles as $jd_slug => $jd_wide ) : ?>
				<?php $s = $jd_catalog[ $jd_slug ]; ?>
				<a class="svc-row<?php echo $jd_wide ? ' bx-wide' : ''; ?>" href="<?php echo esc_url( '/services/' . $jd_slug . '/' ); ?>">
					<span class="svc-ico"><?php jd_icon( 'icon-' . $s['icon'] ); ?></span>
					<div class="svc-name"><?php echo esc_html( $s['name'] ); ?></div>
					<div class="svc-desc"><?php echo esc_html( $s['desc'] ); ?></div>
					<div class="svc-price"><?php echo esc_html( jd_service_price( $s ) ); ?></div>
					<?php if ( 'ai-agents' === $jd_slug ) : ?>
						<span class="bx-pic bx-chat" aria-hidden="true"><b>Do you take new clients?</b><b>Yes. Here are the next free times.</b></span>
					<?php elseif ( 'portals-and-memberships' === $jd_slug ) : ?>
						<span class="bx-pic bx-port" aria-hidden="true"><b>Website rebuild<u style="--w:72%"></u></b><b>Onboarding forms<u style="--w:38%"></u></b><b>Invoice paid<s></s></b></span>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
