<?php
/**
 * The body of a page or post: the content, and beside it from 1024px an
 * "On this page" list of its headings.
 *
 * Args:
 *   doc    The result of jd_prepare_content().
 *   scene  True where the content holds the process scene, which takes the
 *          list's place on a wide screen.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;

$jd_doc = $args['doc'];

// Three headings is where a list of them starts to save scrolling.
$jd_toc = count( $jd_doc['toc'] ) >= 3 ? $jd_doc['toc'] : array();
?>

<section class="band">
	<div class="wrap">
		<div class="doc<?php echo ( $jd_toc ? ' has-toc' : '' ) . ( empty( $args['scene'] ) ? '' : ' doc-mo' ); ?>">
			<?php if ( $jd_toc ) : ?>
				<nav class="toc" aria-label="<?php esc_attr_e( 'On this page', 'jarral-digital' ); ?>">
					<p class="toc-h"><?php esc_html_e( 'On this page', 'jarral-digital' ); ?></p>
					<ol>
						<?php foreach ( $jd_toc as $jd_id => $jd_text ) : ?>
							<li><a href="#<?php echo esc_attr( $jd_id ); ?>"><?php echo esc_html( $jd_text ); ?></a></li>
						<?php endforeach; ?>
					</ol>
				</nav>
			<?php endif; ?>

			<div class="prose">
				<?php echo $jd_doc['html']; // phpcs:ignore WordPress.Security.EscapeOutput -- the_content output, as the_content() prints it. ?>
			</div>
		</div>
	</div>
</section>
