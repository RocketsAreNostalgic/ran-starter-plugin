<?php
/**
 * RAN Starter Plugin: Deactivate
 *
 * @package RanStarterPlugin
 */

declare(strict_types = 1);

namespace Ran\StarterPlugin\Base;

/**
 * Handles plugin deactivation tasks.
 */
class Deactivate {
	/**
	 * Deactivation method called by WordPress register_deactivation_hook when the plugin is deactivated.
	 */
	public static function deactivate(): void {
		flush_rewrite_rules();
	}
}
