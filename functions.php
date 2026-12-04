<?php
/**
 * Pediment Website theme bootstrap.
 *
 * A Pediment client theme has almost no PHP: blocks, templates, tokens and
 * seeding all ship in the Pediment plugin. What lives here is specific to this
 * site: its update path, its one block (the homepage illustrations), its
 * stylesheet, the scroll reveal and the favicon.
 *
 * @package Pediment
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// One-click theme updates from GitHub Releases (no manual zip uploads).
// The vendored Plugin Update Checker ships in the release zip; if it is ever
// absent, ThemeUpdater::register() no-ops and updates fall back to manual upload.
require_once __DIR__ . '/inc/plugin-update-checker/plugin-update-checker.php';
require_once __DIR__ . '/inc/ThemeUpdater.php';
\Pediment\ThemeUpdater::register();

/**
 * The theme's own block. It needs no build step: blocks/visual/index.js uses the
 * wp.* globals that index.asset.php declares. It lives in blocks/, not src/,
 * because the release zip leaves src/ out.
 */
add_action(
	'init',
	static function () {
		register_block_type( __DIR__ . '/blocks/visual' );
	}
);

/**
 * The theme stylesheet: header layout, split sections and the scroll reveal.
 * Named looks live in styles/blocks/*.json, not here.
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		$version = wp_get_theme()->get( 'Version' );
		wp_enqueue_style( 'pediment-website', get_stylesheet_uri(), array(), $version );
		wp_enqueue_script(
			'pediment-website-reveal',
			get_theme_file_uri( 'assets/js/reveal.js' ),
			array(),
			$version,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
);

add_action(
	'after_setup_theme',
	static function () {
		add_editor_style( 'style.css' );
	}
);

/**
 * Arm the scroll reveal before the first paint, so nothing flashes. Without JS,
 * or with reduced motion, everything stays visible.
 */
add_action(
	'wp_head',
	static function () {
		wp_print_inline_script_tag(
			"if(window.matchMedia&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches&&'IntersectionObserver' in window){document.documentElement.classList.add('pw-anim');}"
		);
	},
	1
);

/**
 * The gable favicon, unless a site icon is set in the Customizer.
 */
add_action(
	'wp_head',
	static function () {
		if ( has_site_icon() ) {
			return;
		}
		printf( '<link rel="icon" type="image/svg+xml" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/favicon.svg' ) ) );
	}
);
