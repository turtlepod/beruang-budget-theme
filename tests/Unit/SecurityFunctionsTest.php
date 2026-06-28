<?php
/**
 * Tests for security-critical utility functions.
 *
 * @package BeruangBudgetTheme
 */

use WP_Mock\Tools\TestCase;
use function BeruangBudgetTheme\sanitize_csv_cell;
use function BeruangBudgetTheme\get_beruang_db_class;
use function BeruangBudgetTheme\settings_sanitize;

/**
 * @covers \BeruangBudgetTheme\sanitize_csv_cell
 * @covers \BeruangBudgetTheme\get_beruang_db_class
 * @covers \BeruangBudgetTheme\settings_sanitize
 */
class SecurityFunctionsTest extends TestCase {

	public function setUp(): void {
		parent::setUp();
	}

	public function tearDown(): void {
		parent::tearDown();
	}

	// ── sanitize_csv_cell() ──────────────────────────────────────────────────

	public function test_sanitize_csv_cell_returns_empty_string_for_empty_value(): void {
		$this->assertSame( '', sanitize_csv_cell( '' ) );
	}

	public function test_sanitize_csv_cell_prefixes_equals_formula(): void {
		$this->assertSame( "'=SUM(A1:A10)", sanitize_csv_cell( '=SUM(A1:A10)' ) );
	}

	public function test_sanitize_csv_cell_prefixes_plus_formula(): void {
		$this->assertSame( "'+cmd|whoami", sanitize_csv_cell( '+cmd|whoami' ) );
	}

	public function test_sanitize_csv_cell_prefixes_minus_formula(): void {
		$this->assertSame( "'-2+3", sanitize_csv_cell( '-2+3' ) );
	}

	public function test_sanitize_csv_cell_prefixes_at_formula(): void {
		$this->assertSame( "'@SUM(1+1)", sanitize_csv_cell( '@SUM(1+1)' ) );
	}

	public function test_sanitize_csv_cell_does_not_alter_normal_text(): void {
		$this->assertSame( 'Normal transaction description', sanitize_csv_cell( 'Normal transaction description' ) );
	}

	public function test_sanitize_csv_cell_does_not_alter_midstring_special_chars(): void {
		// Formula chars mid-string are not dangerous — only when leading.
		$this->assertSame( 'Price: 100=IDR', sanitize_csv_cell( 'Price: 100=IDR' ) );
	}

	public function test_sanitize_csv_cell_casts_integer_to_string(): void {
		$this->assertSame( '12345', sanitize_csv_cell( 12345 ) );
	}

	public function test_sanitize_csv_cell_casts_null_to_empty_string(): void {
		$this->assertSame( '', sanitize_csv_cell( null ) );
	}

	// ── get_beruang_db_class() ───────────────────────────────────────────────

	public function test_get_beruang_db_class_returns_empty_when_no_plugin_class_exists(): void {
		// Neither BeruangBudget\DB nor Beruang\DB exist in the unit-test environment.
		$this->assertSame( '', get_beruang_db_class() );
	}

	// ── settings_sanitize() ─────────────────────────────────────────────────

	public function test_settings_sanitize_returns_defaults_for_empty_input(): void {
		// wp_kses_post is only called when drawer_content key is set — not for empty/default.
		WP_Mock::userFunction( 'wp_kses_post', [
			'return' => '',
			'times'  => 0,
		] );

		$result = settings_sanitize( array() );

		$this->assertIsArray( $result );
		$this->assertSame( '', $result['drawer_content'] );
		$this->assertSame( 0, $result['account_page_id'] );
		$this->assertSame( 0, $result['disable_admin_bar'] );
	}

	public function test_settings_sanitize_passes_drawer_content_through_kses_post(): void {
		WP_Mock::userFunction( 'wp_kses_post', [
			'args'   => [ '<p>Hello</p><script>alert(1)</script>' ],
			'return' => '<p>Hello</p>',
			'times'  => 1,
		] );

		$result = settings_sanitize( array(
			'drawer_content' => '<p>Hello</p><script>alert(1)</script>',
		) );

		$this->assertSame( '<p>Hello</p>', $result['drawer_content'] );
	}

	public function test_settings_sanitize_casts_page_id_to_absint(): void {
		WP_Mock::userFunction( 'wp_kses_post', [ 'return' => '' ] );

		$result = settings_sanitize( array( 'account_page_id' => '-42' ) );

		$this->assertSame( 42, $result['account_page_id'] );
	}

	public function test_settings_sanitize_normalises_truthy_disable_admin_bar(): void {
		WP_Mock::userFunction( 'wp_kses_post', [ 'return' => '' ] );

		$result = settings_sanitize( array( 'disable_admin_bar' => '1' ) );

		$this->assertSame( 1, $result['disable_admin_bar'] );
	}

	public function test_settings_sanitize_normalises_falsy_disable_admin_bar(): void {
		WP_Mock::userFunction( 'wp_kses_post', [ 'return' => '' ] );

		$result = settings_sanitize( array( 'disable_admin_bar' => '' ) );

		$this->assertSame( 0, $result['disable_admin_bar'] );
	}

	public function test_settings_sanitize_handles_non_array_input(): void {
		WP_Mock::userFunction( 'wp_kses_post', [ 'return' => '' ] );

		$result = settings_sanitize( 'not-an-array' );

		$this->assertSame( '', $result['drawer_content'] );
		$this->assertSame( 0, $result['account_page_id'] );
		$this->assertSame( 0, $result['disable_admin_bar'] );
	}
}
