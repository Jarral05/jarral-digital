<?php
/**
 * The owner's photo with one line about who reads the messages, in the
 * homepage and Contact page heroes. The photo is the one from Customise >
 * Jarral Digital; without it the line stands alone.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;
?>
<p class="me">
	<?php
	// The 'medium' file, because the smallest square one is cropped through the face.
	echo wp_get_attachment_image(
		(int) get_theme_mod( 'jd_portrait' ),
		'medium',
		false,
		array( 'alt' => '', 'loading' => 'eager', 'sizes' => '56px' )
	);
	?>
	<span><b>Mohsin Jarral</b> I read every message myself and reply within 12 hours.</span>
</p>
