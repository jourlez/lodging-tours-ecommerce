<?php
/**
 * Plugin Name: WordPress Experience & Itinerary Management Plugin Suite
 * Plugin URI:  https://your-company.com/plugins/experience-plugin
 * Description: Comprehensive WordPress plugin suite for managing end-to-end guest experiences: enrollment, lodging, activities, sessions, transport, payments, and consolidated itineraries with WooCommerce integration.
 * Version:     1.2.0
 * Author:      Your Company
 * Author URI:  https://your-company.com/
 * License:     GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: experience-plugin
 * Domain Path: /languages
 * Requires at least: 6.4
 * Tested up to: 6.4
 * Requires PHP: 8.1
 * WC requires at least: 8.0
 * WC tested up to: 8.0
 * Network: true
 *
 * WordPress Experience & Itinerary Management Plugin Suite
 * Copyright (C) 2025 Your Company
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License along
 * with this program; if not, write to the Free Software Foundation, Inc.,
 * 51 Franklin Street, Fifth Floor, Boston, MA 02110-1301 USA.
 *
 * @package Experience_Plugin
 * @version 1.2.0
 * @author  Your Company
 * @license GPL-2.0-or-later
 * @link    https://your-company.com/
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Plugin constants
define( 'EXPERIENCE_PLUGIN_VERSION', '1.2.0' );
define( 'EXPERIENCE_PLUGIN_FILE', __FILE__ );
define( 'EXPERIENCE_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'EXPERIENCE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'EXPERIENCE_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
define( 'EXPERIENCE_PLUGIN_TEXT_DOMAIN', 'experience-plugin' );

/**
 * Main Experience Plugin Class
 *
 * This class serves as the main entry point for the plugin and handles
 * initialization, dependency checking, and core functionality setup.
 */
class Experience_Plugin {

	/**
	 * Plugin instance
	 *
	 * @var Experience_Plugin
	 */
	private static $instance = null;

	/**
	 * Minimum WordPress version required
	 *
	 * @var string
	 */
	const MIN_WP_VERSION = '6.4';

	/**
	 * Minimum WooCommerce version required
	 *
	 * @var string
	 */
	const MIN_WC_VERSION = '8.0';

	/**
	 * Minimum PHP version required
	 *
	 * @var string
	 */
	const MIN_PHP_VERSION = '8.1';

	/**
	 * Get plugin instance
	 *
	 * @return Experience_Plugin
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor
	 *
	 * Private constructor to enforce singleton pattern.
	 */
	private function __construct() {
		// Hook into WordPress initialization
		add_action( 'init', array( $this, 'init' ) );
		
		// Plugin activation and deactivation hooks
		register_activation_hook( EXPERIENCE_PLUGIN_FILE, array( $this, 'activate' ) );
		register_deactivation_hook( EXPERIENCE_PLUGIN_FILE, array( $this, 'deactivate' ) );
		
		// Load plugin text domain for internationalization
		add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );
		
		// Check for plugin dependencies
		add_action( 'admin_init', array( $this, 'check_dependencies' ) );
		
