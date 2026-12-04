<?php
/**
 * Server-side render for pediment-website/visual.
 *
 * Each visual makes one idea clear at a glance. The labels inside a visual are
 * part of the drawing, so they live here and not in the page content. Icons come
 * from the Pediment icon set, so they match the rest of the site.
 *
 * @var array $attributes
 * @package pediment-website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pw_visual = isset( $attributes['visual'] ) && is_string( $attributes['visual'] ) ? $attributes['visual'] : 'hero';

$pw_icon = static function ( string $slug ): string {
	return function_exists( 'pediment_icon' ) ? pediment_icon( $slug ) : '';
};

$pw_mark = '<svg class="pwv-mark" viewBox="0 0 40 20" aria-hidden="true" focusable="false"><path d="M3.5 16.5 20 4.5 36.5 16.5Z" fill="currentColor" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/></svg>';

$pw_logo = static function ( string $word ) use ( $pw_mark ): string {
	return '<span class="pwv-wordmark">' . $pw_mark . esc_html( $word ) . '</span>';
};

$pw_labels = array(
	'hero'    => __( 'One Pediment plugin is shared by three client sites. Each site has its own brand.', 'pediment-website' ),
	'plugins' => __( 'Five separate plugins become one Pediment plugin.', 'pediment-website' ),
	'editor'  => __( 'The block editor. A section is selected, and the sidebar offers looks by name and the site’s colours.', 'pediment-website' ),
	'ai'      => __( 'The server checks what the AI writes. A page built from the site’s blocks is saved as a draft. A page with invented design is refused.', 'pediment-website' ),
	'layers'  => __( 'The client theme sits on top of the Pediment plugin. The theme holds colours, fonts and pages, and optionally its own styles, templates and blocks.', 'pediment-website' ),
	'logo'    => __( 'Pediment', 'pediment-website' ),
);

if ( ! isset( $pw_labels[ $pw_visual ] ) ) {
	return '';
}

$pw_html = '';

switch ( $pw_visual ) {
	case 'hero':
		$pw_chips = array(
			'squares-four'     => __( 'Blocks', 'pediment-website' ),
			'drop'             => __( 'Design', 'pediment-website' ),
			'textbox'          => __( 'Forms', 'pediment-website' ),
			'magnifying-glass' => __( 'SEO', 'pediment-website' ),
			'slideshow'        => __( 'Slider', 'pediment-website' ),
			'sparkle'          => __( 'AI tools', 'pediment-website' ),
		);
		$pw_sites = array(
			'one'   => __( 'Dentist', 'pediment-website' ),
			'two'   => __( 'Bakery', 'pediment-website' ),
			'three' => __( 'Law firm', 'pediment-website' ),
		);

		$pw_html .= '<div class="pwv-plugin"><div class="pwv-plugin-head">' . $pw_logo( __( 'Pediment plugin', 'pediment-website' ) )
			. '<span class="pwv-tag">' . esc_html__( 'Shared by every site', 'pediment-website' ) . '</span></div><div class="pwv-chips">';
		foreach ( $pw_chips as $pw_slug => $pw_text ) {
			$pw_html .= '<span class="pwv-chip">' . $pw_icon( $pw_slug ) . esc_html( $pw_text ) . '</span>';
		}
		$pw_html .= '</div></div>';
		$pw_html .= '<svg class="pwv-lines" viewBox="0 0 300 52" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M150 0 C150 30 50 22 50 52"/><path d="M150 0 V52"/><path d="M150 0 C150 30 250 22 250 52"/></svg>';
		$pw_html .= '<div class="pwv-sites">';
		foreach ( $pw_sites as $pw_brand => $pw_name ) {
			$pw_html .= '<div class="pwv-site pwv-brand-' . esc_attr( $pw_brand ) . '"><div class="pwv-bar"><i></i><i></i><i></i></div>'
				. '<div class="pwv-site-body"><div class="pwv-site-nav"><b></b><span></span><span></span></div>'
				. '<div class="pwv-site-block"><u></u><u></u><em></em></div></div>'
				. '<div class="pwv-site-cap">' . esc_html( $pw_name ) . '</div></div>';
		}
		$pw_html .= '</div><p class="pwv-note"><strong>' . esc_html__( 'Each client site:', 'pediment-website' ) . '</strong> '
			. esc_html__( 'its own brand, the same base', 'pediment-website' ) . '</p>';
		break;

	case 'plugins':
		$pw_rows = array(
			array( 'textbox', __( 'Form plugin', 'pediment-website' ), __( 'Forms', 'pediment-website' ) ),
			array( 'magnifying-glass', __( 'SEO plugin', 'pediment-website' ), __( 'SEO', 'pediment-website' ) ),
			array( 'slideshow', __( 'Slider plugin', 'pediment-website' ), __( 'Slider', 'pediment-website' ) ),
			array( 'list', __( 'Menu plugin', 'pediment-website' ), __( 'Mega menu', 'pediment-website' ) ),
			array( 'layout', __( 'Page builder', 'pediment-website' ), __( 'Core blocks', 'pediment-website' ) ),
		);
		$pw_html .= '<p class="pwv-cap pwv-cap-before">' . esc_html__( 'Before', 'pediment-website' ) . '</p>';
		$pw_html .= '<p class="pwv-cap pwv-cap-after">' . $pw_logo( 'Pediment' ) . '</p>';
		$pw_html .= '<div class="pwv-old">';
		foreach ( $pw_rows as $pw_row ) {
			$pw_html .= '<div>' . $pw_icon( $pw_row[0] ) . esc_html( $pw_row[1] ) . '</div>';
		}
		$pw_html .= '</div><span class="pwv-arrow">' . $pw_icon( 'arrow-right' ) . '</span><div class="pwv-one">';
		foreach ( $pw_rows as $pw_index => $pw_row ) {
			$pw_slug  = 4 === $pw_index ? 'squares-four' : $pw_row[0];
			$pw_html .= '<div>' . $pw_icon( $pw_slug ) . esc_html( $pw_row[2] ) . '</div>';
		}
		$pw_html .= '</div>';
		break;

	case 'editor':
		$pw_html .= '<div class="pwv-bar"><i></i><i></i><i></i></div><div class="pwv-ed-body"><div class="pwv-canvas">'
			. '<div class="pwv-line"></div><div class="pwv-line pwv-short"></div><div class="pwv-cards">'
			. '<div class="pwv-card pwv-sel"><b></b><div class="pwv-line"></div><div class="pwv-line pwv-short"></div></div>'
			. '<div class="pwv-card"><b></b><div class="pwv-line"></div><div class="pwv-line pwv-short"></div></div>'
			. '</div></div><div class="pwv-side"><p class="pwv-cap">' . esc_html__( 'Styles', 'pediment-website' ) . '</p><ul>'
			. '<li class="pwv-on">' . esc_html__( 'Card', 'pediment-website' ) . '</li>'
			. '<li>' . esc_html__( 'Steps', 'pediment-website' ) . '</li>'
			. '<li>' . esc_html__( 'Quote card', 'pediment-website' ) . '</li>'
			. '<li>' . esc_html__( 'Panel', 'pediment-website' ) . '</li>'
			. '</ul><p class="pwv-cap">' . esc_html__( 'Colours', 'pediment-website' ) . '</p>'
			. '<div class="pwv-swatches"><i class="pwv-sw-accent"></i><i class="pwv-sw-ink"></i><i class="pwv-sw-tint"></i><i class="pwv-sw-line"></i></div>'
			. '</div></div>';
		break;

	case 'ai':
		$pw_flows = array(
			array( 'pwv-flow', __( 'AI uses the site’s blocks', 'pediment-website' ), 'pwv-ok', 'check', __( 'Saved as a draft', 'pediment-website' ) ),
			array( 'pwv-flow pwv-bad', __( 'AI invents its own design', 'pediment-website' ), 'pwv-no', 'x', __( 'Refused, with reasons', 'pediment-website' ) ),
		);
		foreach ( $pw_flows as $pw_flow ) {
			$pw_html .= '<div class="' . esc_attr( $pw_flow[0] ) . '">'
				. '<div class="pwv-node"><span>' . $pw_icon( 'sparkle' ) . '</span>' . esc_html( $pw_flow[1] ) . '</div>'
				. '<span class="pwv-step">' . $pw_icon( 'arrow-right' ) . '</span>'
				. '<div class="pwv-node"><span>' . $pw_icon( 'shield-check' ) . '</span>' . esc_html__( 'Server check', 'pediment-website' ) . '</div>'
				. '<span class="pwv-step">' . $pw_icon( 'arrow-right' ) . '</span>'
				. '<div class="pwv-node ' . esc_attr( $pw_flow[2] ) . '"><span>' . $pw_icon( $pw_flow[3] ) . '</span>' . esc_html( $pw_flow[4] ) . '</div>'
				. '</div>';
		}
		break;

	case 'layers':
		$pw_html .= '<div class="pwv-layer pwv-theme"><p class="pwv-layer-title"><b></b>' . esc_html__( 'Client theme', 'pediment-website' ) . '</p>'
			. '<p>' . esc_html__( 'Only what is different for this client', 'pediment-website' ) . '</p><ul class="pwv-tags">'
			. '<li>' . esc_html__( 'Colours', 'pediment-website' ) . '</li>'
			. '<li>' . esc_html__( 'Fonts', 'pediment-website' ) . '</li>'
			. '<li>' . esc_html__( 'Pages', 'pediment-website' ) . '</li>'
			. '<li class="pwv-opt">' . esc_html__( 'Own styles', 'pediment-website' ) . '</li>'
			. '<li class="pwv-opt">' . esc_html__( 'Own templates', 'pediment-website' ) . '</li>'
			. '<li class="pwv-opt">' . esc_html__( 'Own blocks', 'pediment-website' ) . '</li>'
			. '</ul></div>'
			. '<div class="pwv-layer pwv-base"><p class="pwv-layer-title">' . $pw_logo( __( 'Pediment plugin', 'pediment-website' ) ) . $pw_icon( 'lock-simple' ) . '</p>'
			. '<p>' . esc_html__( 'The same on every site. Never edited for a client.', 'pediment-website' ) . '</p></div>';
		break;

	case 'logo':
		$pw_html .= $pw_logo( 'Pediment' );
		break;
}

printf(
	'<div %1$s>%2$s</div>',
	get_block_wrapper_attributes( // phpcs:ignore WordPress.Security.EscapeOutput -- core-escaped wrapper attributes
		array(
			'class'      => 'pwv pwv-' . $pw_visual,
			'role'       => 'img',
			'aria-label' => $pw_labels[ $pw_visual ],
		)
	),
	$pw_html // phpcs:ignore WordPress.Security.EscapeOutput -- built above from escaped strings and plugin icon markup
);
