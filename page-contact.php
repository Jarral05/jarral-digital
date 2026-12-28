<?php
/**
 * The Contact page (WordPress picks this file for the page with the slug
 * "contact"). The page content, the [jarral_contact_form] shortcode, sits
 * beside the same four promises the homepage contact section makes.
 *
 * Rename the page's slug and it falls back to page.php, which still works.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="inner-page">
		<?php
		get_template_part(
			'template-parts/page-hero',
			null,
			array(
				'crumbs' => jd_page_trail(),
				'title'  => get_the_title(),
				'lede'   => has_excerpt() ? get_the_excerpt() : 'You will have a reply within twelve hours with scope, a price and a timeline. From me, not an assistant.',
				'extra'  => jd_part( 'template-parts/photo-line' ),
			)
		);
		?>

		<section class="band" id="contact">
			<div class="wrap contact-cols">
				<div class="contact-copy">
					<h2>What happens next</h2>
					<ul class="promise">
						<?php foreach ( jd_get_promises() as $jd_promise ) : ?>
							<li><strong><?php echo esc_html( $jd_promise['h'] ); ?></strong> <?php echo esc_html( $jd_promise['p'] ); ?></li>
						<?php endforeach; ?>
					</ul>
					<p class="contact-meta">
						Prefer email? <?php echo jd_email_link(); // phpcs:ignore WordPress.Security.EscapeOutput -- every character is a number code. ?><br>
						Working across US, UK, European and Gulf time zones.<br>
						<a href="<?php echo esc_url( home_url( '/#payment' ) ); ?>">How your payment stays safe</a>
					</p>
				</div>

				<div class="contact-form">
					<?php the_content(); ?>
				</div>
			</div>
		</section>
	</div>
	<?php
endwhile;

get_footer();
