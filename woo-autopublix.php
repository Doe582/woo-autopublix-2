<?php
/**
 * Plugin Name:       Woo Autopublix
 * Plugin URI:        https://autopublix.com
 * Description:       A native WordPress automation tool with a premium React-like UI.
 * Version:           1.0.0
 * Author:            Autopublix Team
 * Text Domain:       woo-autopublix
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * The code that runs during plugin activation.
 */
function activate_woo_autopublix() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-woo-autopublix-activator.php';
	Woo_Autopublix_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_woo_autopublix() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-woo-autopublix-deactivator.php';
	Woo_Autopublix_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_woo_autopublix' );
register_deactivation_hook( __FILE__, 'deactivate_woo_autopublix' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-woo-autopublix-core.php';

/**
 * Begins execution of the plugin.
 */
function run_woo_autopublix() {
	$plugin = new Woo_Autopublix_Core();
	$plugin->run();
}

run_woo_autopublix();
