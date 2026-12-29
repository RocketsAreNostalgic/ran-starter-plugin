<?php
/**
 * Plugin Name: RAN Starter Plugin
 * Plugin URI: https://github.com/RocketsAreNostalgic/ran-starter-plugin
 * Description: A modern WordPress plugin starter with optional feature scaffolding.
 * x-release-please-start-version
 * Version: 0.2.0
 * x-release-please-end
 * Requires at least: 7.0
 * Requires PHP: 8.4
 * Author: Rockets Are Nostalgic
 * Author URI: https://github.com/RocketsAreNostalgic
 * License: MIT
 * Text Domain: ran-starter-plugin
 * Domain Path: /languages
 * Update URI: https://github.com/RocketsAreNostalgic/ran-starter-plugin
 *
 * @package  RanStarterPlugin
 */

declare(strict_types = 1);

namespace Ran\StarterPlugin;

// Silence is golden.
defined( 'ABSPATH' ) || exit;

use Ran\StarterPlugin\Base\Activate;
use Ran\StarterPlugin\Base\Bootstrap;
use Ran\StarterPlugin\Base\Config;
use Ran\StarterPlugin\Base\Deactivate;

/**
 * Load Composer's autoloader when present; otherwise register a lightweight
 * PSR-4 autoloader for the plugin's own classes so both release archives and
 * raw branch checkouts activate cleanly without a bundled vendor/ directory.
 */
function register_autoloader(): void {
	if ( file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
		require_once __DIR__ . '/vendor/autoload.php';
		return;
	}

	spl_autoload_register(
		static function ( string $class_name ): void {
			$prefix = __NAMESPACE__ . '\\';
			if ( ! str_starts_with( $class_name, $prefix ) ) {
				return;
			}

			$relative_class = substr( $class_name, strlen( $prefix ) );
			$file           = __DIR__ . '/inc/' . str_replace( '\\', '/', $relative_class ) . '.php';
			if ( is_file( $file ) ) {
				require_once $file;
			}
		}
	);
}
register_autoloader();

/**
 * Bootstrap our plugin after WordPress has loaded pluggable functions.
 *
 * Other hooks include:
 * - 'init' - for loading text domains
 * - 'wp_enqueue_scripts' - for enqueuing assets
 * - 'admin_enqueue_scripts' - for enqueuing admin assets
 */
add_action(
	'plugins_loaded',
	static function (): void {
		Config::init( __FILE__ );
		$bootstrap = new Bootstrap( Config::get_instance() );
		$bootstrap->init();
	},
	20
);

/**
 * Plugin Activation hook.
 *
 * @since 0.0.1
 */
function activate_plugin(): void {
	Activate::activate( Config::init( __FILE__ ) );
}
register_activation_hook( __FILE__, __NAMESPACE__ . '\activate_plugin' );

/**
 * Plugin Deactivation hook.
 *
 * @since 0.0.1
 */
function deactivate_plugin(): void {
	Deactivate::deactivate();
}
register_deactivation_hook( __FILE__, __NAMESPACE__ . '\deactivate_plugin' );
