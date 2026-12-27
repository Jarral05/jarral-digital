<?php
/**
 * The About page (WordPress picks this file for the page with the slug
 * "about"). The portrait and the four facts stand in the hero, from the same
 * photo (Customise > Jarral Digital) and the same facts (jd_get_about_facts())
 * as the homepage About section.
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
				// The page's Excerpt, if one is set, replaces this line.
				'lede'   => has_excerpt() ? get_the_excerpt() : 'Who builds your project, how I work, and what I will tell you before you commit.',
				'extra'  => jd_part( 'template-parts/about-facts' ),
				'aside'  => '<div class="face">' . jd_part( 'template-parts/portrait', array( 'class' => 'about-photo', 'loading' => 'eager' ) ) . '</div>',
			)
		);
		?>

		<section class="band">
			<div class="wrap about-one">
				<div class="prose">
					<?php echo jd_prepare_content( get_the_content() )['html']; // phpcs:ignore WordPress.Security.EscapeOutput -- the_content output, as the_content() prints it. ?>
					<p><a href="<?php echo esc_url( jd_profile_links()[0] ); ?>">Connect with me on LinkedIn</a>.</p>

					<?php $jd_partner = jd_get_partner(); ?>
					<div class="about-partner">
						<?php
						get_template_part(
							'template-parts/portrait',
							null,
							array(
								'class'    => 'about-photo',
								'mod'      => 'jd_partner_portrait',
								'alt'      => $jd_partner['name'],
								'initials' => 'DZ',
								'hint'     => 'Add Daoud\'s photo in Customise → Jarral Digital',
							)
						);
						?>
						<div>
							<h2><?php echo esc_html( $jd_partner['name'] ); ?></h2>
							<p class="about-partner-role"><?php echo esc_html( $jd_partner['role'] ); ?></p>
							<p><?php echo esc_html( $jd_partner['bio'] ); ?></p>
						</div>
					</div>
				</div>
			</div>
		</section>

		<?php get_template_part( 'template-parts/cta-band' ); ?>
	</div>
	<?php
endwhile;

get_footer();
