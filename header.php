<?php
/**
 * Header template.
 *
 * @package BeruangTheme
 */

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
$drawer_content = '';
$account_url    = '';

if ( function_exists( '\\Beruang\\get_theme_drawer_content' ) ) {
	$drawer_content = \Beruang\get_theme_drawer_content();
}

if ( function_exists( '\\Beruang\\get_theme_account_page_url' ) ) {
	$account_url = \Beruang\get_theme_account_page_url();
}
?>

<aside class="site-drawer" id="site-drawer" aria-label="<?php esc_attr_e( 'Main menu', 'beruang-theme' ); ?>" aria-hidden="true">
	<button class="site-drawer-close" id="site-drawer-close" aria-label="<?php esc_attr_e( 'Close menu', 'beruang-theme' ); ?>">
		<?php beruang_theme_icon( 'close', array( 'attrs' => array( 'aria-hidden' => 'true' ) ) ); ?>
	</button>
	<div class="site-drawer-content">
		<?php if ( ! empty( $drawer_content ) ) : ?>
			<?php echo wp_kses_post( do_shortcode( shortcode_unautop( wpautop( $drawer_content ) ) ) ); ?>
		<?php else : ?>
			<div class="drawer-default">
				<h2><?php esc_html_e( 'Beruang Budget', 'beruang-theme' ); ?></h2>
				<p><?php esc_html_e( 'Track money, transactions, and budgets. Per-user data with shortcodes and admin pages.', 'beruang-theme' ); ?></p>
				<?php if ( shortcode_exists( 'beruang_install_button' ) ) : ?>
					<?php echo do_shortcode( '[beruang_install_button]' ); ?>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</aside>

<header class="site-header">
	<div class="site-header-inner">
		<button class="site-hamburger" id="site-hamburger" aria-label="<?php esc_attr_e( 'Open menu', 'beruang-theme' ); ?>" aria-expanded="false" aria-controls="site-drawer">
			<?php beruang_theme_icon( 'hamburger', array( 'attrs' => array( 'aria-hidden' => 'true' ) ) ); ?>
		</button>

		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="site-logo-icon" width="28" height="28" />
		</a>

		<?php if ( is_user_logged_in() ) : ?>
			<div class="site-profile">
				<?php if ( ! empty( $account_url ) ) : ?>
					<a class="site-profile-avatar" href="<?php echo esc_url( $account_url ); ?>" aria-label="<?php esc_attr_e( 'Account page', 'beruang-theme' ); ?>">
						<?php beruang_theme_icon( 'profile', array( 'attrs' => array( 'aria-hidden' => 'true' ) ) ); ?>
					</a>
				<?php else : ?>
					<div class="site-profile-avatar" aria-hidden="true">
						<?php beruang_theme_icon( 'profile', array( 'attrs' => array( 'aria-hidden' => 'true' ) ) ); ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>

</header>
