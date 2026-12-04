<?php
/**
 * Seed manifest for Pediment Website.
 *
 * Structure lives here; content lives in patterns/. Run `npm run seed:plan`
 * to see what a seed would change before running `npm run seed`.
 *
 * @package pediment-website
 */

return array(
	'version' => 1,
	'pages' => array(
		'home' => array( 'title' => 'Home', 'pattern' => 'pediment-website/home', 'front_page' => true ),
		'legal-notice' => array(
			'title'   => 'Legal notice',
			'pattern' => 'pediment-website/legal-notice',
			'excerpt' => 'Legal notice (Impressum) of BergBytes GmbH i.G., the company behind Pediment.',
		),
		'privacy' => array(
			'title'   => 'Privacy policy',
			'pattern' => 'pediment-website/privacy',
			'excerpt' => 'How pediment.dev handles personal data. The site sets no cookies and uses no tracking.',
		),
	),
	'media' => array(
		'logo' => array( 'file' => 'seed/media/pediment-logo.png', 'title' => 'Pediment logo' ),
	),
	'site' => array( 'logo' => 'logo' ),
	'navs' => array(
		'primary' => array(
			'title' => 'Header Navigation',
			// The homepage tells the whole story; the menu jumps to its sections.
			'items' => array(
				array( 'url' => '/#goal', 'label' => 'Why' ),
				array( 'url' => '/#plugins', 'label' => 'What it does' ),
				array( 'url' => '/#how', 'label' => 'How it works' ),
				array( 'url' => 'https://github.com/Bergert-Digital/pediment/tree/main/docs', 'label' => 'Docs' ),
			),
		),
	),
);
