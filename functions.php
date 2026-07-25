<?php
/**
 * Theme functions and definitions.
 *
 * @package BeruangBudgetTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Useful constants.
define( 'BERUANG_THEME_VERSION', wp_get_theme()->get( 'Version' ) );
define( 'BERUANG_THEME_PATH',    get_template_directory() . '/' );
define( 'BERUANG_THEME_URL',     get_template_directory_uri() . '/' );
define( 'BERUANG_THEME_INC',     BERUANG_THEME_PATH . 'includes/' );

require_once BERUANG_THEME_INC . 'theme-settings.php';
require_once BERUANG_THEME_INC . 'core.php';
require_once BERUANG_THEME_INC . 'enqueue.php';
require_once BERUANG_THEME_INC . 'template-tags.php';
require_once BERUANG_THEME_INC . 'utility.php';
