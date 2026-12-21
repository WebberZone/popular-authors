<?php
/**
 * Helper functions.
 *
 * @package WebberZone\Popular_Authors\Util
 */

namespace WebberZone\Popular_Authors\Util;

if ( ! defined( 'WPINC' ) ) {
	exit;
}

/**
 * Helpers class.
 *
 * @since 1.5.2
 */
class Helpers {

	/**
	 * Sanitize args.
	 *
	 * @since 1.5.2
	 *
	 * @param array $args Array of arguments.
	 * @return array Sanitized array of arguments.
	 */
	public static function sanitize_args( $args ): array {
		foreach ( $args as $key => $value ) {
			if ( is_string( $value ) ) {
				switch ( $key ) {
					case 'class':
					case 'className':
					case 'extra_class':
					case 'instance_id':
						$classes           = explode( ' ', $value );
						$sanitized_classes = array_map( 'sanitize_html_class', $classes );
						$args[ $key ]      = implode( ' ', $sanitized_classes );
						break;
					default:
						$args[ $key ] = wp_kses_post( $value );
						break;
				}
			}
		}
		return $args;
	}
}
