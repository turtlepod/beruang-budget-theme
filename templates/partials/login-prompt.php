<?php
/**
 * Login prompt partial — shared between beruang.php and account.php.
 *
 * Expected variables:
 *   string $heading — heading text.
 *   string $desc    — description paragraph text.
 *   string $login_url — URL to wp-login.php with redirect.
 *   string $login_redirect_url — Optional: URL to redirect after successful login.
 *   bool   $show_login_form — Optional: show inline login form instead of link.
 *
 * @package BeruangBudgetTheme
 */

namespace BeruangBudgetTheme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$show_login_form  = ! empty( $show_login_form );
$redirect_url     = isset( $login_redirect_url ) && is_string( $login_redirect_url ) ? $login_redirect_url : $login_url; // Optional $login_redirect_url may be set by the including template; falls back to $login_url.
$account_page_url = get_account_page_url();
$link_url         = $account_page_url
	? add_query_arg( 'redirect_to', urlencode( $redirect_url ), $account_page_url )
	: $login_url;
?>
<div class="beruang beruang-login-prompt">
	<h2><?php echo esc_html( $heading ); ?></h2>
	<p><?php echo esc_html( $desc ); ?></p>
	<?php if ( $show_login_form ) : ?>
		<div class="beruang-login-form-wrap">
			<?php
			wp_login_form(
				array(
					'echo'     => true,
					'redirect' => $redirect_url,
				)
			);
			?>
		</div>
	<?php else : ?>
		<a class="beruang-btn beruang-btn--primary" href="<?php echo esc_url( $link_url ); ?>"><?php esc_html_e( 'Log In', 'beruang-budget-theme' ); ?></a>
	<?php endif; ?>
</div>
