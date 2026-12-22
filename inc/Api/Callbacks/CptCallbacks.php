<?php
/**
 * Custom Post Types Callbacks.
 *
 * @package  RanPlugin
 */

declare(strict_types = 1);

namespace Ran\StarterPlugin\Api\Callbacks;

/**
 * Custom Post Types Callbacks.
 *
 * TODO add nonce verification. See TestimonialController for an example.
 */
class CptCallbacks {


	/**
	 * Create as many Custom Post Types as you want.
	 */
	public function cpt_section_manager(): void {
		echo 'Create as many Custom Post Types as you want.';
	}

	/**
	 * Sanitize the Custom Post Types.
	 *
	 * TODO add nonce verification. See TestimonialController for an example.
	 *
	 * @param  array<mixed> $input - the input array to sanitize.
	 *
	 * @return array<mixed> - The sanitized array.
	 */
	public function cpt_sanitize( array $input ): array {

		$output = get_option( 'ran_plugin_cpt' );
		$output = is_array( $output ) ? $output : array();

		//phpcs:disable WordPress.Security.NonceVerification.Missing
		if ( isset( $_POST['remove'] ) ) {
			if ( is_string( $_POST['remove'] ) ) {
				$remove_key = sanitize_text_field( stripslashes( $_POST['remove'] ) );
				unset( $output[ $remove_key ] );
			}
			return $output;
		}
		//phpcs:enable

		if ( count( $output ) == 0 ) {
			$output[ $input['post_type'] ] = $input;

			return $output;
		}

		foreach ( $output as $key => $value ) {
			if ( $input['post_type'] === $key ) {
				$output[ $key ] = $input;
			} else {
				$output[ $input['post_type'] ] = $input;
			}
		}

		return $output;
	}

	/**
	 * Create a new Custom Post Type.
	 *
	 * TODO add nonce verification. See TestimonialController for an example.
	 *
	 * @param mixed $args - Arguments create a CPT text field.
	 */
	public function text_field( mixed $args ): void {
		$name        = $args['label_for'];
		$option_name = $args['option_name'];
		$value       = '';
		//phpcs:disable WordPress.Security.NonceVerification.Missing
		if ( isset( $_POST['edit_post'] ) && is_string( $_POST['edit_post'] ) ) {
			$input     = get_option( $option_name );
			$edit_post = sanitize_text_field( stripslashes( $_POST['edit_post'] ) );
			$value     = isset( $input[ $edit_post ][ $name ] ) ? $input[ $edit_post ][ $name ] : '';
		}
		//phpcs:enable

		echo '<input type="text" class="regular-text" id="' . \esc_attr( $name ) . '" name="' . \esc_attr( $option_name ) . '[' . \esc_attr( $name ) . ']" value="' . \esc_attr( $value ) . '" placeholder="' . \esc_attr( $args['placeholder'] ) . '" required>';
	}

	/**
	 * Create checkbox field.
	 *
	 * TODO Add nonce verification. See TestimonialController for an example.
	 *
	 * @param array{label_for:string,class:string,option_name:string} $args Checkbox field metadata from setFields().
	 */
	public function checkbox_field( array $args ): void {
		$name        = $args['label_for'];
		$classes     = $args['class'];
		$option_name = $args['option_name'];
		$checked     = false;
		//phpcs:disable WordPress.Security.NonceVerification.Missing
		if ( isset( $_POST['edit_post'] ) && is_string( $_POST['edit_post'] ) ) {
			$checkbox  = get_option( $option_name );
			$edit_post = sanitize_text_field( stripslashes( $_POST['edit_post'] ) );
			$checked = isset( $checkbox[ $edit_post ][ $name ] ) ?: false; //phpcs:ignore
		}
		// phpcs:enable

		echo '<div class="' . \esc_attr( $classes ) . '"><input type="checkbox" id="' . \esc_attr( $name ) . '" name="' . \esc_attr( $option_name ) . '[' . \esc_attr( $name ) . ']" value="1" class="" ' . ( $checked ? 'checked' : '' ) . '><label for="' . \esc_attr( $name ) . '"><div></div></label></div>';
	}
}
