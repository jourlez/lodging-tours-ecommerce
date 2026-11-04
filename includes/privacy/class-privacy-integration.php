<?php
/**
 * WordPress Privacy Framework Integration
 *
 * Implements WordPress privacy framework integration for GDPR/CCPA compliance.
 * Provides data export and erasure functionality for Users, Bookings, and DeliveryOrders.
 *
 * Requirement UN-2: WP privacy exporter/eraser integrates for Users, Bookings, DeliveryOrders
 *
 * @package Experience_Plugin
 * @subpackage Privacy
 * @since 1.2.0
 * @author Your Company
 * @license GPL-2.0-or-later
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Experience Plugin Privacy Integration Class
 *
 * Handles WordPress privacy framework integration including data export and erasure.
 * Implements requirements UN-2 for privacy tools integration.
 */
class Experience_Plugin_Privacy {

	/**
	 * Plugin text domain for translations
	 */
	const TEXT_DOMAIN = 'experience-plugin';

	/**
	 * Initialize privacy integration
	 *
	 * Registers privacy exporters and erasers with WordPress privacy framework.
	 */
	public static function init() {
		// Register privacy exporters
		add_filter( 'wp_privacy_personal_data_exporters', array( __CLASS__, 'register_exporters' ) );
		
		// Register privacy erasers  
		add_filter( 'wp_privacy_personal_data_erasers', array( __CLASS__, 'register_erasers' ) );
		
		// Add privacy policy content
		add_action( 'admin_init', array( __CLASS__, 'add_privacy_policy_content' ) );
	}

	/**
	 * Register data exporters with WordPress privacy framework
	 *
	 * @param array $exporters Existing exporters array
	 * @return array Modified exporters array
	 */
	public static function register_exporters( $exporters ) {
		$exporters['experience-plugin-user'] = array(
			'exporter_friendly_name' => __( 'Experience Plugin User Data', self::TEXT_DOMAIN ),
			'callback'               => array( __CLASS__, 'export_user_data' ),
		);

		$exporters['experience-plugin-bookings'] = array(
			'exporter_friendly_name' => __( 'Experience Plugin Bookings', self::TEXT_DOMAIN ),
			'callback'               => array( __CLASS__, 'export_booking_data' ),
		);

		$exporters['experience-plugin-delivery'] = array(
			'exporter_friendly_name' => __( 'Experience Plugin Delivery Orders', self::TEXT_DOMAIN ),
			'callback'               => array( __CLASS__, 'export_delivery_data' ),
		);

		return $exporters;
	}

	/**
	 * Register data erasers with WordPress privacy framework
	 *
	 * @param array $erasers Existing erasers array
	 * @return array Modified erasers array
	 */
	public static function register_erasers( $erasers ) {
		$erasers['experience-plugin-user'] = array(
			'eraser_friendly_name' => __( 'Experience Plugin User Data', self::TEXT_DOMAIN ),
			'callback'             => array( __CLASS__, 'erase_user_data' ),
		);

		$erasers['experience-plugin-bookings'] = array(
			'eraser_friendly_name' => __( 'Experience Plugin Bookings', self::TEXT_DOMAIN ),
			'callback'             => array( __CLASS__, 'erase_booking_data' ),
		);

		$erasers['experience-plugin-delivery'] = array(
			'eraser_friendly_name' => __( 'Experience Plugin Delivery Orders', self::TEXT_DOMAIN ),
			'callback'             => array( __CLASS__, 'erase_delivery_data' ),
		);

		return $erasers;
	}

	/**
	 * Export user profile data
	 *
	 * @param string $email_address User email address
	 * @param int    $page Current page number
	 * @return array Export data response
	 */
	public static function export_user_data( $email_address, $page = 1 ) {
		$user = get_user_by( 'email', $email_address );
		if ( ! $user ) {
			return array(
				'data' => array(),
				'done' => true,
			);
		}

		$export_items = array();

		// Export user meta data
		$user_meta = array(
			'experience_participant_profile' => get_user_meta( $user->ID, 'experience_participant_profile', true ),
			'experience_provider_details'    => get_user_meta( $user->ID, 'experience_provider_details', true ),
			'experience_booking_preferences' => get_user_meta( $user->ID, 'experience_booking_preferences', true ),
			'experience_delivery_addresses'  => get_user_meta( $user->ID, 'experience_delivery_addresses', true ),
		);

		$data = array();
		foreach ( $user_meta as $key => $value ) {
			if ( ! empty( $value ) ) {
				$data[] = array(
					'name'  => $key,
					'value' => is_array( $value ) ? wp_json_encode( $value ) : $value,
				);
			}
		}

		if ( ! empty( $data ) ) {
			$export_items[] = array(
				'group_id'    => 'experience_user_data',
				'group_label' => __( 'Experience Plugin User Data', self::TEXT_DOMAIN ),
				'item_id'     => "user-{$user->ID}",
				'data'        => $data,
			);
		}

		return array(
			'data' => $export_items,
			'done' => true,
		);
	}

