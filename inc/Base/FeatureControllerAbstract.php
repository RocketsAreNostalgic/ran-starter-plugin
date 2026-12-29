<?php
/**
 * Base class for optional feature controllers.
 *
 * @package RanStarterPlugin
 */

declare(strict_types = 1);

namespace Ran\StarterPlugin\Base;

/**
 * Provides shared configuration access and feature-toggle checks for starter features.
 */
abstract class FeatureControllerAbstract {
	/**
	 * Plugin configuration object.
	 *
	 * @var ConfigInterface
	 */
	protected ConfigInterface $config;

	/**
	 * Normalized plugin configuration values.
	 *
	 * @var array<string, mixed>
	 */
	protected array $config_array = array();

	/**
	 * Initialize the feature controller with plugin configuration.
	 *
	 * @param ConfigInterface $config Plugin configuration instance.
	 */
	public function __construct( ConfigInterface $config ) {
		$this->config       = $config;
		$this->config_array = $config->get_config();
	}

	/**
	 * Register the feature with WordPress.
	 *
	 * @return self|false Active controller instance, or false when disabled.
	 */
	abstract public function init(): self|false;

	/**
	 * Return whether a feature toggle is enabled in the plugin option record.
	 *
	 * @param string $key         Feature option key.
	 * @param string $option_name Optional explicit WordPress option name.
	 * @return bool
	 */
	protected function is_activated( string $key, string $option_name = '' ): bool {
		if ( '' === $option_name ) {
			$option_name = $this->config->get_options_key();
		}

		$option = get_option( $option_name, array() );

		return is_array( $option ) && ! empty( $option[ $key ] );
	}
}
