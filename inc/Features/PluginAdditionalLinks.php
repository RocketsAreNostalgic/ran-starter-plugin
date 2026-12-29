<?php
/**
 * Add links to the active plugin entry in the WordPress admin plugins page.
 *
 * @package RanStarterPlugin
 */

declare(strict_types = 1);

namespace Ran\StarterPlugin\Features;

use Ran\StarterPlugin\Base\FeatureControllerAbstract;

/**
 * Modify the action and meta arrays for the plugin's entry in the admin plugins page.
 */
class PluginAdditionalLinks extends FeatureControllerAbstract {
	/**
	 * Register plugin-row filters using the current config contract.
	 */
	public function init(): PluginAdditionalLinks {
		$basename = (string) ( $this->config_array['Basename'] ?? '' );
		if ( '' !== $basename ) {
			add_filter( 'plugin_action_links_' . $basename, array( $this, 'plugin_action_links_callback' ) );
		}
		add_filter( 'plugin_row_meta', array( $this, 'plugin_meta_links_callback' ), 10, 2 );

		return $this;
	}

	/**
	 * Modifies the plugin action link array.
	 *
	 * @param array<mixed> $links Array of plugin action links.
	 * @return array<mixed> Modified array of plugin action links.
	 */
	public function plugin_action_links_callback( array $links ): array {
		$text_domain = (string) ( $this->config_array['TextDomain'] ?? '' );
		$settings    = admin_url( 'admin.php?page=' . rawurlencode( $text_domain ) );
		$links[]     = '<a href="' . esc_url( $settings ) . '">' . esc_html__( 'Settings', 'ran-starter-plugin' ) . '</a>';

		return $links;
	}

	/**
	 * Modifies plugin meta arrays.
	 *
	 * @param array<mixed> $plugin_meta Plugin meta information.
	 * @param string       $plugin_file Current plugin file.
	 * @return array<mixed> Modified plugin meta information.
	 */
	public function plugin_meta_links_callback( array $plugin_meta, string $plugin_file ): array {
		$basename = (string) ( $this->config_array['Basename'] ?? '' );
		if ( '' === $basename || false === stripos( $plugin_file, $basename ) ) {
			return $plugin_meta;
		}

		$plugin_meta[] = '<a href="' . esc_url( 'https://github.com/RocketsAreNostalgic/ran-starter-plugin' ) . '">' . esc_html__( 'Repository', 'ran-starter-plugin' ) . '</a>';

		return $plugin_meta;
	}
}
