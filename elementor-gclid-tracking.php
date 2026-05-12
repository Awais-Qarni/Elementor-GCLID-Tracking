<?php
/**
 * Plugin Name: Elementor GCLID Tracking
 * Description: Production-grade Google Click ID (GCLID) and UTM tracking for Elementor Pro Forms.
 * Plugin URI:  https://github.com/Awais-Qarni/Elementor-GCLID-Tracking.git
 * Version:     1.0.0
 * Author:      Muhammad Awais
 * Author URI:  mailto:reachoutawais@gmail.com
 * Text Domain: elementor-gclid-tracking
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'EGT_VERSION', '1.0.0' );
define( 'EGT_PLUGIN_FILE', __FILE__ );
define( 'EGT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'EGT_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Autoloader for EGT classes.
 */
spl_autoload_register( function ( $class ) {
	$prefix = 'EGT\\';
	$base_dir = EGT_PLUGIN_DIR . 'includes/';

	$len = strlen( $prefix );
	if ( strncmp( $prefix, $class, $len ) !== 0 ) {
		return;
	}

	$relative_class = substr( $class, $len );
	// Convert namespace to lowercase and replace underscores with hyphens
	$file_name = strtolower( str_replace( '_', '-', str_replace( '\\', '/', $relative_class ) ) );
	$file = $base_dir . 'class-' . $file_name . '.php';

	if ( file_exists( $file ) ) {
		require $file;
	}
} );

/**
 * Initialize the plugin.
 */
function egt_init() {
	\EGT\Plugin::get_instance();
}
add_action( 'plugins_loaded', 'egt_init' );
