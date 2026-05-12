<?php
namespace EGT;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Handles integration with Elementor Pro.
 */
class Elementor_Integration {

	private static $instance = null;

	/**
	 * Retrieve the singleton instance.
	 *
	 * @return Elementor_Integration
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		// Register the custom GCLID form field
		add_action( 'elementor_pro/forms/fields/register', [ $this, 'register_gclid_field' ] );
		
		// Register the frontend script properly on standard WP hook
		add_action( 'wp_enqueue_scripts', [ $this, 'register_frontend_scripts' ], 9 );
	}

	/**
	 * Register the custom GCLID form field.
	 *
	 * @param \ElementorPro\Modules\Forms\Registrars\Form_Fields_Registrar $form_fields_registrar
	 */
	public function register_gclid_field( $form_fields_registrar ) {
		// Ensure the class is loaded since it extends Elementor's base field class
		require_once EGT_PLUGIN_DIR . 'includes/class-field-gclid.php';
		
		$form_fields_registrar->register( new Field_Gclid() );
	}

	/**
	 * Register scripts so they can be enqueued conditionally later.
	 */
	public function register_frontend_scripts() {
		wp_register_script(
			'egt-frontend-tracking',
			EGT_PLUGIN_URL . 'assets/js/frontend-tracking.js',
			[], // No jQuery dependency required!
			EGT_VERSION,
			true // Load in footer
		);
	}
}