	/**
	 * Export booking data
	 *
	 * @param string $email_address User email address
	 * @param int    $page Current page number
	 * @return array Export data response
	 */
	public static function export_booking_data( $email_address, $page = 1 ) {
		$user = get_user_by( 'email', $email_address );
		if ( ! $user ) {
			return array(
				'data' => array(),
				'done' => true,
			);
		}

		$export_items = array();
		
		// Export booking records from custom table
		global $wpdb;
		$table_name = $wpdb->prefix . 'experience_bookings';
		
		$bookings = $wpdb->get_results( 
			$wpdb->prepare(
				"SELECT * FROM {$table_name} WHERE user_id = %d",
				$user->ID
			)
		);

		foreach ( $bookings as $booking ) {
			$data = array(
				array(
					'name'  => __( 'Booking ID', self::TEXT_DOMAIN ),
					'value' => $booking->id,
				),
				array(
					'name'  => __( 'Status', self::TEXT_DOMAIN ),
					'value' => $booking->status,
				),
				array(
					'name'  => __( 'Created Date', self::TEXT_DOMAIN ),
					'value' => $booking->created_at,
				),
				array(
					'name'  => __( 'Total Amount', self::TEXT_DOMAIN ),
					'value' => $booking->total_amount,
				),
			);

			$export_items[] = array(
				'group_id'    => 'experience_bookings',
				'group_label' => __( 'Experience Plugin Bookings', self::TEXT_DOMAIN ),
				'item_id'     => "booking-{$booking->id}",
				'data'        => $data,
			);
		}

		return array(
			'data' => $export_items,
			'done' => true,
		);
	}

