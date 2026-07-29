<?php
/**
 * Template tag helpers.
 *
 * @package BeruangBudgetTheme
 */

namespace BeruangBudgetTheme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SVG icon definitions used by the theme.
 *
 * @return array<string, string>
 */
function get_icons() {
	return array(
		'close'      => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="20" height="20"><path fill="currentColor" d="M183.1 137.4C170.6 124.9 150.3 124.9 137.8 137.4C125.3 149.9 125.3 170.2 137.8 182.7L275.2 320L137.9 457.4C125.4 469.9 125.4 490.2 137.9 502.7C150.4 515.2 170.7 515.2 183.2 502.7L320.5 365.3L457.9 502.6C470.4 515.1 490.7 515.1 503.2 502.6C515.7 490.1 515.7 469.8 503.2 457.3L365.8 320L503.1 182.6C515.6 170.1 515.6 149.8 503.1 137.3C490.6 124.8 470.3 124.8 457.8 137.3L320.5 274.7L183.1 137.4z"/></svg>',
		'hamburger'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="20" height="20"><path fill="currentColor" d="M96 160C96 142.3 110.3 128 128 128L512 128C529.7 128 544 142.3 544 160C544 177.7 529.7 192 512 192L128 192C110.3 192 96 177.7 96 160zM96 320C96 302.3 110.3 288 128 288L512 288C529.7 288 544 302.3 544 320C544 337.7 529.7 352 512 352L128 352C110.3 352 96 337.7 96 320zM544 480C544 497.7 529.7 512 512 512L128 512C110.3 512 96 497.7 96 480C96 462.3 110.3 448 128 448L512 448C529.7 448 544 462.3 544 480z"/></svg>',
		'profile'    => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="20" height="20"><path fill="currentColor" d="M470.5 463.6C451.4 416.9 405.5 384 352 384L288 384C234.5 384 188.6 416.9 169.5 463.6C133.9 426.3 112 375.7 112 320C112 205.1 205.1 112 320 112C434.9 112 528 205.1 528 320C528 375.7 506.1 426.2 470.5 463.6zM430.4 496.3C398.4 516.4 360.6 528 320 528C279.4 528 241.6 516.4 209.5 496.3C216.8 459.6 249.2 432 288 432L352 432C390.8 432 423.2 459.6 430.5 496.3zM320 576C461.4 576 576 461.4 576 320C576 178.6 461.4 64 320 64C178.6 64 64 178.6 64 320C64 461.4 178.6 576 320 576zM320 304C297.9 304 280 286.1 280 264C280 241.9 297.9 224 320 224C342.1 224 360 241.9 360 264C360 286.1 342.1 304 320 304zM232 264C232 312.6 271.4 352 320 352C368.6 352 408 312.6 408 264C408 215.4 368.6 176 320 176C271.4 176 232 215.4 232 264z"/></svg>',
		'eye-open'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>',
		'eye-closed' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>',
	);
}

/**
 * Return SVG markup for a theme icon.
 *
 * @param string $name Icon name.
 * @param array  $args Optional args.
 * @return string
 */
function get_icon( $name, $args = array() ) {
	$icons = get_icons();

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	$args = wp_parse_args(
		$args,
		array(
			'class' => '',
			'size'  => '',
			'attrs' => array(),
		)
	);

	$svg   = $icons[ $name ];
	$class = trim( 'beruang-budget-theme-icon beruang-budget-theme-icon-' . $name . ' ' . $args['class'] );

	if ( ! empty( $args['size'] ) ) {
		$size = esc_attr( $args['size'] );
		$svg  = preg_replace( '/width="[^"]+"/', 'width="' . $size . '"', $svg );
		$svg  = preg_replace( '/height="[^"]+"/', 'height="' . $size . '"', $svg );
	}

	$svg = preg_replace( '/<svg/', '<svg class="' . esc_attr( $class ) . '"', $svg );

	foreach ( $args['attrs'] as $key => $value ) {
		// Skip keys containing unsafe characters to prevent attribute injection.
		// esc_attr() does not encode spaces, so "class onclick" would split into
		// two attributes. Only allow standard HTML attribute name characters.
		if ( ! preg_match( '/^[a-zA-Z][a-zA-Z0-9_-]*$/', $key ) ) {
			continue;
		}
		$svg = str_replace( '<svg', '<svg ' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"', $svg );
	}

	return $svg;
}

/**
 * Echo SVG markup for a theme icon.
 *
 * @param string $name Icon name.
 * @param array  $args Optional args.
 */
function icon( $name, $args = array() ) {
	echo get_icon( $name, $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
