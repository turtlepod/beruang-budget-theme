<?php
/**
 * Theme Settings for BeruangBudgetTheme.
 *
 * Adds a "Theme Settings" page under Appearance and registers
 * the drawer content and account page options.
 *
 * @package BeruangBudgetTheme
 */

namespace BeruangBudgetTheme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BERUANG_BUDGET_THEME_SETTINGS_OPTION = 'beruang_budget_theme_settings';
const BERUANG_BUDGET_THEME_SETTINGS_GROUP  = 'beruang_budget_theme_settings_group';
const BERUANG_BUDGET_THEME_SETTINGS_SLUG   = 'beruang-budget-theme-settings';

add_action( 'admin_menu', __NAMESPACE__ . '\\settings_add_menu' );
add_action( 'admin_init', __NAMESPACE__ . '\\settings_register' );

/**
 * Add Theme Settings page under Appearance.
 */
function settings_add_menu() {
	add_theme_page(
		__( 'Theme Settings', 'beruang-budget-theme' ),
		__( 'Theme Settings', 'beruang-budget-theme' ),
		'manage_options',
		BERUANG_BUDGET_THEME_SETTINGS_SLUG,
		__NAMESPACE__ . '\\settings_render_page'
	);
}

/**
 * Register setting, section, and fields.
 */
function settings_register() {
	register_setting(
		BERUANG_BUDGET_THEME_SETTINGS_GROUP,
		BERUANG_BUDGET_THEME_SETTINGS_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => __NAMESPACE__ . '\\settings_sanitize',
			'default'           => array(),
		)
	);

	add_settings_section(
		'settings_section',
		'',
		'__return_empty_string',
		BERUANG_BUDGET_THEME_SETTINGS_SLUG
	);

	add_settings_field(
		'beruang_drawer_content',
		__( 'Drawer Content', 'beruang-budget-theme' ),
		__NAMESPACE__ . '\\settings_render_drawer_field',
		BERUANG_BUDGET_THEME_SETTINGS_SLUG,
		'settings_section'
	);

	add_settings_field(
		'beruang_account_page',
		__( 'Account Page', 'beruang-budget-theme' ),
		__NAMESPACE__ . '\\settings_render_account_field',
		BERUANG_BUDGET_THEME_SETTINGS_SLUG,
		'settings_section'
	);

	add_settings_field(
		'beruang_disable_admin_bar',
		__( 'Disable Admin-Bar', 'beruang-budget-theme' ),
		__NAMESPACE__ . '\\settings_render_disable_admin_bar_field',
		BERUANG_BUDGET_THEME_SETTINGS_SLUG,
		'settings_section'
	);
}

/**
 * Sanitize theme settings.
 *
 * @param mixed $input Raw settings input.
 * @return array<string, mixed>
 */
function settings_sanitize( $input ) {
	$input = is_array( $input ) ? $input : array();

	return array(
		'drawer_content'    => isset( $input['drawer_content'] ) ? wp_kses_post( $input['drawer_content'] ) : '',
		'account_page_id'   => isset( $input['account_page_id'] ) ? absint( $input['account_page_id'] ) : 0,
		'disable_admin_bar' => ! empty( $input['disable_admin_bar'] ) ? 1 : 0,
	);
}

/**
 * Get all theme settings.
 *
 * @return array<string, mixed>
 */
function theme_settings() {
	static $cache = null;

	if ( null !== $cache ) {
		return $cache;
	}

	$defaults = array(
		'drawer_content'    => '',
		'account_page_id'   => 0,
		'disable_admin_bar' => 0,
	);

	$settings = get_option( BERUANG_BUDGET_THEME_SETTINGS_OPTION, array() );

	if ( ! is_array( $settings ) ) {
		$cache = $defaults;
		return $cache;
	}

	$cache = wp_parse_args( $settings, $defaults );
	return $cache;
}

/**
 * Render drawer content settings field.
 */
function settings_render_drawer_field() {
	$settings = theme_settings();
	wp_editor(
		wp_kses_post( is_string( $settings['drawer_content'] ) ? $settings['drawer_content'] : '' ),
		'beruang_drawer_content',
		array(
			'textarea_name' => BERUANG_BUDGET_THEME_SETTINGS_OPTION . '[drawer_content]',
			'textarea_rows' => 8,
			'media_buttons' => false,
		)
	);
}

/**
 * Render account page settings field.
 */
function settings_render_account_field() {
	$settings   = theme_settings();
	$field_name = BERUANG_BUDGET_THEME_SETTINGS_OPTION . '[account_page_id]';
	$none_label = __( 'Select a page', 'beruang-budget-theme' );

	$dropdown = wp_dropdown_pages(
		array(
			'name'              => $field_name, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'id'                => 'beruang-account-page-id',
			'show_option_none'  => $none_label, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'option_none_value' => '0',
			'selected'          => absint( $settings['account_page_id'] ),
			'echo'              => 0,
		)
	);

	if ( is_string( $dropdown ) ) {
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo $dropdown;
	}
}

/**
 * Render disable front-end admin bar settings field.
 */
function settings_render_disable_admin_bar_field() {
	$settings   = theme_settings();
	$field_name = BERUANG_BUDGET_THEME_SETTINGS_OPTION . '[disable_admin_bar]';
	?>
	<label for="beruang-disable-admin-bar">
		<input
			type="checkbox"
			id="beruang-disable-admin-bar"
			name="<?php echo esc_attr( $field_name ); ?>"
			value="1"
			<?php checked( ! empty( $settings['disable_admin_bar'] ) ); ?>
		/>
		<?php esc_html_e( 'Hide the WordPress admin bar on front-end', 'beruang-budget-theme' ); ?>
	</label>
	<?php
}

/**
 * Render Theme Settings page.
 */
function settings_render_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Theme Settings', 'beruang-budget-theme' ); ?></h1>
		<form method="post" action="options.php">
			<?php
			settings_fields( BERUANG_BUDGET_THEME_SETTINGS_GROUP );
			do_settings_sections( BERUANG_BUDGET_THEME_SETTINGS_SLUG );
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
function get_drawer_content() {
	$settings = theme_settings();
	return is_string( $settings['drawer_content'] ) ? $settings['drawer_content'] : '';
}

/**
 * Get account page ID for theme rendering.
 *
 * @return int
 */
function get_account_page_id() {
	$settings = theme_settings();
	return absint( $settings['account_page_id'] );
}

/**
 * Get account page URL for theme rendering.
 *
 * @return string
 */
function get_account_page_url() {
	$page_id = get_account_page_id();
	if ( $page_id <= 0 ) {
		return '';
	}

	$url = get_permalink( $page_id );
	return $url ? $url : '';
}

/**
 * Determine whether the front-end admin bar is disabled in theme settings.
 *
 * @return bool
 */
function is_frontend_admin_bar_disabled() {
	$settings = theme_settings();
	return ! empty( $settings['disable_admin_bar'] );
}
