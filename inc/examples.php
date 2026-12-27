<?php
/**
 * The small examples of what each service does: the row of six on the home
 * and Services pages, the single one in each service page's hero, and the
 * scene in "How a project runs".
 *
 * All names in them are made up. Service names and prices are not: prices
 * come from jd_service_catalog().
 *
 * @package JarralDigital
 */

defined( 'ABSPATH' ) || exit;

/**
 * The six examples in the order they are shown. The picture itself is
 * template-parts/example/{slug}.php.
 *
 *   tab    The button under the row.
 *   cap    The line above the picture.
 *   name   The link under the picture.
 *   alt    What a screen reader hears on the service's own page.
 *   scene  Which jd_get_scene() its "How a project runs" shows.
 *
 * @return array<string,array{tab:string,cap:string,name:string,alt:string,scene:string}> Keyed by service slug.
 */
function jd_get_examples() {
	return array(
		'ai-agents'               => array(
			'tab'   => 'AI',
			'cap'   => 'Your website at 9:42 PM',
			'name'  => 'AI agents and automation',
			'alt'   => 'A visitor asks a question at night and becomes a booking request',
			'scene' => 'ai',
		),
		'forms-and-pdfs'          => array(
			'tab'   => 'Forms',
			'cap'   => 'A new client signs on a phone',
			'name'  => 'Forms, PDFs and automation',
			'alt'   => 'A client signs a form and the PDF is made',
			'scene' => 'forms',
		),
		'wordpress-development'   => array(
			'tab'   => 'Websites',
			'cap'   => 'Your team changes a headline',
			'name'  => 'WordPress development',
			'alt'   => 'A team member changes a headline on the site',
			'scene' => 'site',
		),
		'portals-and-memberships' => array(
			'tab'   => 'Portals',
			'cap'   => 'What your client Anna sees',
			'name'  => 'Client portals and memberships',
			'alt'   => 'A client sees the progress of her projects',
			'scene' => 'portal',
		),
		'web-applications'        => array(
			'tab'   => 'Web apps',
			'cap'   => 'Tuesday’s jobs on one screen',
			'name'  => 'Web applications',
			'alt'   => 'A job moves from today to done on a job board',
			'scene' => 'app',
		),
		'care-plans'              => array(
			'tab'   => 'Care',
			'cap'   => 'Your site this month',
			'name'  => 'Website care plans',
			'alt'   => 'A monthly checklist for a website',
			'scene' => 'care',
		),
	);
}

/**
 * The scene in "How a project runs": a written scope whose three lines turn
 * into the three parts of a finished piece of work.
 *
 *   rows       The three lines of the scope, in the order of b1, b2 and b3.
 *   no         What the scope leaves out ('' on the care plan).
 *   path       End of the made-up address.
 *   old, new   The headline before and after the client's change.
 *   b1 b2 b3   The three finished parts. Fixed HTML, never user input.
 *   note, arr  The client's change, and the message that arrives at the end.
 *   alt        What a screen reader hears.
 *
 * title, sum and note_h have the usual wording unless a scene sets its own.
 *
 * @param string $key site, forms, portal, app, ai or care.
 * @return array<string,mixed>
 */
