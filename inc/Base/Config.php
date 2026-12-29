<?php
/**
 * The plugin configuration container.
 *
 * @package RanStarterPlugin
 */

declare(strict_types = 1);

namespace Ran\StarterPlugin\Base;

use LogicException;

/**
 * Collates normalized plugin metadata from the main WordPress plugin header.
 */
final class Config implements ConfigInterface {
	/**
	 * The plugin-wide configuration instance.
	 *
	 * @var self|null
	 */
	private static ?self $instance = null;

	/**
	 * Normalized plugin metadata.
	 *
	 * @var array<string, mixed>
	 */
	private array $config = array();

	/**
	 * WordPress option key derived from the plugin slug.
	 *
	 * @var string
	 */
	private string $options_key = '';

	/**
	 * Optionally hydrate configuration from the main plugin file.
	 *
	 * @param string|null $plugin_file Absolute path to the plugin's main file.
	 */
	public function __construct( ?string $plugin_file = null ) {
		if ( null !== $plugin_file ) {
			$this->hydrate_from_plugin( $plugin_file );
		}
	}

	/**
	 * Initialize the configuration from the plugin's main file.
	 *
	 * @param string $plugin_file Absolute path to the plugin's main file.
	 * @return self
	 */
	public static function init( string $plugin_file ): self {
		if ( null === self::$instance ) {
			self::$instance = new self( $plugin_file );
		}

		return self::$instance;
	}

	/**
	 * Return the initialized plugin-wide configuration.
	 *
	 * @return self
	 * @throws LogicException When the configuration has not been initialized.
	 */
	public static function get_instance(): self {
		if ( null === self::$instance ) {
			throw new LogicException( 'RAN Starter Plugin configuration has not been initialized.' );
		}

		return self::$instance;
	}

	/**
	 * Reset the plugin-wide configuration singleton.
	 */
	public static function reset(): void {
		self::$instance = null;
	}

	/**
	 * Return normalized plugin metadata.
	 *
	 * @return array<string, mixed>
	 */
	public function get_config(): array {
		return $this->config;
	}

	/**
	 * Return the WordPress option name used for starter plugin settings.
	 *
	 * @return string
	 */
	public function get_options_key(): string {
		if ( '' !== $this->options_key ) {
			return $this->options_key;
		}

		$raw = (string) ( $this->config['Slug'] ?? $this->config['TextDomain'] ?? 'ran-starter-plugin' );
		$key = sanitize_key( '' !== $raw ? $raw : 'ran-starter-plugin' );

		return '' !== $key ? $key : 'ran-starter-plugin';
	}

	/**
	 * Return the legacy plugin data shape used by the starter scaffolding.
	 *
	 * @return array<string, mixed>
	 */
	public function get_plugin_config(): array {
		$config                 = $this->get_config();
		$config['PluginOption'] = $this->get_options_key();

		return $config;
	}

	/**
	 * Populate normalized plugin metadata from the WordPress plugin header.
	 *
	 * @param string $plugin_file Absolute path to the plugin's main file.
	 */
	private function hydrate_from_plugin( string $plugin_file ): void {
		if ( ! function_exists( 'get_plugin_data' ) && defined( 'ABSPATH' ) ) {
			$plugin_api = trailingslashit( ABSPATH ) . 'wp-admin/includes/plugin.php';
			if ( file_exists( $plugin_api ) ) {
				require_once $plugin_api;
			}
		}

		$headers     = function_exists( 'get_plugin_data' ) ? get_plugin_data( $plugin_file, false, false ) : array();
		$name        = is_string( $headers['Name'] ?? null ) ? $headers['Name'] : '';
		$version     = is_string( $headers['Version'] ?? null ) ? $headers['Version'] : '';
		$text_domain = is_string( $headers['TextDomain'] ?? null ) ? $headers['TextDomain'] : '';

		$slug_source = '' !== $text_domain ? $text_domain : ( '' !== $name ? $name : 'ran-starter-plugin' );
		$slug        = sanitize_key( $slug_source );
		$options_key = '' !== $slug ? $slug : 'ran-starter-plugin';

		$this->options_key = $options_key;
		$this->config      = array(
			'Name'       => $name,
			'Version'    => $version,
			'TextDomain' => $text_domain,
			'Slug'       => $options_key,
			'PATH'       => trailingslashit( plugin_dir_path( $plugin_file ) ),
			'URL'        => trailingslashit( plugin_dir_url( $plugin_file ) ),
			'Basename'   => plugin_basename( $plugin_file ),
			'RAN'        => array(
				'AppOption' => $options_key,
			),
		);
	}
}
