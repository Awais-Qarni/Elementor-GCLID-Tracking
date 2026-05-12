<?php
namespace EGT;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Main Plugin Class.
 *
 * Implements the singleton pattern to ensure only one instance exists.
 */
class Plugin {

	private static $instance = null;

	/**
	 * Retrieve the main instance of the plugin.
	 *
	 * @return Plugin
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
		// Initialize the Elementor integration directly.
		// The elementor_pro/forms/fields/register hook will fire at the correct time.
		$this->init_elementor_integration();
	}

	/**
	 * Initialize Elementor Integration.
	 */
	public function init_elementor_integration() {
		Elementor_Integration::get_instance();
	}
}
