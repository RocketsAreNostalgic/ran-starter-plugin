<?php
/**
 * Plugin configuration contract.
 *
 * @package RanStarterPlugin
 */

declare(strict_types = 1);

namespace Ran\StarterPlugin\Base;

/**
 * Exposes normalized plugin metadata and option storage identity.
 */
interface ConfigInterface {
	/**
	 * Return normalized plugin metadata derived from the main plugin file.
	 *
	 * @return array<string, mixed>
	 */
	public function get_config(): array;

	/**
	 * Return the WordPress option name used for starter plugin settings.
	 *
	 * @return string
	 */
	public function get_options_key(): string;
}
