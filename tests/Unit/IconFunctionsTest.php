<?php
/**
 * Tests for theme icon functions.
 *
 * @package BeruangBudgetTheme
 */

use WP_Mock\Tools\TestCase;
use function BeruangBudgetTheme\get_icons;
use function BeruangBudgetTheme\get_icon;

/**
 * @covers \BeruangBudgetTheme\get_icons
 * @covers \BeruangBudgetTheme\get_icon
 */
class IconFunctionsTest extends TestCase {

	public function setUp(): void {
		parent::setUp();
	}

	public function tearDown(): void {
		parent::tearDown();
	}

	public function test_get_icons_returns_array_with_required_icons() {
		$icons = get_icons();
		$this->assertIsArray( $icons );
		$this->assertArrayHasKey( 'close', $icons );
		$this->assertArrayHasKey( 'hamburger', $icons );
		$this->assertArrayHasKey( 'profile', $icons );
	}

	public function test_all_icons_contain_svg_tag() {
		foreach ( get_icons() as $name => $svg ) {
			$this->assertStringContainsString( '<svg', $svg, "Icon '{$name}' should contain an <svg> tag." );
		}
	}

	public function test_get_icon_returns_empty_string_for_unknown_icon() {
		$this->assertSame( '', get_icon( 'nonexistent' ) );
	}

	public function test_get_icon_returns_svg_for_known_icon() {
		$svg = get_icon( 'close' );
		$this->assertStringContainsString( '<svg', $svg );
		$this->assertStringContainsString( 'beruang-budget-theme-icon-close', $svg );
	}

	public function test_get_icon_with_custom_class() {
		$svg = get_icon( 'hamburger', array( 'class' => 'my-custom' ) );
		$this->assertStringContainsString( 'my-custom', $svg );
	}

	public function test_get_icon_with_custom_size() {
		$svg = get_icon( 'profile', array( 'size' => '48' ) );
		$this->assertStringContainsString( 'width="48"', $svg );
		$this->assertStringContainsString( 'height="48"', $svg );
	}

	public function test_get_icon_with_custom_attrs() {
		$svg = get_icon( 'close', array( 'attrs' => array( 'aria-label' => 'Test' ) ) );
		$this->assertStringContainsString( 'aria-label="Test"', $svg );
	}
}
