<?php
/**
 * Header template.
 *
 * @package BeruangBudgetTheme
 */

namespace BeruangBudgetTheme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="site-drawer-overlay" id="site-drawer-overlay" aria-hidden="true"></div>

<?php
$drawer_content = get_drawer_content();
$account_url    = get_account_page_url();
?>

<aside class="site-drawer" id="site-drawer" aria-label="<?php esc_attr_e( 'Main menu', 'beruang-budget-theme' ); ?>" aria-hidden="true" aria-modal="true" role="dialog" tabindex="-1">
	<button class="site-drawer-close" id="site-drawer-close" aria-label="<?php esc_attr_e( 'Close menu', 'beruang-budget-theme' ); ?>">
		<?php icon( 'close', array( 'attrs' => array( 'aria-hidden' => 'true' ) ) ); ?>
	</button>
	<div class="site-drawer-content">
		<?php if ( ! empty( $drawer_content ) ) : ?>
			<?php echo wp_kses_post( do_shortcode( shortcode_unautop( wpautop( $drawer_content ) ) ) ); ?>
		<?php else : ?>
			<div class="drawer-default">
				<h2><?php esc_html_e( 'Beruang Budget', 'beruang-budget-theme' ); ?></h2>
				<p><?php esc_html_e( 'Track money, transactions, and budgets. Per-user data with shortcodes and admin pages.', 'beruang-budget-theme' ); ?></p>
				<?php if ( shortcode_exists( 'beruang_install_button' ) ) : ?>
					<?php // @nofix intentional no escaping. ?>
					<?php echo do_shortcode( '[beruang_install_button]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</aside>

<header class="site-header">
	<div class="site-header-inner">
		<button class="site-hamburger" id="site-hamburger" aria-label="<?php esc_attr_e( 'Open menu', 'beruang-budget-theme' ); ?>" aria-expanded="false" aria-controls="site-drawer">
			<?php icon( 'hamburger', array( 'attrs' => array( 'aria-hidden' => 'true' ) ) ); ?>
		</button>

		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="site-logo-icon" width="50" height="50" />
		</a>

		<?php if ( ! empty( $account_url ) ) : ?>
			<div class="site-profile">
				<a class="site-profile-avatar" href="<?php echo esc_url( $account_url ); ?>" aria-label="<?php esc_attr_e( 'Account page', 'beruang-budget-theme' ); ?>">
					<?php icon( 'profile', array( 'attrs' => array( 'aria-hidden' => 'true' ) ) ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>

</header>
