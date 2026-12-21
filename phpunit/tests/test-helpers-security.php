<?php
/**
 * Security regression tests for argument sanitization.
 *
 * @package Popular_Authors
 */

use WebberZone\Popular_Authors\Util\Helpers;

/**
 * @group security
 */
class Test_Popular_Authors_Helpers_Security extends WP_UnitTestCase {

	/**
	 * List wrapper HTML cannot carry script, while safe markup survives.
	 *
	 * @since 1.5.2
	 */
	public function test_wrapper_html_is_sanitized() {
		$args = Helpers::sanitize_args(
			array(
				'before_list'      => '<img class=authors src=x onerror=alert(1)>',
				'after_list'       => '<script>alert(2)</script></ul>',
				'before_list_item' => '<li onclick=alert(3)>',
				'after_list_item'  => '</li><svg onload=alert(4)>',
				'extra_class'      => 'ok" onmouseover="alert(5)',
			)
		);

		$joined = implode( '', $args );

		$this->assertStringNotContainsString( 'onerror', $joined );
		$this->assertStringNotContainsString( '<script', $joined );
		$this->assertStringNotContainsString( 'onclick', $joined );
		$this->assertStringNotContainsString( 'onload', $joined );
		$this->assertStringNotContainsString( '"', $args['extra_class'] );
		$this->assertSame( '<ul class="x">', Helpers::sanitize_args( array( 'before_list' => '<ul class="x">' ) )['before_list'] );
	}
}
