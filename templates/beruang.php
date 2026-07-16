<?php
/**
 * Template Name: Beruang Budget Theme
 * Template Post Type: page
 *
 * @package BeruangBudgetTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$tabs = array();

if ( is_user_logged_in() ) {
	$tabs = apply_filters(
		'beruang_budget_theme_tabs',
		array(
			array(
				'id'        => 'form',
				'label'     => __( 'Form', 'beruang-budget-theme' ),
				'shortcode' => '[beruang-form]',
			),
			array(
				'id'        => 'list',
				'label'     => __( 'List', 'beruang-budget-theme' ),
				'shortcode' => '[beruang-list]',
			),
			array(
				'id'        => 'budget',
				'label'     => __( 'Budget', 'beruang-budget-theme' ),
				'shortcode' => '[beruang-budget]',
			),
			array(
				'id'        => 'graph',
				'label'     => __( 'Graph', 'beruang-budget-theme' ),
				'shortcode' => '[beruang-graph]',
			),
			array(
				'id'        => 'wallet',
				'label'     => __( 'Wallet', 'beruang-budget-theme' ),
				'shortcode' => '[beruang-wallet]',
			),
		)
	);

	$tabs = is_array( $tabs ) ? array_values( $tabs ) : array();
}
?>

<?php if ( is_user_logged_in() ) : ?>
	<nav class="site-nav beruang-tabs-nav" data-tabs-nav="beruang" aria-label="<?php esc_attr_e( 'Beruang sections', 'beruang-budget-theme' ); ?>">
		<ul role="tablist" aria-label="<?php esc_attr_e( 'Beruang tabs', 'beruang-budget-theme' ); ?>">
			<?php foreach ( $tabs as $index => $tab ) : ?>
				<li>
					<button
						type="button"
						class="beruang-tab<?php echo esc_attr( 0 === $index ? ' is-active' : '' ); ?>"
						id="beruang-tab-<?php echo esc_attr( $tab['id'] ); ?>"
						data-tab="<?php echo esc_attr( $tab['id'] ); ?>"
						role="tab"
						aria-controls="beruang-panel-<?php echo esc_attr( $tab['id'] ); ?>"
						aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
						tabindex="<?php echo 0 === $index ? '0' : '-1'; ?>"
					>
						<?php echo esc_html( $tab['label'] ); ?>
					</button>
				</li>
			<?php endforeach; ?>
		</ul>
		<span class="beruang-tab-indicator" aria-hidden="true"></span>
	</nav>
<?php endif; ?>

<main id="primary" class="site-main">
	<?php if ( is_user_logged_in() ) : ?>
		<div class="beruang-tabs-content" data-tabs-content="beruang" data-swipe-tabs="true">
			<div class="beruang-tabs-strip">
			<?php foreach ( $tabs as $index => $tab ) : ?>
				<section
					class="beruang-tab-panel<?php echo esc_attr( 0 === $index ? ' is-active' : '' ); ?>"
					id="beruang-panel-<?php echo esc_attr( $tab['id'] ); ?>"
					data-panel="<?php echo esc_attr( $tab['id'] ); ?>"
					role="tabpanel"
					aria-labelledby="beruang-tab-<?php echo esc_attr( $tab['id'] ); ?>"
					aria-hidden="<?php echo 0 === $index ? 'false' : 'true'; ?>"
				>
					<?php // @nofix intentional no escaping. ?>
					<?php echo do_shortcode( $tab['shortcode'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</section>
			<?php endforeach; ?>
			</div>
		</div>
	<?php else : ?>
		<?php
		$has_content = false;
		while ( have_posts() ) :
			the_post();
			$content = get_the_content();
			if ( ! empty( trim( wp_strip_all_tags( $content, true ) ) ) ) {
				$has_content = true;
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<div class="entry-content">
						<?php the_content(); ?>
					</div>
				</article>
				<?php
			}
		endwhile;

		if ( ! $has_content ) :
				$heading              = __( 'Beruang Budget', 'beruang-budget-theme' );
				$desc                 = __( 'Track your money, transactions, and budgets. Please log in to get started.', 'beruang-budget-theme' );
				$login_url            = wp_login_url( get_permalink() );
				$login_redirect_url   = get_permalink();
				include get_template_directory() . '/templates/partials/login-prompt.php';
			endif;
		?>
	<?php endif; ?>
</main>

<?php
get_footer();
