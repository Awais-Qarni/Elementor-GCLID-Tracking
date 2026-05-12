<?php
namespace EGT;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

use \ElementorPro\Modules\Forms\Fields\Field_Base;

/**
 * Custom Elementor Form Field for GCLID and Tracking Parameters.
 */
class Field_Gclid extends Field_Base {

	/**
	 * Get field type.
	 *
	 * @return string
	 */
	public function get_type() {
		return 'gclid';
	}

	/**
	 * Get field name in the editor.
	 *
	 * @return string
	 */
	public function get_name() {
		return esc_html__( 'Tracking Param (GCLID, UTM, etc.)', 'elementor-gclid-tracking' );
	}

	/**
	 * Render the field on the frontend.
	 *
	 * @param array $item
	 * @param int $item_index
	 * @param \ElementorPro\Modules\Forms\Classes\Form_Record $form
	 */
	public function render( $item, $item_index, $form ) {
		// Conditionally load the tracking script ONLY when this field is rendered.
		wp_enqueue_script( 'egt-frontend-tracking' );

		$name = $form->get_attribute_name( $item );
		$id = $form->get_attribute_id( $item );

		// Attempt to guess the parameter based on the custom ID or name the user set.
		// Defaults to gclid if no match is found.
		$param_type = 'gclid';
		if ( isset( $item['custom_id'] ) ) {
			$custom_id = strtolower( $item['custom_id'] );
			$supported_params = [ 'fbclid', 'msclkid', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'gclid' ];
			
			foreach ( $supported_params as $param ) {
				if ( strpos( $custom_id, $param ) !== false ) {
					$param_type = $param;
					break;
				}
			}
		}

		// Inline CSS to hide the Elementor field wrapper
		echo '<style>.elementor-field-type-gclid { display: none !important; }</style>';
		
		// Hardcode the input to ensure it is always type="hidden"
		echo '<input type="hidden" class="elementor-field egt-tracking-field" name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '" data-tracking-param="' . esc_attr( $param_type ) . '" value="">';
	}
}
