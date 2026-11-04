<?php
/**
 * WordPress Experience & Itinerary Management Plugin Suite - Uninstall Script
 *
 * This file is executed when the plugin is uninstalled through WordPress admin.
 * It handles optional complete data removal when the admin explicitly opts-in.
 *
 * @package Experience_Plugin
 * @version 1.2.0
 * @author  Your Company
 * @license GPL-2.0-or-later
 * @link    https://your-company.com/
 *
 * WordPress Plugin Uninstall Requirements:
 * - Only executes during WordPress uninstall process
 * - Requires admin opt-in for data removal (UN-1 requirement)
 * - Removes custom tables, post types, options, and user meta
 * - Integrates with WordPress privacy framework (UN-2 requirement)
 */

// Exit if accessed directly or not in uninstall context
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Security check: Verify this is a proper uninstall request
if ( ! current_user_can( 'activate_plugins' ) ) {
	exit;
}

/**
 * Check if admin has opted-in for complete data removal
 * Requirement UN-1: Admin must explicitly check "Remove all plugin data on uninstall"
 */
function experience_plugin_should_remove_data() {
	$remove_data = get_option( 'experience_plugin_remove_data_on_uninstall', false );
	return (bool) $remove_data;
}

/**
 * Remove all plugin data if admin has opted-in
 * This function implements complete data removal per UN-1 requirement
 */
function experience_plugin_uninstall_cleanup() {
	global $wpdb;

	// Only proceed if admin has explicitly opted-in
	if ( ! experience_plugin_should_remove_data() ) {
		// Log the decision but don't remove data
		error_log( 'Experience Plugin: Uninstall completed. Data preserved per admin settings.' );
		return;
	}

	// Remove custom post types and their metadata
	$custom_post_types = array(
		'experience_offering',
		'inventory_item',
		'delivery_order',
		'provider_profile',
		'itinerary_item',
		'delivery_window'
	);

	foreach ( $custom_post_types as $post_type ) {
		$posts = get_posts( array(
			'post_type'      => $post_type,
			'posts_per_page' => -1,
			'post_status'    => 'any'
		) );

		foreach ( $posts as $post ) {
			wp_delete_post( $post->ID, true ); // true = force delete, bypass trash
		}
	}

	// Remove custom taxonomies and terms
	$custom_taxonomies = array(
		'experience_category',
		'activity_type',
		'location_group',
		'provider_category'
	);

	foreach ( $custom_taxonomies as $taxonomy ) {
		$terms = get_terms( array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => false
		) );

		foreach ( $terms as $term ) {
			wp_delete_term( $term->term_id, $taxonomy );
		}
	}

	// Remove custom database tables
	$table_prefix = $wpdb->prefix . 'experience_';
	$custom_tables = array(
		$table_prefix . 'bookings',
		$table_prefix . 'delivery_orders',
		$table_prefix . 'availability',
		$table_prefix . 'audit_events',
		$table_prefix . 'provider_settlements'
	);

	foreach ( $custom_tables as $table ) {
		$wpdb->query( "DROP TABLE IF EXISTS {$table}" );
	}

	// Remove plugin options
	$option_prefix = 'experience_plugin_';
	$wpdb->query( 
		$wpdb->prepare(
			"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",
			$wpdb->esc_like( $option_prefix ) . '%'
		)
	);

	// Remove user meta data
	$user_meta_keys = array(
		'experience_participant_profile',
		'experience_provider_details',
		'experience_booking_preferences',
		'experience_delivery_addresses'
	);

	foreach ( $user_meta_keys as $meta_key ) {
		$wpdb->query( 
			$wpdb->prepare(
				"DELETE FROM {$wpdb->usermeta} WHERE meta_key = %s",
				$meta_key
			)
		);
	}

	// Remove custom user roles and capabilities
	$custom_roles = array(
		'experience_participant',
		'experience_organizer', 
		'experience_provider',
		'experience_finance',
		'experience_support'
	);

	foreach ( $custom_roles as $role ) {
		remove_role( $role );
	}

	// Remove transients and cached data
	$wpdb->query( 
		"DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_experience_%' OR option_name LIKE '_transient_timeout_experience_%'"
	);

	// Clear any scheduled cron jobs
	wp_clear_scheduled_hook( 'experience_plugin_daily_cleanup' );
	wp_clear_scheduled_hook( 'experience_plugin_provider_sync' );
	wp_clear_scheduled_hook( 'experience_plugin_booking_reminders' );

	// Integration with WordPress privacy framework (UN-2 requirement)
	// Remove any registered privacy exporters/erasers
	$wpdb->query( 
		"DELETE FROM {$wpdb->options} WHERE option_name LIKE '%experience_plugin_privacy_%'"
	);

	// Log successful cleanup
	error_log( 'Experience Plugin: Complete data removal completed successfully.' );
}

/**
 * Execute the uninstall process
 */
experience_plugin_uninstall_cleanup();

// Remove the uninstall option itself (last step)
delete_option( 'experience_plugin_remove_data_on_uninstall' );

?>
