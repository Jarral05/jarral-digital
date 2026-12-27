<?php
/**
 * Single page.
 *
 * The Services page and the services under it are drawn from
 * inc/services.php. Every other page (Process, the policies, any new page)
 * gets the inner page layout: the page hero, the content with its "On this
 * page" list, and the closing call to action. .inner-page scopes that
 * layout's styles, so the service pages are untouched by it. About, Contact
 * and Sitemap have their own page-{slug}.php files.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$jd_service = jd_service_for_page();

	if ( $jd_service ) :
		echo '<div class="homepage svcp">';
		// The page's own content is not used. See jd_service_for_page().
		if ( empty( $jd_service['overview'] ) ) {
			get_template_part( 'template-parts/service/single', null, array( 'service' => $jd_service ) );
		} else {
			get_template_part( 'template-parts/service/overview' );
		}
		echo '</div>';
	else :
		$jd_doc   = jd_prepare_content( get_the_content() );
		$jd_scene = is_page( 'process' ) ? jd_add_process_scene( $jd_doc['html'] ) : null;
		if ( $jd_scene ) {
			$jd_doc['html'] = $jd_scene;
		}
		?>
		<div class="inner-page">
			<?php
			get_template_part(
				'template-parts/page-hero',
				null,
				array(
					'crumbs' => jd_page_trail(),
					'title'  => get_the_title(),
					'lede'   => has_excerpt() ? get_the_excerpt() : '',
					'aside'  => is_page( 'process' ) ? jd_part(
						'template-parts/example-steps',
						array(
							'cap'   => 'Your project, step by step',
							'items' => array( 'Scope and price, in writing', 'Build, on a site you can watch', 'Review, with a recorded walkthrough', 'Launch' ),
							'note'  => 'Thirty days of fixes',
							'sub'   => 'Included after launch',
						)
					) : '',
				)
			);
			get_template_part( 'template-parts/doc', null, array( 'doc' => $jd_doc, 'scene' => (bool) $jd_scene ) );
			get_template_part( 'template-parts/cta-band' );
			?>
		</div>
		<?php
	endif;
endwhile;

get_footer();
