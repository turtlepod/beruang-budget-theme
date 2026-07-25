<?php
/**
 * Enqueue scripts and styles.
 *
 * @package BeruangBudgetTheme
 */

namespace BeruangBudgetTheme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_assets' );
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_account_assets', 20 );

/**
 * Enqueue theme scripts and styles.
 */
function enqueue_assets() {
	// CSS.
	$css_asset_file = BERUANG_THEME_PATH . 'dist/css/theme-style.asset.php';
	$css_deps       = array();
	$css_ver        = BERUANG_THEME_VERSION;
	if ( file_exists( $css_asset_file ) ) {
		$css_asset = include $css_asset_file;
		$css_deps  = $css_asset['dependencies'] ?? array();
		$css_ver   = $css_asset['version'] ?? $css_ver;
	}
	wp_enqueue_style(
		'beruang-budget-theme',
		BERUANG_THEME_URL . 'dist/css/theme-style.css',
		$css_deps,
		$css_ver
	);

	// JS.
	$js_asset_file = BERUANG_THEME_PATH . 'dist/js/theme-script.asset.php';
	$js_deps       = array();
	$js_ver        = BERUANG_THEME_VERSION;
	if ( file_exists( $js_asset_file ) ) {
		$js_asset = include $js_asset_file;
		$js_deps  = $js_asset['dependencies'] ?? array();
		$js_ver   = $js_asset['version'] ?? $js_ver;
	}
	wp_enqueue_script(
		'beruang-budget-theme',
		BERUANG_THEME_URL . 'dist/js/theme-script.js',
		$js_deps,
		$js_ver,
		true
	);
}

/**
 * Enqueue password strength meter on the account page template.
 */
function enqueue_account_assets() {
	if ( ! is_page_template( 'templates/account.php' ) ) {
		return;
	}

	wp_enqueue_script( 'password-strength-meter' );

	$current_user = wp_get_current_user();
	$pw_blacklist = array_values(
		array_filter(
			array(
				$current_user->user_login,
				$current_user->display_name,
				$current_user->user_email,
				get_bloginfo( 'name' ),
			)
		)
	);
	wp_add_inline_script(
		'beruang-budget-theme',
		'(function(){
			var passField = document.getElementById("account-password");
			var strengthEl = document.getElementById("account-password-strength");
			if (!passField || !strengthEl) return;
			var labels = [
				' . wp_json_encode( __( 'Very weak', 'beruang-budget-theme' ) ) . ',
				' . wp_json_encode( __( 'Weak', 'beruang-budget-theme' ) ) . ',
				' . wp_json_encode( __( 'Medium', 'beruang-budget-theme' ) ) . ',
				' . wp_json_encode( __( 'Strong', 'beruang-budget-theme' ) ) . ',
				' . wp_json_encode( __( 'Very strong', 'beruang-budget-theme' ) ) . '
			];
			var pwBlacklist = ' . wp_json_encode( $pw_blacklist ) . ';
			passField.addEventListener("input", function () {
				var val = this.value;
				if (!val) {
					strengthEl.textContent = "";
					strengthEl.className = "account-password-strength";
					return;
				}
				if (typeof wp !== "undefined" && wp.passwordStrength && wp.passwordStrength.meter) {
					var strength = wp.passwordStrength.meter(val, pwBlacklist, val);
					strengthEl.textContent = labels[strength] || "";
					strengthEl.className = "account-password-strength strength-" + strength;
				}
			});
			var toggleBtn = document.getElementById("account-pw-toggle");
			var eyeOpen   = document.getElementById("account-pw-eye-open");
			var eyeClosed = document.getElementById("account-pw-eye-closed");
			if (toggleBtn) {
				toggleBtn.addEventListener("click", function () {
					var isPassword = passField.type === "password";
					passField.type = isPassword ? "text" : "password";
					toggleBtn.setAttribute("aria-pressed", isPassword ? "true" : "false");
					toggleBtn.setAttribute("aria-label", isPassword ? ' . wp_json_encode( __( 'Hide password', 'beruang-budget-theme' ) ) . ' : ' . wp_json_encode( __( 'Show password', 'beruang-budget-theme' ) ) . ');
					if (eyeOpen)   eyeOpen.style.display   = isPassword ? "none" : "";
					if (eyeClosed) eyeClosed.style.display = isPassword ? "" : "none";
				});
			}
		}());'
	);
}
