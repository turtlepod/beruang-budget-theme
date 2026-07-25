<?php
/**
 * PHPUnit bootstrap for BeruangBudgetTheme unit tests.
 *
 * @package BeruangBudgetTheme
 */

// WordPress constants required before loading theme files.
define( 'ABSPATH', '/' );

// Keep test output clean from third-party deprecations in legacy test helpers.
error_reporting( E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED );

// Composer autoloader (includes WP_Mock and PHPUnit).
require_once dirname( __DIR__ ) . '/vendor/autoload.php';

WP_Mock::bootstrap();

// ---------------------------------------------------------------------------
// Polyfills for pure WP utility functions.
// ---------------------------------------------------------------------------

if ( ! function_exists( 'absint' ) ) {
	function absint( $maybeint ) {
		return abs( (int) $maybeint );
	}
}

if ( ! function_exists( 'wp_strip_all_tags' ) ) {
	function wp_strip_all_tags( $text ) {
		return strip_tags( (string) $text ); // phpcs:ignore WordPress.WP.AlternativeFunctions.strip_tags_strip_tags
	}
}

if ( ! function_exists( 'esc_attr' ) ) {
	function esc_attr( $text ) {
		return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
	}
}

if ( ! function_exists( 'esc_html' ) ) {
	function esc_html( $text ) {
		return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
	}
}

if ( ! function_exists( 'esc_url' ) ) {
	function esc_url( $url ) {
		return (string) $url;
	}
}

if ( ! function_exists( 'wp_parse_args' ) ) {
	function wp_parse_args( $args, $defaults = '' ) {
		if ( is_object( $args ) ) {
			$parsed_args = get_object_vars( $args );
		} elseif ( is_array( $args ) ) {
			$parsed_args = $args;
		} else {
			parse_str( (string) $args, $parsed_args );
		}
		if ( is_array( $defaults ) ) {
			return array_merge( $defaults, $parsed_args );
		}
		return $parsed_args;
	}
}

if ( ! function_exists( '__' ) ) {
	function __( $text, $domain = 'default' ) {
		return $text;
	}
}

if ( ! function_exists( 'get_template_directory' ) ) {
	function get_template_directory() {
		return dirname( __DIR__ );
	}
}

if ( ! function_exists( 'get_template_directory_uri' ) ) {
	function get_template_directory_uri() {
		return 'https://beruang.test/wp-content/themes/beruang-budget-theme';
	}
}

if ( ! function_exists( 'wp_get_theme' ) ) {
	function wp_get_theme() {
		return new class {
			public function get( $header ) {
				return '0.2.0';
			}
		};
	}
}

// ---------------------------------------------------------------------------
// Load theme source files under test.
// ---------------------------------------------------------------------------

require_once dirname( __DIR__ ) . '/functions.php';
