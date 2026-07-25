<?php
/**
 * Core setup, site hooks and filters.
 *
 * @package BeruangBudgetTheme
 */

namespace BeruangBudgetTheme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', __NAMESPACE__ . '\\setup' );
add_action( 'init', __NAMESPACE__ . '\\load_textdomain' );
add_filter( 'show_admin_bar', __NAMESPACE__ . '\\show_admin_bar' );
add_filter( 'login_form_defaults', __NAMESPACE__ . '\\login_form_defaults' );
add_filter( 'auth_cookie_expiration', __NAMESPACE__ . '\\auth_cookie_expiration', 10, 3 );

/**
 * Load theme text domain.
 */
function load_textdomain() {
	load_theme_textdomain( 'beruang-budget-theme', BERUANG_THEME_PATH . 'languages' );
}

/**
 * Theme setup.
 */
function setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'automatic-feed-links' );
}

/**
 * Show admin bar for users with editorial capabilities.
 *
 * @param bool $show Current admin bar visibility.
 * @return bool
 */
function show_admin_bar( $show ) {
	if ( ! is_user_logged_in() ) {
		return $show;
	}

	return ! is_frontend_admin_bar_disabled();
}

/**
 * Remove the "Remember Me" checkbox from wp_login_form output.
 *
 * @param array $defaults Login form defaults.
 * @return array
 */
function login_form_defaults( $defaults ) {
	$defaults['remember'] = false;
	return $defaults;
}

/**
 * Set auth cookie expiration to 1 year.
 *
 * @param int  $length     Cookie expiration in seconds.
 * @param int  $user_id    User ID.
 * @param bool $remember   Whether "remember me" was checked.
 * @return int
 */
function auth_cookie_expiration( $length, $user_id, $remember ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed
	// Always return max session length — this is an SPA; re-auth is disruptive.
	return YEAR_IN_SECONDS;
}
