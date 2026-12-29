<?php
/**
 * RAN Starter Plugin: Activate
 *
 * @package RanStarterPlugin
 */

declare(strict_types = 1);

namespace Ran\StarterPlugin\Base;

/**
 * Handles plugin activation tasks.
 */
class Activate {
	/**
	 * Static activation method called by WordPress register_activation_hook when the plugin is activated.
	 *
	 * @param ConfigInterface $config An instance of the plugin configuration.
	 */
	public static function activate( ConfigInterface $config ): void {
		$plugin_data = $config->get_config();
		$option_data = array( 'Version' => (string) ( $plugin_data['Version'] ?? '' ) );
		$option_name = $config->get_options_key();

		flush_rewrite_rules();

		if ( ! get_option( $option_name ) ) {
			update_option( $option_name, $option_data );
		}
	}
}
