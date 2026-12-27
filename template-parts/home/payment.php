<?php
/**
 * Homepage: how a client's payment stays safe. For every moment of a project
 * it shows what the client pays and what the client already holds. The terms
 * are the ones on /terms-of-service/; change both or neither.
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;

$jd_moments = array(
	array( 'Before I start', 'Nothing', 'A written agreement: what you get, what is not included, and a fixed price.' ),
	array( 'To begin', 'Half. Over $1,500, the first milestone.', 'An invoice, and a private address where you can watch the work.' ),
	array( 'When it is finished', 'The rest, and only after you have checked the work.', 'Finished work, tested by you before it goes live.' ),
	array( 'After launch', 'Nothing', 'Everything made for you is yours, with thirty days of fixes.' ),
);
?>

<section class="band" id="payment">
	<div class="wrap">
		<div class="sec-head">
			<h2>How your payment stays safe</h2>
			<p>On a project you never pay the whole price upfront. At every step you can see what you have for your money.</p>
		</div>
		<ol class="pay">
			<?php foreach ( $jd_moments as list( $jd_when, $jd_pay, $jd_have ) ) : ?>
				<li>
					<h3><?php echo esc_html( $jd_when ); ?></h3>
					<dl>
						<div><dt>You pay</dt><dd><?php echo esc_html( $jd_pay ); ?></dd></div>
						<div><dt>You have</dt><dd><?php echo esc_html( $jd_have ); ?></dd></div>
					</dl>
				</li>
			<?php endforeach; ?>
		</ol>
		<ul class="pay-more">
			<li><b>If I stop the project,</b> you get the finished part, and your money back for anything not done yet.</li>
			<li><b>You pay through Payoneer,</b> an international payment service, on their own page. You never send me your card or bank details.</li>
		</ul>
	</div>
</section>
