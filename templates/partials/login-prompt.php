<?php
/**
 * Login prompt partial — shared between beruang.php and account.php.
 *
 * Expected variables:
 *   string $heading — heading text.
 *   string $desc    — description paragraph text.
 *   string $login_url — URL to wp-login.php with redirect.
 *
 * @package BeruangTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="beruang beruang-login-prompt">
	<h2><?php echo esc_html( $heading ); ?></h2>
	<p><?php echo esc_html( $desc ); ?></p>
	<a class="beruang-btn beruang-btn--primary" href="<?php echo esc_url( $login_url ); ?>"><?php esc_html_e( 'Log In', 'beruang-theme' ); ?></a>
</div>
