<?php
/**
 * The four facts from jd_get_about_facts(), on the homepage and the About page.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;
?>
<dl class="who-facts">
	<?php foreach ( jd_get_about_facts() as $jd_label => $jd_value ) : ?>
		<div><dt><?php echo esc_html( $jd_label ); ?></dt><dd><?php echo esc_html( $jd_value ); ?></dd></div>
	<?php endforeach; ?>
</dl>