		// Initialize privacy integration
		add_action( 'plugins_loaded', array( $this, 'init_privacy' ) );
	}

	/**
	 * Initialize the plugin
	 *
	 * This method is called on WordPress 'init' hook and sets up the plugin's
	 * core functionality including custom post types, user roles, and hooks.
	 */
	public function init() {
		// Verify dependencies before initialization
		if ( ! $this->check_requirements() ) {
			return;
		}

		// Initialize internationalization
		$this->load_textdomain();

		// Security: Verify nonce for any plugin actions
		$this->setup_security();

		// Initialize core components (placeholder for future implementation)
		$this->init_custom_post_types();
		$this->init_user_roles();
		$this->init_capabilities();
		$this->init_admin_interface();
		$this->init_frontend_interface();
		
		// Declare WooCommerce HPOS compatibility
		$this->declare_woocommerce_hpos_compatibility();
		
		// Hook into WooCommerce if available
		if ( $this->is_woocommerce_active() ) {
			$this->init_woocommerce_integration();
		}

		// Initialize REST API endpoints
		$this->init_rest_api();

		// Set up scheduled events
		$this->setup_cron_jobs();

		/**
		 * Plugin initialization complete
		 *
		 * @since 1.2.0
		 */
		do_action( 'experience_plugin_init' );
	}

	/**
	 * Plugin activation
	 *
	 * Handles plugin activation tasks including database setup,
	 * default options, and dependency verification.
	 */
	public function activate() {
		// Check system requirements
		if ( ! $this->check_requirements() ) {
			// Deactivate plugin if requirements not met
			deactivate_plugins( EXPERIENCE_PLUGIN_BASENAME );
			wp_die( 
				esc_html__( 'Experience Plugin requires WordPress 6.4+, WooCommerce 8.0+, and PHP 8.1+', 'experience-plugin' ),
				esc_html__( 'Plugin Activation Error', 'experience-plugin' ),
				array( 'back_link' => true )
			);
		}

		// Create database tables (placeholder)
		$this->create_database_tables();

		// Set default options
		$this->set_default_options();

		// Create custom user roles
		$this->create_user_roles();

		// Schedule cron events
		$this->schedule_events();

		// Set activation flag
		update_option( 'experience_plugin_activated', true );

		/**
		 * Plugin activation complete
		 *
		 * @since 1.2.0
		 */
		do_action( 'experience_plugin_activated' );
	}

	/**
	 * Plugin deactivation
	 *
	 * Handles plugin deactivation cleanup while preserving data.
	 */
	public function deactivate() {
		// Clear scheduled events
		wp_clear_scheduled_hook( 'experience_plugin_daily_cleanup' );
		wp_clear_scheduled_hook( 'experience_plugin_provider_sync' );
		wp_clear_scheduled_hook( 'experience_plugin_booking_reminders' );

		// Clean up transients
		$this->cleanup_transients();

		// Set deactivation flag
		update_option( 'experience_plugin_deactivated', true );

		/**
		 * Plugin deactivation complete
		 *
		 * @since 1.2.0
		 */
		do_action( 'experience_plugin_deactivated' );
	}

	/**
	 * Load plugin text domain for internationalization
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			'experience-plugin',
			false,
			dirname( EXPERIENCE_PLUGIN_BASENAME ) . '/languages'
		);
	}

	/**
	 * Check system requirements
	 *
	 * @return bool True if requirements are met, false otherwise
	 */
	private function check_requirements() {
		// Check WordPress version
		if ( version_compare( get_bloginfo( 'version' ), self::MIN_WP_VERSION, '<' ) ) {
			return false;
		}

		// Check PHP version
		if ( version_compare( PHP_VERSION, self::MIN_PHP_VERSION, '<' ) ) {
			return false;
		}

		// Check WooCommerce (if required features are used)
		if ( ! $this->is_woocommerce_active() ) {
			// For now, WooCommerce is required
			return false;
		}

		return true;
	}

	/**
	 * Check if WooCommerce is active and meets version requirements
	 *
	 * @return bool True if WooCommerce is active and compatible
	 */
	private function is_woocommerce_active() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return false;
		}

		if ( defined( 'WC_VERSION' ) && version_compare( WC_VERSION, self::MIN_WC_VERSION, '<' ) ) {
			return false;
		}

		return true;
	}

	/**
	 * Check plugin dependencies and show admin notices if needed
	 */
	public function check_dependencies() {
		if ( ! $this->check_requirements() ) {
			add_action( 'admin_notices', array( $this, 'dependency_notice' ) );
		}
	}

	/**
	 * Display dependency notice in admin
	 */
	public function dependency_notice() {
		$message = sprintf(
			/* translators: %1$s: WordPress version, %2$s: WooCommerce version, %3$s: PHP version */
			esc_html__( 'Experience Plugin requires WordPress %1$s+, WooCommerce %2$s+, and PHP %3$s+. Please update your system.', 'experience-plugin' ),
			self::MIN_WP_VERSION,
			self::MIN_WC_VERSION,
			self::MIN_PHP_VERSION
		);

		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			esc_html( $message )
		);
	}

	/**
	 * Initialize privacy framework integration
	 */
	public function init_privacy() {
		if ( file_exists( EXPERIENCE_PLUGIN_PATH . 'includes/privacy/class-privacy-integration.php' ) ) {
			require_once EXPERIENCE_PLUGIN_PATH . 'includes/privacy/class-privacy-integration.php';
		}
	}

	/**
	 * Setup security measures
	 */
	private function setup_security() {
		// Add security headers (placeholder)
		// Implement nonce verification for plugin actions
		// Set up capability checks
	}

	/**
	 * Initialize custom post types (placeholder)
	 */
	private function init_custom_post_types() {
		// Register experience_offering, inventory_item, etc.
		// Implementation deferred until P0 completion per shrimp-rules.md
	}

	/**
	 * Initialize user roles and capabilities (placeholder)
	 */
	private function init_user_roles() {
		// Create custom user roles
		// Implementation deferred until P0 completion per shrimp-rules.md
	}

	/**
	 * Initialize capabilities (placeholder)
	 */
	private function init_capabilities() {
		// Set up custom capabilities
		// Implementation deferred until P0 completion per shrimp-rules.md
	}

	/**
	 * Initialize admin interface (placeholder)
	 */
	private function init_admin_interface() {
		// Set up admin menus and pages
		// Implementation deferred until P0 completion per shrimp-rules.md
	}

	/**
	 * Initialize frontend interface (placeholder)
	 */
	private function init_frontend_interface() {
		// Set up frontend functionality
		// Implementation deferred until P0 completion per shrimp-rules.md
	}

	/**
	 * Declare WooCommerce High-Performance Order Storage (HPOS) compatibility
	 * 
	 * This method declares plugin compatibility with WooCommerce HPOS feature,
	 * enabling support for both traditional wp_posts order storage and
	 * dedicated HPOS custom order tables.
	 */
	private function declare_woocommerce_hpos_compatibility() {
		add_action( 'before_woocommerce_init', function() {
			if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
				\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
					'custom_order_tables',
					EXPERIENCE_PLUGIN_FILE,
					true
				);
			}
		} );
	}

	/**
	 * Initialize WooCommerce integration (placeholder)
	 */
	private function init_woocommerce_integration() {
		// Set up WooCommerce hooks and filters
		// Implementation deferred until P0 completion per shrimp-rules.md
	}

	/**
	 * Initialize REST API endpoints (placeholder)
	 */
	private function init_rest_api() {
		// Register custom REST API endpoints
		// Implementation deferred until P0 completion per shrimp-rules.md
	}

	/**
	 * Set up scheduled cron jobs (placeholder)
	 */
	private function setup_cron_jobs() {
		// Schedule recurring tasks
		// Implementation deferred until P0 completion per shrimp-rules.md
	}

	/**
	 * Create database tables (placeholder)
	 */
	private function create_database_tables() {
		// Create custom tables for bookings, delivery_orders, etc.
		// Implementation deferred until P0 completion per shrimp-rules.md
	}

	/**
	 * Set default plugin options
	 */
	private function set_default_options() {
		// Set default configuration options
		add_option( 'experience_plugin_version', EXPERIENCE_PLUGIN_VERSION );
		add_option( 'experience_plugin_remove_data_on_uninstall', false );
	}

	/**
	 * Create custom user roles (placeholder)
	 */
	private function create_user_roles() {
		// Create experience_participant, experience_organizer, etc.
		// Implementation deferred until P0 completion per shrimp-rules.md
	}

	/**
	 * Schedule recurring events (placeholder)
	 */
	private function schedule_events() {
		// Schedule cron jobs for maintenance and sync
		// Implementation deferred until P0 completion per shrimp-rules.md
	}

	/**
	 * Cleanup transients on deactivation
	 */
	private function cleanup_transients() {
		global $wpdb;
		$wpdb->query( 
			"DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_experience_%' OR option_name LIKE '_transient_timeout_experience_%'"
		);
	}
}

/**
 * Initialize the plugin
 *
 * @return Experience_Plugin
 */
function experience_plugin() {
	return Experience_Plugin::get_instance();
}

// Start the plugin
experience_plugin();
