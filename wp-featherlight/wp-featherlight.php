<?php
/**
 * Plugin Name:  WP Featherlight
 * Plugin URI:   https://github.com/Azragh/ntd-featherlight
 * Description:  An ultra lightweight jQuery lightbox for WordPress images and galleries. (NTD fork with PHP 8.2+ fixes)
 * Version:      1.3.10
 * Author:       Cipher / Daniel Geiser (NTD fork)
 * Author URI:   https://www.new-time.ch/
 * License:      GPL-2.0+
 * License URI:  https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:  wp-featherlight
 * Domain Path:  /languages
 * Update URI:   https://github.com/Azragh/ntd-featherlight
 *
 * @package   WPFeatherlight
 * @copyright Copyright (c) 2018, Cipher Development
 * @license   GPL-2.0+
 * @since     0.1.0
 */

defined( 'WPINC' ) || die;

// Load the main plugin class.
require_once plugin_dir_path( __FILE__ ) . 'includes/class-plugin.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/constants.php';

add_action( 'plugins_loaded', array( wp_featherlight(), 'run' ) );
/**
 * Allow themes and plugins to access WP_Featherlight methods and properties.
 *
 * Because we aren't using a singleton pattern for our main plugin class, we
 * need to make sure it's only instantiated once in our helper function.
 * If you need to access methods inside the plugin classes, use this function.
 *
 * Example:
 *
 * <?php wp_featherlight()->scripts; ?>
 *
 * @since  0.1.0
 * @access public
 * @uses   WP_Featherlight
 * @return object WP_Featherlight A single instance of the main plugin class.
 */
function wp_featherlight() {
	static $plugin;
	if ( null === $plugin ) {
		$plugin = new WP_Featherlight( array( 'file' => __FILE__ ) );
	}
	return $plugin;
}

/**
 * Register an activation hook to run all necessary plugin setup procedures.
 *
 * @since  0.1.0
 * @access public
 * @return void
 */
register_activation_hook( __FILE__, array( wp_featherlight(), 'activate' ) );

/**
 * Check the releases of the NTD fork on GitHub for updates (Plugin Update Checker).
 *
 * Built on init: its update cron makes WordPress ask all plugins for their cron
 * schedules, and plugins like WooCommerce translate those names. Translations must
 * not load before init (notice since WordPress 6.7).
 *
 * @since  1.3.9
 * @access public
 * @return void
 */
function wp_featherlight_update_checker() {
	if ( ! file_exists( __DIR__ . '/lib/plugin-update-checker/plugin-update-checker.php' ) ) {
		return;
	}
	require_once __DIR__ . '/lib/plugin-update-checker/plugin-update-checker.php';
	// -> a bundled library with another major version must not break the site
	if ( ! class_exists( '\\YahnisElsts\\PluginUpdateChecker\\v5\\PucFactory' ) ) {
		return;
	}

	$update_checker = \YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
		'https://github.com/Azragh/ntd-featherlight',
		__FILE__,
		'wp-featherlight'
	);
	// -> default branch of the fork
	$update_checker->setBranch( 'main' );
	// -> install the release asset (wp-featherlight.zip, built by .github/workflows/release.yml)
	$update_checker->getVcsApi()->enableReleaseAssets();
}
add_action( 'init', 'wp_featherlight_update_checker' );
