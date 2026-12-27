<?php
/**
 * Homepage: filterable project grid, driven by the jd_project post type.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;
?>

<?php
// Chosen by hand, in this order: newest first would push the strongest work
// off the page with every new project. These are the ends of the addresses
// under /work/. A project that is renamed or removed gives its place to the
// newest one that is not in the list.
$jd_picks = array(
	'photo-quote-form-cleaning-company',
	'quote-to-tax-receipt-automation',
	'clinic-gift-cards-website',
	'application-form-photo-e-signature-payment',
	'bilingual-arabic-english-rtl-website',
	'eu-customs-forms-online-signature-pdf',
);

$jd_ids = get_posts(
	array(
		'post_type'     => 'jd_project',
		'numberposts'   => count( $jd_picks ),
		'post_name__in' => $jd_picks,
		'orderby'       => 'post_name__in',
		'fields'        => 'ids',
	)
);

if ( count( $jd_ids ) < count( $jd_picks ) ) {
	$jd_ids = array_merge(
		$jd_ids,
		get_posts(
			array(
				'post_type'   => 'jd_project',
				'numberposts' => count( $jd_picks ) - count( $jd_ids ),
				'exclude'     => $jd_ids,
				'fields'      => 'ids',
				// This section says these are builds for businesses, and demo
				// apps are not. They stay on /work/, under their own filter.
				'tax_query'   => array(
					array(
						'taxonomy' => 'jd_service_type',
						'field'    => 'slug',
						'terms'    => 'demo-apps',
						'operator' => 'NOT IN',
					),
				),
			)
		)
	);
}

$jd_projects = new WP_Query(
	array(
		'post_type'      => 'jd_project',
		// An empty list would mean "every project", so ask for ID 0 instead.
		'post__in'       => $jd_ids ? $jd_ids : array( 0 ),
		'orderby'        => 'post__in',
		'posts_per_page' => count( $jd_picks ),
		'no_found_rows'  => true,
	)
);

// Only the types among the cards shown. A button for any other type would
// empty the grid, and 'include' with no IDs would list every type.
$jd_term_ids = array();
foreach ( $jd_projects->posts as $jd_project ) {
	$jd_types    = wp_get_post_terms( $jd_project->ID, 'jd_service_type', array( 'fields' => 'ids' ) );
	$jd_term_ids = is_wp_error( $jd_types ) ? $jd_term_ids : array_merge( $jd_term_ids, $jd_types );
}

$jd_terms = $jd_term_ids ? get_terms(
	array(
		'taxonomy'   => 'jd_service_type',
		'include'    => array_unique( $jd_term_ids ),
		'hide_empty' => true,
	)
) : array();

$jd_has_more = (int) wp_count_posts( 'jd_project' )->publish > $jd_projects->post_count;
?>

<section class="band" id="work">
	<div class="wrap">
		<div class="sec-head">
			<div class="sec-title">
				<h2>Recent projects</h2>
			</div>
			<p>A selection of recent builds for service businesses.</p>
		</div>

		<?php if ( ! is_wp_error( $jd_terms ) && ! empty( $jd_terms ) ) : ?>
			<div class="filters" id="filters" role="group" aria-label="Filter projects">
				<button type="button" class="filter" data-f="all" aria-pressed="true">All</button>
				<?php foreach ( $jd_terms as $t ) : ?>
					<button type="button" class="filter" data-f="<?php echo esc_attr( $t->slug ); ?>" aria-pressed="false"><?php echo esc_html( $t->name ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $jd_projects->have_posts() ) : ?>
			<?php
			// Below 768px the grid becomes a swipe row. tabindex lets a keyboard
			// scroll it too, since cards without a live link have nothing to focus.
			?>
			<div class="work" id="workGrid" role="region" aria-label="Projects" tabindex="0">
				<?php
				while ( $jd_projects->have_posts() ) :
					$jd_projects->the_post();
					get_template_part( 'template-parts/work-card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>

			<?php if ( $jd_has_more ) : ?>
				<p class="work-more">
					<a class="btn btn-solid" href="<?php echo esc_url( get_post_type_archive_link( 'jd_project' ) ); ?>"><?php esc_html_e( 'View all projects', 'jarral-digital' ); ?><span aria-hidden="true"> &rarr;</span></a>
				</p>
			<?php endif; ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/work-empty' ); ?>
		<?php endif; ?>
	</div>
</section>
