<?php
/**
 * Service hero: the pine band at the top of every service page and the
 * Services page.
 *
 * Args: title, lede, price, note, time, more = array( label, href ) for the
 * second button, and aside = ready HTML for the right half. The first button
 * always asks for a quote, and so does the bar on phones.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="svc-hero">
	<div class="wrap duo">
		<div class="duo-l">
			<h1><?php echo esc_html( $args['title'] ); ?></h1>
			<p class="lede"><?php echo esc_html( $args['lede'] ); ?></p>
			<div class="svc-hero-meta">
				<div class="svc-hero-price"><?php echo esc_html( $args['price'] ); ?> <span><?php echo esc_html( $args['note'] ); ?></span></div>
				<div class="svc-hero-time"><?php echo esc_html( $args['time'] ); ?></div>
			</div>
			<div class="svc-hero-actions">
				<a class="btn btn-invert hx-cta" href="#contact">Get a quote</a>
				<a class="btn btn-ghost-light" href="<?php echo esc_attr( $args['more'][1] ); ?>"><?php echo esc_html( $args['more'][0] ); ?></a>
			</div>
		</div>
		<div class="duo-r"><?php echo $args['aside']; // phpcs:ignore WordPress.Security.EscapeOutput -- from the theme's own templates. ?></div>
	</div>
</section>
<?php
get_template_part( 'template-parts/price-bar', null, array( 'text' => $args['price'], 'strong' => true, 'href' => '#contact', 'label' => 'Get a quote' ) );
