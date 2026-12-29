<?php
/**
 * Plugin dashboard.
 *
 * @package  RanPlugin
 */

declare(strict_types = 1);

namespace Ran\StarterPlugin\Features\Pages;

use Ran\StarterPlugin\Api\Callbacks\AdminCallbacks;
use Ran\StarterPlugin\Api\Callbacks\ManagerCallbacks;
use Ran\StarterPlugin\Base\FeatureControllerAbstract;
use Ran\StarterPlugin\Base\SettingsApi;

/**
 * Create plugin dashboard.
 *
 * @package RanStarterPlugin
 */
class Dashboard extends FeatureControllerAbstract {
	/**
	 * Instance of our Settings API (WIP).
	 *
	 * @var SettingsApi
	 */
	public SettingsApi $settings;

	/**
	 * Instance of our AdminCallbacks.
	 *
	 * @var AdminCallbacks
	 */
	public AdminCallbacks $callbacks;

	/**
	 * Instance of our ManagerCallbacks.
	 *
	 * @var ManagerCallbacks
	 */
	public ManagerCallbacks $callbacks_mngr;

	/**
	 * Array of admin menu items.
	 *
	 * @var array<mixed>
	 */
	public array $wp_admin_sidebar_menu_item = array();

	/**
	 * Our registration function to add action hooks to WP.
	 */
	public function init(): Dashboard {
		$this->settings       = new SettingsApi();
		$this->callbacks      = new AdminCallbacks( $this->config );
		$this->callbacks_mngr = new ManagerCallbacks();

		$this->create_wp_admin_sidebar_menu_item();
		$this->set_dashboard_settings();
		$this->set_dashboard_sections();
		$this->set_dashboard_fields();

		$this->settings->add_wp_admin_pages( $this->wp_admin_sidebar_menu_item )->with_subpages( 'Dashboard' )->init();

		return $this;
	}

	/**
	 * Create the admin menu sidebar item.
	 */
	public function create_wp_admin_sidebar_menu_item(): void {
		$this->wp_admin_sidebar_menu_item = array(
			array(
				'page_title' => $this->config_array['Name'],
				'menu_title' => $this->config_array['Name'],
				'capability' => 'manage_options',
				'menu_slug'  => $this->config_array['TextDomain'],
				'callback'   => array( $this->callbacks, 'admin_dashboard' ),
				'icon_url'   => 'dashicons-store',
				'position'   => 110,
			),
		);
	}

	/**
	 * Set the dashboard settings for the plugin.
	 */
	public function set_dashboard_settings(): void {
		$args = array(
			array(
				'option_group' => 'ran_plugin_settings',
				'option_name'  => 'ran_plugin',
				'callback'     => array( $this->callbacks_mngr, 'checkbox_sanitize' ),
			),
		);

		$this->settings->set_settings( $args );
	}

	/**
	 * Set the dashboard sections for the plugin.
	 */
	public function set_dashboard_sections(): void {
		$args = array(
			array(
				'id'       => 'ran_admin_index',
				'title'    => 'Settings Manager',
				'callback' => array( $this->callbacks_mngr, 'admin_section_manager' ),
				'page'     => 'ran_plugin',
			),
		);

		$this->settings->set_sections( $args );
	}

	/**
	 * Set the dashboard fields for the plugin.
	 */
	public function set_dashboard_fields(): void {
		$this->settings->set_fields( array() );
	}
}