function jd_get_scene( $key ) {
	$signature = '<svg viewBox="0 0 220 54" aria-hidden="true"><path d="M8 38c10-26 20-30 22-18s-10 26-4 22 14-22 22-20-4 18 4 17 10-14 17-13-2 13 6 12 12-22 20-24-8 26 2 25 14-16 22-15 2 12 12 9 22-10 58-13"/></svg>';
	$months    = '';
	foreach ( array( 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec' ) as $month ) {
		$months .= '<span>' . $month . '</span>';
	}

	$scenes = array(
		'site'   => array(
			'rows' => array( 'Headline and first-call button', 'Three services, one line each', 'Contact form to your inbox' ),
			'no'   => 'online shop',
			'path' => '',
			'old'  => 'Tax compliance solutions',
			'new'  => 'Tax help without the jargon',
			'b1'   => '<em>Book a first call</em>',
			'b2'   => '<div class="b2"><span>Tax returns</span><span>Payroll</span><span>Bookkeeping</span></div>',
			'b3'   => '<div class="b3"><span>Name</span><span>Email</span><span>How can we help?</span></div>',
			'note' => 'Say it in plain words, please.',
			'arr'  => 'First enquiry received',
			'alt'  => 'the lines of a written scope become the parts of a small website, a client’s change is made, and the site goes live. An online shop is not in the scope and is not built.',
		),
		'forms'  => array(
			'rows' => array( 'Questions that adapt to the answers', 'Signature on the phone', 'Signed PDF for both sides' ),
			'no'   => 'translations',
			'path' => '/start',
			'old'  => 'Client intake procedure',
			'new'  => 'Become a client',
			'b1'   => '<div class="f2"><span>Full name</span><span>What do you need?</span></div>',
			'b2'   => '<div class="b2 sg"><span>Signature</span>' . $signature . '</div>',
			'b3'   => '<div class="b3 ln"><p><u class="pdf">PDF</u><b>Engagement letter</b><i>To you and to your client</i></p><p><b>All answers</b><i>Stored on your site</i></p></div>',
			'note' => 'Say it in plain words, please.',
			'arr'  => 'First signed PDF received',
			'alt'  => 'the lines of a written scope become an online form with a signature and a PDF, a client’s change is made, and the form goes live. Translations are not in the scope and are not built.',
		),
		'portal' => array(
			'rows' => array( 'Private login for each client', 'Progress of every project', 'Files they can download' ),
			'no'   => 'mobile app',
			'path' => '/clients',
			'old'  => 'User dashboard',
			'new'  => 'Hello Anna, your projects',
			'b1'   => '<em>Signed in as Anna</em>',
			'b2'   => '<div class="b2 pg"><p><b>Website rebuild</b><i>Step 3 of 4</i><u style="--w:74%"></u></p><p><b>Onboarding forms</b><i>Step 1 of 3</i><u style="--w:34%"></u></p></div>',
			'b3'   => '<div class="b3 ln"><p><u class="pdf">PDF</u><b>Contract</b><i>Download</i></p><p><u class="pdf">PDF</u><b>Design, version 2</b><i>Download</i></p></div>',
			'note' => 'Greet my clients by name, please.',
			'arr'  => 'First client signed in',
			'alt'  => 'the lines of a written scope become a private client area with progress and files, a client’s change is made, and it goes live. A mobile app is not in the scope and is not built.',
		),
		'app'    => array(
			'rows' => array( 'Every job on one board', 'Who does what today', 'Invoice from a finished job' ),
			'no'   => 'stock control',
			'path' => '/jobs',
			'old'  => 'Job allocation matrix',
			'new'  => 'Tuesday’s jobs',
			'b1'   => '<em>Add a job</em>',
			'b2'   => '<div class="b2 kn"><div><i>New</i><b>Boiler check</b></div><div><i>Today</i><b>Repair 1182</b></div><div><i>Done</i><b>Repair 1179</b></div></div>',
			'b3'   => '<div class="b3 ln"><p><b>Repair 1182</b><i>Dana, Hull</i></p><p><b>Repair 1179</b><i>Invoice ready to send</i></p></div>',
			'note' => 'Use the words my team uses, please.',
			'arr'  => 'First job finished',
			'alt'  => 'the lines of a written scope become a job board, a client’s change is made, and the app goes live. Stock control is not in the scope and is not built.',
		),
		'ai'     => array(
			'rows' => array( 'Answers from your own documents', 'Booking requests at any hour', 'Hands over to a person' ),
			'no'   => 'mobile app',
			'path' => '',
			'old'  => 'How may I assist you?',
			'new'  => 'Hi, what do you need?',
			'b1'   => '',
			'b2'   => '<div class="b2 ct"><p>Are you open on Saturday?</p><p>Yes, 9 to 1. Shall I send a booking request?</p></div>',
			'b3'   => '<div class="b3 ln"><p><b>Visit on Saturday, 10:30</b><i>Booking request</i></p><p><b>Question about an old invoice</b><i>Passed to Dana</i></p></div>',
			'note' => 'Make it sound like us, please.',
			'arr'  => 'First booking request',
			'alt'  => 'the lines of a written scope become a chat that answers, takes booking requests and hands over to a person, a client’s change is made, and it goes live. A mobile app is not in the scope and is not built.',
		),
		'care'   => array(
			'title'  => 'Check-up of sample-co.example',
			'rows'   => array( 'Five updates are waiting', 'Backups are switched off', 'Nobody watches the site' ),
			'sum'    => 'Noted before the plan starts',
			'no'     => '',
			'path'   => '',
			'old'    => '',
			'new'    => 'Your site, looked after',
			'b1'     => '',
			'b2'     => '<div class="b2"><span>Updates on</span><span>Backups on</span><span>Watched</span></div>',
			'b3'     => '<div class="b3 mo12">' . $months . '</div>',
			'note_h' => 'Your email',
			'note'   => 'Our form stopped sending.',
			'arr'    => 'Reply within twelve hours',
			'alt'    => 'a check-up finds three things, updates, backups and monitoring are switched on, twelve months are checked one by one, and an email about a broken form gets a reply within twelve hours.',
		),
	);

	return $scenes[ $key ] + array(
		'title'  => 'Scope for Sample & Co',
		'sum'    => 'Price fixed before work starts',
		'note_h' => 'Your change',
	);
}

/**
 * Put the scene beside the four numbered stages of the Process page.
 *
 * That page's text is written in the editor, so this looks for its headings:
 * four in a row that start with 1, 2, 3 and 4. If they are ever renamed, the
 * text is returned untouched and the page simply shows without the scene.
 *
 * @param string $html The content, from jd_prepare_content().
 * @return string|null The content with the scene, or null if the headings are not there.
 */
function jd_add_process_scene( $html ) {
	$parts = preg_split( '#(?=<h2\b)#i', $html );
	$first = null;
	foreach ( $parts as $i => $part ) {
		if ( preg_match( '#^<h2[^>]*>\s*1\b#i', $part ) ) {
			$first = $i;
			break;
		}
	}
	if ( null === $first ) {
		return null;
	}

	$steps = '';
	for ( $n = 1; $n <= 4; $n++ ) {
		$part = $parts[ $first + $n - 1 ] ?? '';
		if ( ! preg_match( '#^<h2[^>]*>\s*' . $n . '\b#i', $part ) ) {
			return null;
		}
		$steps .= '<div class="step">' . $part . '</div>';
	}

	ob_start();
	get_template_part( 'template-parts/process-scene', null, array( 'scene' => 'site', 'text' => $steps ) );
	array_splice( $parts, $first, 4, array( ob_get_clean() ) );
	return implode( '', $parts );
}
