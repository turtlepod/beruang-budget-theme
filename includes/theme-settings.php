<?php
/**
 * Theme Settings for BeruangTheme.
 *
 * Adds a "Theme Settings" page under Appearance and registers
 * the drawer content and account page options.
 *
 * @package BeruangTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BERUANG_THEME_SETTINGS_OPTION = 'beruang_theme_settings';
const BERUANG_THEME_SETTINGS_GROUP  = 'beruang_theme_settings_group';
const BERUANG_THEME_SETTINGS_SLUG   = 'beruang-theme-settings';

add_action( 'admin_menu', 'beruang_theme_settings_add_menu' );
add_action( 'admin_init', 'beruang_theme_settings_register' );

/**
 * Add Theme Settings page under Appearance.
 */
function beruang_theme_settings_add_menu() {
	add_theme_page(
		__( 'Theme Settings', 'beruang-theme' ),
		__( 'Theme Settings', 'beruang-theme' ),
		'manage_options',
		BERUANG_THEME_SETTINGS_SLUG,
		'beruang_theme_settings_render_page'
	);
}

/**
 * Register setting, section, and fields.
 */
function beruang_theme_settings_register() {
	register_setting(
		BERUANG_THEME_SETTINGS_GROUP,
		BERUANG_THEME_SETTINGS_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'beruang_theme_settings_sanitize',
			'default'           => array(),
		)
	);

	add_settings_section(
		'beruang_theme_settings_section',
		'',
		'__return_empty_string',
		BERUANG_THEME_SETTINGS_SLUG
	);

	add_settings_field(
		'beruang_drawer_content',
		__( 'Drawer Content', 'beruang-theme' ),
		'beruang_theme_settings_render_drawer_field',
		BERUANG_THEME_SETTINGS_SLUG,
		'beruang_theme_settings_section'
	);

	add_settings_field(
		'beruang_account_page',
		__( 'Account Page', 'beruang-theme' ),
		'beruang_theme_settings_render_account_field',
		BERUANG_THEME_SETTINGS_SLUG,
		'beruang_theme_settings_section'
	);
}

/**
 * Sanitize theme settings.
 *
 * @param mixed $input Raw settings input.
 * @return array<string, mixed>
 */
function beruang_theme_settings_sanitize( $input ) {
	$input = is_array( $input ) ? $input : array();

	return array(
		'drawer_content'  => isset( $input['drawer_content'] ) ? wp_kses_post( $input['drawer_content'] ) : '',
		'account_page_id' => isset( $input['account_page_id'] ) ? absint( $input['account_page_id'] ) : 0,
	);
}

/**
 * Get all theme settings.
 *
 * @return array<string, mixed>
 */
function beruang_theme_get_settings() {
	$defaults = array(
		'drawer_content'  => '',
		'account_page_id' => 0,
	);

	$settings = get_option( BERUANG_THEME_SETTINGS_OPTION, array() );

	if ( ! is_array( $settings ) ) {
		return $defaults;
	}

	return wp_parse_args( $settings, $defaults );
}

/**
 * Render drawer content settings field.
 */
function beruang_theme_settings_render_drawer_field() {
	$settings = beruang_theme_get_settings();
	wp_editor(
		$settings['drawer_content'],
		'beruang_drawer_content',
		array(
			'textarea_name' => BERUANG_THEME_SETTINGS_OPTION . '[drawer_content]',
			'textarea_rows' => 8,
			'media_buttons' => false,
		)
	);
}

/**
 * Render account page settings field.
 */
function beruang_theme_settings_render_account_field() {
	$settings   = beruang_theme_get_settings();
	$field_name = BERUANG_THEME_SETTINGS_OPTION . '[account_page_id]';
	$none_label = __( 'Select a page', 'beruang-theme' );

	// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped
	$dropdown = wp_dropdown_pages(
		array(
			'name'              => $field_name,
			'id'                => 'beruang-account-page-id',
			'show_option_none'  => $none_label,
			'option_none_value' => '0',
			'selected'          => absint( $settings['account_page_id'] ),
			'echo'              => 0,
		)
	);

	if ( is_string( $dropdown ) ) {
		echo $dropdown;
	}
	// phpcs:enable
}

/**
 * Render Theme Settings page.
 */
function beruang_theme_settings_render_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Theme Settings', 'beruang-theme' ); ?></h1>
		<form method="post" action="options.php">
			<?php
			settings_fields( BERUANG_THEME_SETTINGS_GROUP );
			do_settings_sections( BERUANG_THEME_SETTINGS_SLUG );
			submit_button();
			?>
		</form>
	</div>
	<?php
}

/**
 * Get site drawer content for theme rendering.
 *
 * @return string
 */
function beruang_theme_get_drawer_content() {
	$settings = beruang_theme_get_settings();
	return is_string( $settings['drawer_content'] ) ? $settings['drawer_content'] : '';
}

/**
 * Get account page ID for theme rendering.
 *
 * @return int
 */
function beruang_theme_get_account_page_id() {
	$settings = beruang_theme_get_settings();
	return absint( $settings['account_page_id'] );
}

/**
 * Get account page URL for theme rendering.
 *
 * @return string
 */
function beruang_theme_get_account_page_url() {
	$page_id = beruang_theme_get_account_page_id();
	if ( $page_id <= 0 ) {
		return '';
	}

	$url = get_permalink( $page_id );
	return $url ? $url : '';
}