	/**
	 * Export delivery order data
	 *
	 * @param string $email_address User email address
	 * @param int    $page Current page number
	 * @return array Export data response
	 */
	public static function export_delivery_data( $email_address, $page = 1 ) {
		$user = get_user_by( 'email', $email_address );
		if ( ! $user ) {
			return array(
				'data' => array(),
				'done' => true,
			);
		}

		$export_items = array();

		// Export delivery orders
		global $wpdb;
		$table_name = $wpdb->prefix . 'experience_delivery_orders';
		
		$delivery_orders = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table_name} WHERE user_id = %d",
				$user->ID
			)
		);

		foreach ( $delivery_orders as $order ) {
			$data = array(
				array(
					'name'  => __( 'Order ID', self::TEXT_DOMAIN ),
					'value' => $order->id,
				),
				array(
					'name'  => __( 'Status', self::TEXT_DOMAIN ),
					'value' => $order->status,
				),
				array(
					'name'  => __( 'Delivery Address', self::TEXT_DOMAIN ),
					'value' => $order->delivery_address,
				),
				array(
					'name'  => __( 'Created Date', self::TEXT_DOMAIN ),
					'value' => $order->created_at,
				),
			);

			$export_items[] = array(
				'group_id'    => 'experience_delivery_orders',
				'group_label' => __( 'Experience Plugin Delivery Orders', self::TEXT_DOMAIN ),
				'item_id'     => "delivery-{$order->id}",
				'data'        => $data,
			);
		}

		return array(
			'data' => $export_items,
			'done' => true,
		);
	}

	/**
	 * Erase user data
	 *
	 * @param string $email_address User email address
	 * @param int    $page Current page number
	 * @return array Erasure response
	 */
	public static function erase_user_data( $email_address, $page = 1 ) {
		$user = get_user_by( 'email', $email_address );
		if ( ! $user ) {
			return array(
				'items_removed'  => 0,
				'items_retained' => 0,
				'messages'       => array(),
				'done'           => true,
			);
		}

		$items_removed = 0;
		$items_retained = 0;
		$messages = array();

		// Erase user meta data
		$user_meta_keys = array(
			'experience_participant_profile',
			'experience_provider_details',
			'experience_booking_preferences',
			'experience_delivery_addresses',
		);

		foreach ( $user_meta_keys as $meta_key ) {
			if ( delete_user_meta( $user->ID, $meta_key ) ) {
				$items_removed++;
			}
		}

		return array(
			'items_removed'  => $items_removed,
			'items_retained' => $items_retained,
			'messages'       => $messages,
			'done'           => true,
		);
	}

	/**
	 * Erase booking data
	 *
	 * @param string $email_address User email address
	 * @param int    $page Current page number
	 * @return array Erasure response
	 */
	public static function erase_booking_data( $email_address, $page = 1 ) {
		$user = get_user_by( 'email', $email_address );
		if ( ! $user ) {
			return array(
				'items_removed'  => 0,
				'items_retained' => 0,
				'messages'       => array(),
				'done'           => true,
			);
		}

		$items_removed = 0;
		$items_retained = 0;
		$messages = array();

		// Check for active bookings that cannot be erased
		global $wpdb;
		$table_name = $wpdb->prefix . 'experience_bookings';
		
		$active_bookings = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM {$table_name} WHERE user_id = %d AND status IN ('confirmed', 'in_progress')",
				$user->ID
			)
		);

		if ( $active_bookings > 0 ) {
			$items_retained = $active_bookings;
			$messages[] = sprintf(
				__( '%d active bookings retained due to legal or business requirements.', self::TEXT_DOMAIN ),
				$active_bookings
			);
		}

		// Erase completed bookings older than retention period
		$retention_days = get_option( 'experience_plugin_booking_retention_days', 730 ); // 2 years default
		$cutoff_date = date( 'Y-m-d H:i:s', strtotime( "-{$retention_days} days" ) );

		$removed = $wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$table_name} WHERE user_id = %d AND status = 'completed' AND completed_at < %s",
				$user->ID,
				$cutoff_date
			)
		);

		$items_removed += $removed;

		return array(
			'items_removed'  => $items_removed,
			'items_retained' => $items_retained,
			'messages'       => $messages,
			'done'           => true,
		);
	}

	/**
	 * Erase delivery order data
	 *
	 * @param string $email_address User email address
	 * @param int    $page Current page number
	 * @return array Erasure response
	 */
	public static function erase_delivery_data( $email_address, $page = 1 ) {
		$user = get_user_by( 'email', $email_address );
		if ( ! $user ) {
			return array(
				'items_removed'  => 0,
				'items_retained' => 0,
				'messages'       => array(),
				'done'           => true,
			);
		}

		$items_removed = 0;
		$items_retained = 0;
		$messages = array();

		// Erase delivery orders per retention policy
		global $wpdb;
		$table_name = $wpdb->prefix . 'experience_delivery_orders';
		
		// Retention period for delivery orders (30-90 days per data requirements)
		$retention_days = get_option( 'experience_plugin_delivery_retention_days', 90 );
		$cutoff_date = date( 'Y-m-d H:i:s', strtotime( "-{$retention_days} days" ) );

		$removed = $wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$table_name} WHERE user_id = %d AND status = 'delivered' AND delivered_at < %s",
				$user->ID,
				$cutoff_date
			)
		);

		$items_removed += $removed;

		return array(
			'items_removed'  => $items_removed,
			'items_retained' => $items_retained,
			'messages'       => $messages,
			'done'           => true,
		);
	}

	/**
	 * Add privacy policy content suggestion
	 */
	public static function add_privacy_policy_content() {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}

		$content = self::get_privacy_policy_content();
		
		wp_add_privacy_policy_content(
			__( 'Experience & Itinerary Management Plugin', self::TEXT_DOMAIN ),
			$content
		);
	}

	/**
	 * Get privacy policy content
	 *
	 * @return string Privacy policy content
	 */
	private static function get_privacy_policy_content() {
		return sprintf(
			'<h2>%s</h2>' .
			'<p>%s</p>' .
			'<h3>%s</h3>' .
			'<p>%s</p>' .
			'<h3>%s</h3>' .
			'<p>%s</p>' .
			'<h3>%s</h3>' .
			'<p>%s</p>',
			__( 'Experience & Itinerary Management Plugin', self::TEXT_DOMAIN ),
			__( 'This plugin collects and processes personal data for booking management and itinerary services.', self::TEXT_DOMAIN ),
			__( 'What data we collect', self::TEXT_DOMAIN ),
			__( 'We collect booking information, contact details, and itinerary preferences necessary for service delivery.', self::TEXT_DOMAIN ),
			__( 'How we use your data', self::TEXT_DOMAIN ),
			__( 'Your data is used to manage bookings, send confirmations, and provide itinerary services.', self::TEXT_DOMAIN ),
			__( 'Your rights', self::TEXT_DOMAIN ),
			__( 'You can request access to, correction of, or deletion of your personal data through WordPress privacy tools.', self::TEXT_DOMAIN )
		);
	}
}

// Initialize privacy integration
Experience_Plugin_Privacy::init();
