<?php
/**
 * Utility functions.
 *
 * @package BeruangBudgetTheme
 */

namespace BeruangBudgetTheme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize CSV cell values to prevent spreadsheet formula injection.
 *
 * @param mixed $value CSV value.
 * @return string
 */
function sanitize_csv_cell( $value ) {
	$text = (string) $value;

	if ( '' === $text ) {
		return '';
	}

	if ( preg_match( '/^[=+@]/', $text ) ) {
		return "'" . $text;
	}

	// Prefix leading minus unless it's a pure negative number (digits + optional decimal).
	if ( preg_match( '/^-/', $text ) && ! preg_match( '/^-[0-9]+(\.[0-9]+)?$/', $text ) ) {
		return "'" . $text;
	}

	return $text;
}

/**
 * Resolve the Beruang DB class name from the companion plugin.
 *
 * @return string Empty when plugin DB class is unavailable.
 */
function get_beruang_db_class() {
	if ( class_exists( 'BeruangBudget\\DB' ) ) {
		return 'BeruangBudget\\DB';
	}

	return '';
}
