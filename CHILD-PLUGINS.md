# Child Plugin Development Guide

## Overview

The Experience Plugin is designed to support child plugins that can extend functionality, add integrations, and customize behavior without modifying the core plugin. This guide provides comprehensive documentation for developing child plugins that integrate seamlessly with the Experience Plugin ecosystem.

## Child Plugin Architecture

### Basic Child Plugin Structure

```
my-experience-extension/
├── my-experience-extension.php          # Main plugin file
├── includes/
│   ├── class-extension-core.php         # Core extension logic
│   ├── class-admin-integration.php      # Admin interface extensions
│   ├── class-frontend-integration.php   # Frontend extensions
│   └── integrations/
│       ├── class-crm-integration.php    # CRM integration
│       ├── class-email-integration.php  # Email service integration
│       └── class-payment-integration.php # Payment gateway integration
├── templates/
│   ├── booking/
│   │   └── custom-booking-form.php      # Custom booking templates
│   └── emails/
│       └── custom-confirmation.php      # Custom email templates
├── assets/
│   ├── css/
│   │   └── extension-styles.css         # Custom styling
│   └── js/
│       └── extension-scripts.js         # Custom JavaScript
├── languages/
│   └── my-experience-extension.pot      # Translation file
└── readme.txt                          # Plugin documentation
```

### Main Plugin File Template

```php
<?php
/**
 * Plugin Name: My Experience Extension
 * Plugin URI: https://example.com/my-experience-extension
 * Description: Custom extension for Experience Plugin with CRM integration and enhanced booking features.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: my-experience-extension
 * Domain Path: /languages
 * Requires at least: 6.4
 * Tested up to: 6.4
 * Requires PHP: 8.1
 * Requires Plugins: experience-plugin
 *
 * @package My_Experience_Extension
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Plugin constants
define( 'MY_EXPERIENCE_EXTENSION_VERSION', '1.0.0' );
define( 'MY_EXPERIENCE_EXTENSION_FILE', __FILE__ );
define( 'MY_EXPERIENCE_EXTENSION_PATH', plugin_dir_path( __FILE__ ) );
define( 'MY_EXPERIENCE_EXTENSION_URL', plugin_dir_url( __FILE__ ) );
define( 'MY_EXPERIENCE_EXTENSION_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Main Extension Class
 */
class My_Experience_Extension {
    
    /**
     * Plugin instance
     */
    private static $instance = null;
    
    /**
     * Get plugin instance
     */
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        add_action( 'plugins_loaded', array( $this, 'init' ) );
        register_activation_hook( __FILE__, array( $this, 'activate' ) );
        register_deactivation_hook( __FILE__, array( $this, 'deactivate' ) );
    }
    
    /**
     * Initialize the extension
     */
    public function init() {
        // Check if Experience Plugin is active
        if ( ! $this->is_experience_plugin_active() ) {
            add_action( 'admin_notices', array( $this, 'dependency_notice' ) );
            return;
        }
        
        // Load textdomain
        load_plugin_textdomain( 'my-experience-extension', false, dirname( MY_EXPERIENCE_EXTENSION_BASENAME ) . '/languages' );
        
        // Wait for Experience Plugin to initialize
        add_action( 'experience_plugin_init', array( $this, 'experience_plugin_ready' ) );
    }
    
    /**
     * Called when Experience Plugin is ready
     */
    public function experience_plugin_ready() {
        // Include required files
        $this->includes();
        
        // Initialize components
        $this->init_hooks();
        $this->init_integrations();
        
        // Extension is ready
        do_action( 'my_experience_extension_ready' );
    }
    
    /**
     * Include required files
     */
    private function includes() {
        require_once MY_EXPERIENCE_EXTENSION_PATH . 'includes/class-extension-core.php';
        require_once MY_EXPERIENCE_EXTENSION_PATH . 'includes/class-admin-integration.php';
        require_once MY_EXPERIENCE_EXTENSION_PATH . 'includes/class-frontend-integration.php';
        
        // Load integrations
        require_once MY_EXPERIENCE_EXTENSION_PATH . 'includes/integrations/class-crm-integration.php';
        require_once MY_EXPERIENCE_EXTENSION_PATH . 'includes/integrations/class-email-integration.php';
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Booking hooks
        add_action( 'experience_plugin_booking_created', array( $this, 'handle_booking_created' ), 10, 2 );
        add_filter( 'experience_plugin_booking_data', array( $this, 'enhance_booking_data' ) );
        
        // Email hooks
        add_filter( 'experience_plugin_email_content', array( $this, 'customize_email_content' ), 10, 3 );
        
        // Template hooks
        add_filter( 'experience_plugin_template_path', array( $this, 'add_template_path' ) );
        
        // Admin hooks
        if ( is_admin() ) {
            add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
            add_action( 'admin_enqueue_scripts', array( $this, 'admin_scripts' ) );
        }
        
        // Frontend hooks
        if ( ! is_admin() ) {
            add_action( 'wp_enqueue_scripts', array( $this, 'frontend_scripts' ) );
        }
    }
    
    /**
     * Initialize integrations
     */
    private function init_integrations() {
        new Extension_CRM_Integration();
        new Extension_Email_Integration();
    }
    
    /**
     * Check if Experience Plugin is active
     */
    private function is_experience_plugin_active() {
        return class_exists( 'Experience_Plugin' );
    }
    
    /**
     * Show dependency notice
     */
    public function dependency_notice() {
        echo '<div class="notice notice-error"><p>';
        esc_html_e( 'My Experience Extension requires the Experience Plugin to be installed and activated.', 'my-experience-extension' );
        echo '</p></div>';
    }
    
    /**
     * Handle new booking creation
     */
    public function handle_booking_created( $booking_id, $booking_data ) {
        // Send to CRM
        do_action( 'my_extension_send_booking_to_crm', $booking_id, $booking_data );
        
        // Custom booking processing
        $this->process_custom_booking_logic( $booking_id, $booking_data );
    }
    
    /**
     * Enhance booking data with custom fields
     */
    public function enhance_booking_data( $booking_data ) {
        // Add custom fields
        $booking_data['marketing_source'] = $this->detect_marketing_source();
        $booking_data['customer_segment'] = $this->get_customer_segment( $booking_data['user_id'] );
        
        return $booking_data;
    }
    
    /**
     * Customize email content
     */
    public function customize_email_content( $content, $email_type, $recipient_data ) {
        if ( $email_type === 'booking_confirmation' ) {
            // Add custom branding
            $content = $this->add_custom_branding( $content );
            
            // Add loyalty program information
            $content = $this->add_loyalty_info( $content, $recipient_data );
        }
        
        return $content;
    }
    
    /**
     * Add custom template path
     */
    public function add_template_path( $paths ) {
        $paths[] = MY_EXPERIENCE_EXTENSION_PATH . 'templates/';
        return $paths;
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_submenu_page(
            'experience-plugin',
            __( 'My Extension', 'my-experience-extension' ),
            __( 'My Extension', 'my-experience-extension' ),
            'manage_options',
            'my-experience-extension',
            array( $this, 'admin_page' )
        );
    }
    
    /**
     * Admin page callback
     */
    public function admin_page() {
        include MY_EXPERIENCE_EXTENSION_PATH . 'includes/admin-page.php';
    }
    
    /**
     * Enqueue admin scripts
     */
    public function admin_scripts( $hook ) {
        if ( strpos( $hook, 'my-experience-extension' ) !== false ) {
            wp_enqueue_style( 
                'my-extension-admin',
                MY_EXPERIENCE_EXTENSION_URL . 'assets/css/admin.css',
                array(),
                MY_EXPERIENCE_EXTENSION_VERSION
            );
            
            wp_enqueue_script(
                'my-extension-admin',
                MY_EXPERIENCE_EXTENSION_URL . 'assets/js/admin.js',
                array( 'jquery' ),
                MY_EXPERIENCE_EXTENSION_VERSION,
                true
            );
        }
    }
    
    /**
     * Enqueue frontend scripts
     */
    public function frontend_scripts() {
        wp_enqueue_style(
            'my-extension-frontend',
            MY_EXPERIENCE_EXTENSION_URL . 'assets/css/frontend.css',
            array(),
            MY_EXPERIENCE_EXTENSION_VERSION
        );
        
        wp_enqueue_script(
            'my-extension-frontend',
            MY_EXPERIENCE_EXTENSION_URL . 'assets/js/frontend.js',
            array( 'jquery' ),
            MY_EXPERIENCE_EXTENSION_VERSION,
            true
        );
        
        // Localize script
        wp_localize_script( 'my-extension-frontend', 'myExtensionAjax', array(
            'ajaxurl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'my_extension_nonce' ),
            'strings' => array(
                'loading' => __( 'Loading...', 'my-experience-extension' ),
                'error'   => __( 'An error occurred', 'my-experience-extension' )
            )
        ) );
    }
    
    /**
     * Plugin activation
     */
    public function activate() {
        // Check dependencies
        if ( ! $this->is_experience_plugin_active() ) {
            deactivate_plugins( MY_EXPERIENCE_EXTENSION_BASENAME );
            wp_die( 
                esc_html__( 'My Experience Extension requires the Experience Plugin to be installed and activated.', 'my-experience-extension' ),
                esc_html__( 'Plugin Activation Error', 'my-experience-extension' ),
                array( 'back_link' => true )
            );
        }
        
        // Create custom tables if needed
        $this->create_extension_tables();
        
        // Set default options
        add_option( 'my_extension_version', MY_EXPERIENCE_EXTENSION_VERSION );
        add_option( 'my_extension_settings', $this->get_default_settings() );
        
        // Schedule events
        if ( ! wp_next_scheduled( 'my_extension_daily_sync' ) ) {
            wp_schedule_event( time(), 'daily', 'my_extension_daily_sync' );
        }
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Plugin deactivation
     */
    public function deactivate() {
        // Clear scheduled events
        wp_clear_scheduled_hook( 'my_extension_daily_sync' );
        
        // Clean up transients
        delete_transient( 'my_extension_cache' );
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Get default settings
     */
    private function get_default_settings() {
        return array(
            'crm_enabled'     => false,
            'crm_api_key'     => '',
            'email_template'  => 'default',
            'loyalty_enabled' => false
        );
    }
    
    /**
     * Create extension database tables
     */
    private function create_extension_tables() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'my_extension_data';
        
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            booking_id mediumint(9) NOT NULL,
            custom_data longtext,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY booking_id (booking_id)
        ) $charset_collate;";
        
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }
    
    // Additional helper methods...
    private function detect_marketing_source() { /* Implementation */ }
    private function get_customer_segment( $user_id ) { /* Implementation */ }
    private function add_custom_branding( $content ) { /* Implementation */ }
    private function add_loyalty_info( $content, $recipient_data ) { /* Implementation */ }
    private function process_custom_booking_logic( $booking_id, $booking_data ) { /* Implementation */ }
}

// Initialize the extension
My_Experience_Extension::get_instance();
```

## Integration Classes

### CRM Integration Example

```php
<?php
/**
 * CRM Integration Class
 * 
 * @package My_Experience_Extension
 */

class Extension_CRM_Integration {
    
    /**
     * CRM API endpoint
     */
    private $api_endpoint;
    
    /**
     * API key
     */
    private $api_key;
    
    /**
     * Constructor
     */
    public function __construct() {
        $settings = get_option( 'my_extension_settings', array() );
        $this->api_key = $settings['crm_api_key'] ?? '';
        $this->api_endpoint = 'https://api.mycrm.com/v1/';
        
        // Only initialize if CRM is enabled and configured
        if ( ! empty( $this->api_key ) && ! empty( $settings['crm_enabled'] ) ) {
            $this->init_hooks();
        }
    }
    
    /**
     * Initialize CRM hooks
     */
    private function init_hooks() {
        add_action( 'my_extension_send_booking_to_crm', array( $this, 'send_booking_to_crm' ), 10, 2 );
        add_action( 'experience_plugin_booking_updated', array( $this, 'update_crm_booking' ), 10, 3 );
        add_action( 'experience_plugin_booking_cancelled', array( $this, 'cancel_crm_booking' ), 10, 2 );
        
        // Scheduled sync
        add_action( 'my_extension_daily_sync', array( $this, 'sync_data_to_crm' ) );
    }
    
    /**
     * Send booking to CRM
     */
    public function send_booking_to_crm( $booking_id, $booking_data ) {
        $crm_data = $this->prepare_crm_data( $booking_data );
        
        $response = $this->api_request( 'bookings', 'POST', $crm_data );
        
        if ( ! is_wp_error( $response ) ) {
            // Store CRM booking ID for future reference
            update_post_meta( $booking_id, '_crm_booking_id', $response['booking_id'] );
            
            // Log successful sync
            error_log( sprintf( 'Booking %d synced to CRM with ID %s', $booking_id, $response['booking_id'] ) );
        } else {
            // Log error and schedule retry
            error_log( sprintf( 'Failed to sync booking %d to CRM: %s', $booking_id, $response->get_error_message() ) );
            $this->schedule_retry( $booking_id, $booking_data );
        }
    }
    
    /**
     * Update CRM booking
     */
    public function update_crm_booking( $booking_id, $old_data, $new_data ) {
        $crm_booking_id = get_post_meta( $booking_id, '_crm_booking_id', true );
        
        if ( ! $crm_booking_id ) {
            // Booking not in CRM yet, send it
            $this->send_booking_to_crm( $booking_id, $new_data );
            return;
        }
        
        $crm_data = $this->prepare_crm_data( $new_data );
        $response = $this->api_request( "bookings/{$crm_booking_id}", 'PUT', $crm_data );
        
        if ( is_wp_error( $response ) ) {
            error_log( sprintf( 'Failed to update CRM booking %s: %s', $crm_booking_id, $response->get_error_message() ) );
        }
    }
    
    /**
     * Cancel CRM booking
     */
    public function cancel_crm_booking( $booking_id, $cancellation_reason ) {
        $crm_booking_id = get_post_meta( $booking_id, '_crm_booking_id', true );
        
        if ( ! $crm_booking_id ) {
            return;
        }
        
        $response = $this->api_request( "bookings/{$crm_booking_id}/cancel", 'POST', array(
            'reason' => $cancellation_reason,
            'cancelled_at' => current_time( 'mysql' )
        ) );
        
        if ( is_wp_error( $response ) ) {
            error_log( sprintf( 'Failed to cancel CRM booking %s: %s', $crm_booking_id, $response->get_error_message() ) );
        }
    }
    
    /**
     * Prepare data for CRM API
     */
    private function prepare_crm_data( $booking_data ) {
        return array(
            'external_id'     => $booking_data['booking_id'],
            'customer_email'  => $booking_data['customer_email'],
            'customer_name'   => $booking_data['customer_name'],
            'experience_name' => $booking_data['experience_name'],
            'booking_date'    => $booking_data['booking_date'],
            'participants'    => $booking_data['participants'],
            'total_amount'    => $booking_data['total_amount'],
            'status'          => $booking_data['status'],
            'custom_fields'   => array(
                'marketing_source' => $booking_data['marketing_source'] ?? '',
                'customer_segment' => $booking_data['customer_segment'] ?? ''
            )
        );
    }
    
    /**
     * Make API request to CRM
     */
    private function api_request( $endpoint, $method = 'GET', $data = null ) {
        $url = $this->api_endpoint . $endpoint;
        
        $args = array(
            'method'  => $method,
            'headers' => array(
                'Authorization' => 'Bearer ' . $this->api_key,
                'Content-Type'  => 'application/json'
            ),
            'timeout' => 30
        );
        
        if ( $data && in_array( $method, array( 'POST', 'PUT', 'PATCH' ) ) ) {
            $args['body'] = wp_json_encode( $data );
        }
        
        $response = wp_remote_request( $url, $args );
        
        if ( is_wp_error( $response ) ) {
            return $response;
        }
        
        $body = wp_remote_retrieve_body( $response );
        $status_code = wp_remote_retrieve_response_code( $response );
        
        if ( $status_code >= 400 ) {
            return new WP_Error( 'crm_api_error', sprintf( 'CRM API error: %d', $status_code ) );
        }
        
        return json_decode( $body, true );
    }
    
    /**
     * Schedule retry for failed sync
     */
    private function schedule_retry( $booking_id, $booking_data ) {
        wp_schedule_single_event( 
            time() + 300, // Retry in 5 minutes
            'my_extension_retry_crm_sync',
            array( $booking_id, $booking_data )
        );
    }
    
    /**
     * Daily sync to CRM
     */
    public function sync_data_to_crm() {
        // Sync any pending bookings
        $pending_bookings = get_posts( array(
            'post_type'  => 'experience_booking',
            'meta_query' => array(
                array(
                    'key'     => '_crm_booking_id',
                    'compare' => 'NOT EXISTS'
                )
            ),
            'posts_per_page' => 50
        ) );
        
        foreach ( $pending_bookings as $booking ) {
            $booking_data = get_post_meta( $booking->ID );
            $this->send_booking_to_crm( $booking->ID, $booking_data );
        }
    }
}
```

### Email Service Integration Example

```php
<?php
/**
 * Email Service Integration Class
 * 
 * @package My_Experience_Extension
 */

class Extension_Email_Integration {
    
    /**
     * Email service provider
     */
    private $email_provider;
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->email_provider = $this->get_email_provider();
        $this->init_hooks();
    }
    
    /**
     * Initialize email hooks
     */
    private function init_hooks() {
        // Override email sending
        add_filter( 'experience_plugin_send_email', array( $this, 'send_via_service' ), 10, 4 );
        
        // Email template customization
        add_filter( 'experience_plugin_email_template', array( $this, 'get_custom_template' ), 10, 2 );
        
        // Email tracking
        add_action( 'experience_plugin_after_send_email', array( $this, 'track_email' ), 10, 3 );
    }
    
    /**
     * Send email via external service
     */
    public function send_via_service( $sent, $to, $subject, $message ) {
        try {
            $result = $this->email_provider->send( array(
                'to'      => $to,
                'subject' => $subject,
                'html'    => $message,
                'from'    => get_option( 'admin_email' ),
                'tags'    => array( 'experience-booking' ),
                'track_opens'  => true,
                'track_clicks' => true
            ) );
            
            return $result['success'] ?? false;
            
        } catch ( Exception $e ) {
            error_log( 'Email service error: ' . $e->getMessage() );
            return false; // Fall back to WordPress mail
        }
    }
    
    /**
     * Get custom email template
     */
    public function get_custom_template( $template, $email_type ) {
        $custom_templates = array(
            'booking_confirmation' => 'enhanced-confirmation',
            'booking_reminder'     => 'enhanced-reminder'
        );
        
        if ( isset( $custom_templates[ $email_type ] ) ) {
            return $custom_templates[ $email_type ];
        }
        
        return $template;
    }
    
    /**
     * Track email events
     */
    public function track_email( $email_type, $recipient, $success ) {
        // Log email for analytics
        $this->log_email_event( array(
            'type'      => $email_type,
            'recipient' => $recipient,
            'success'   => $success,
            'timestamp' => current_time( 'mysql' )
        ) );
    }
    
    /**
     * Get email service provider instance
     */
    private function get_email_provider() {
        $settings = get_option( 'my_extension_settings', array() );
        $provider = $settings['email_provider'] ?? 'mailgun';
        
        switch ( $provider ) {
            case 'mailgun':
                return new Mailgun_Provider( $settings['mailgun_api_key'] );
            case 'sendgrid':
                return new SendGrid_Provider( $settings['sendgrid_api_key'] );
            default:
                return new Default_Email_Provider();
        }
    }
    
    /**
     * Log email event
     */
    private function log_email_event( $event_data ) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'my_extension_email_log';
        
        $wpdb->insert( $table_name, $event_data );
    }
}
```

## Frontend Integration

### Custom Booking Form Integration

```php
<?php
/**
 * Frontend Integration Class
 * 
 * @package My_Experience_Extension
 */

class Extension_Frontend_Integration {
    
    public function __construct() {
        $this->init_hooks();
    }
    
    /**
     * Initialize frontend hooks
     */
    private function init_hooks() {
        // Shortcodes
        add_shortcode( 'enhanced_booking_form', array( $this, 'enhanced_booking_form_shortcode' ) );
        add_shortcode( 'customer_dashboard', array( $this, 'customer_dashboard_shortcode' ) );
        
        // Template hooks
        add_action( 'experience_plugin_before_booking_form', array( $this, 'add_promotional_banner' ) );
        add_action( 'experience_plugin_after_booking_form', array( $this, 'add_related_experiences' ) );
        
        // Form processing
        add_action( 'wp_ajax_enhanced_booking_submit', array( $this, 'process_enhanced_booking' ) );
        add_action( 'wp_ajax_nopriv_enhanced_booking_submit', array( $this, 'process_enhanced_booking' ) );
        
        // Custom form fields
        add_filter( 'experience_plugin_booking_form_fields', array( $this, 'add_custom_fields' ), 10, 2 );
    }
    
    /**
     * Enhanced booking form shortcode
     */
    public function enhanced_booking_form_shortcode( $atts ) {
        $atts = shortcode_atts( array(
            'experience_id' => 0,
            'style'         => 'default',
            'show_gallery'  => true,
            'show_reviews'  => true
        ), $atts );
        
        if ( ! $atts['experience_id'] ) {
            return '<p>' . esc_html__( 'Experience ID is required.', 'my-experience-extension' ) . '</p>';
        }
        
        ob_start();
        $this->render_enhanced_booking_form( $atts );
        return ob_get_clean();
    }
    
    /**
     * Render enhanced booking form
     */
    private function render_enhanced_booking_form( $atts ) {
        $experience = get_post( $atts['experience_id'] );
        
        if ( ! $experience ) {
            echo '<p>' . esc_html__( 'Experience not found.', 'my-experience-extension' ) . '</p>';
            return;
        }
        
        // Load custom template
        experience_plugin_get_template( 'booking/enhanced-booking-form.php', array(
            'experience'    => $experience,
            'show_gallery'  => $atts['show_gallery'],
            'show_reviews'  => $atts['show_reviews'],
            'style'         => $atts['style']
        ) );
    }
    
    /**
     * Customer dashboard shortcode
     */
    public function customer_dashboard_shortcode( $atts ) {
        if ( ! is_user_logged_in() ) {
            return '<p>' . esc_html__( 'Please log in to view your dashboard.', 'my-experience-extension' ) . '</p>';
        }
        
        $user_id = get_current_user_id();
        $bookings = $this->get_user_bookings( $user_id );
        $loyalty_points = $this->get_user_loyalty_points( $user_id );
        
        ob_start();
        ?>
        <div class="customer-dashboard">
            <h2><?php esc_html_e( 'Your Experience Dashboard', 'my-experience-extension' ); ?></h2>
            
            <div class="dashboard-stats">
                <div class="stat">
                    <span class="number"><?php echo count( $bookings ); ?></span>
                    <span class="label"><?php esc_html_e( 'Total Bookings', 'my-experience-extension' ); ?></span>
                </div>
                <div class="stat">
                    <span class="number"><?php echo esc_html( $loyalty_points ); ?></span>
                    <span class="label"><?php esc_html_e( 'Loyalty Points', 'my-experience-extension' ); ?></span>
                </div>
            </div>
            
            <div class="recent-bookings">
                <h3><?php esc_html_e( 'Recent Bookings', 'my-experience-extension' ); ?></h3>
                <?php $this->render_user_bookings( $bookings ); ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Add promotional banner
     */
    public function add_promotional_banner( $experience_id ) {
        $promotion = $this->get_active_promotion( $experience_id );
        
        if ( $promotion ) {
            echo '<div class="promotional-banner">';
            echo '<strong>' . esc_html( $promotion['title'] ) . '</strong> ';
            echo esc_html( $promotion['description'] );
            echo '</div>';
        }
    }
    
    /**
     * Add related experiences
     */
    public function add_related_experiences( $experience_id ) {
        $related = $this->get_related_experiences( $experience_id );
        
        if ( $related ) {
            echo '<div class="related-experiences">';
            echo '<h3>' . esc_html__( 'You might also like', 'my-experience-extension' ) . '</h3>';
            echo '<div class="related-grid">';
            
            foreach ( $related as $experience ) {
                $this->render_experience_card( $experience );
            }
            
            echo '</div>';
            echo '</div>';
        }
    }
    
    /**
     * Add custom form fields
     */
    public function add_custom_fields( $fields, $experience_id ) {
        // Add dietary restrictions field
        $fields['dietary_restrictions'] = array(
            'type'        => 'textarea',
            'label'       => __( 'Dietary Restrictions', 'my-experience-extension' ),
            'placeholder' => __( 'Please list any dietary restrictions or allergies', 'my-experience-extension' ),
            'required'    => false,
            'priority'    => 30
        );
        
        // Add emergency contact field
        $fields['emergency_contact'] = array(
            'type'        => 'text',
            'label'       => __( 'Emergency Contact', 'my-experience-extension' ),
            'placeholder' => __( 'Name and phone number', 'my-experience-extension' ),
            'required'    => true,
            'priority'    => 40
        );
        
        // Add marketing opt-in
        $fields['marketing_optin'] = array(
            'type'        => 'checkbox',
            'label'       => __( 'Subscribe to our newsletter for exclusive offers', 'my-experience-extension' ),
            'required'    => false,
            'priority'    => 50
        );
        
        return $fields;
    }
    
    /**
     * Process enhanced booking form
     */
    public function process_enhanced_booking() {
        // Verify nonce
        if ( ! wp_verify_nonce( $_POST['booking_nonce'], 'enhanced_booking_form' ) ) {
            wp_die( 'Security check failed' );
        }
        
        // Process custom fields
        $custom_data = array(
            'dietary_restrictions' => sanitize_textarea_field( $_POST['dietary_restrictions'] ?? '' ),
            'emergency_contact'    => sanitize_text_field( $_POST['emergency_contact'] ?? '' ),
            'marketing_optin'      => ! empty( $_POST['marketing_optin'] ),
            'referral_source'      => $this->detect_referral_source()
        );
        
        // Add custom data to booking
        add_filter( 'experience_plugin_booking_data', function( $booking_data ) use ( $custom_data ) {
            return array_merge( $booking_data, $custom_data );
        } );
        
        // Process the booking using the parent plugin's functionality
        do_action( 'experience_plugin_process_booking', $_POST );
        
        wp_send_json_success( array(
            'message' => __( 'Booking processed successfully!', 'my-experience-extension' )
        ) );
    }
    
    // Helper methods
    private function get_user_bookings( $user_id ) { /* Implementation */ }
    private function get_user_loyalty_points( $user_id ) { /* Implementation */ }
    private function get_active_promotion( $experience_id ) { /* Implementation */ }
    private function get_related_experiences( $experience_id ) { /* Implementation */ }
    private function render_user_bookings( $bookings ) { /* Implementation */ }
    private function render_experience_card( $experience ) { /* Implementation */ }
    private function detect_referral_source() { /* Implementation */ }
}
```

## API Extensions

### REST API Extension

```php
<?php
/**
 * REST API Extension Class
 * 
 * @package My_Experience_Extension
 */

class Extension_REST_API {
    
    /**
     * API namespace
     */
    private $namespace = 'my-extension/v1';
    
    public function __construct() {
        add_action( 'rest_api_init', array( $this, 'register_routes' ) );
    }
    
    /**
     * Register custom REST API routes
     */
    public function register_routes() {
        // Customer analytics endpoint
        register_rest_route( $this->namespace, '/analytics/customer/(?P<id>\d+)', array(
            'methods'             => 'GET',
            'callback'            => array( $this, 'get_customer_analytics' ),
            'permission_callback' => array( $this, 'check_admin_permissions' ),
            'args'                => array(
                'id' => array(
                    'validate_callback' => function( $param ) {
                        return is_numeric( $param );
                    }
                )
            )
        ) );
        
        // Booking recommendations endpoint
        register_rest_route( $this->namespace, '/recommendations/(?P<user_id>\d+)', array(
            'methods'             => 'GET',
            'callback'            => array( $this, 'get_recommendations' ),
            'permission_callback' => array( $this, 'check_user_permissions' ),
        ) );
        
        // Loyalty points endpoint
        register_rest_route( $this->namespace, '/loyalty/(?P<user_id>\d+)', array(
            'methods'             => 'GET',
            'callback'            => array( $this, 'get_loyalty_points' ),
            'permission_callback' => array( $this, 'check_user_permissions' ),
        ) );
        
        // CRM sync endpoint
        register_rest_route( $this->namespace, '/sync/crm', array(
            'methods'             => 'POST',
            'callback'            => array( $this, 'trigger_crm_sync' ),
            'permission_callback' => array( $this, 'check_admin_permissions' ),
        ) );
    }
    
    /**
     * Get customer analytics
     */
    public function get_customer_analytics( $request ) {
        $customer_id = $request['id'];
        
        $analytics = array(
            'total_bookings'    => $this->get_customer_booking_count( $customer_id ),
            'total_spent'       => $this->get_customer_total_spent( $customer_id ),
            'favorite_experiences' => $this->get_customer_favorites( $customer_id ),
            'booking_frequency' => $this->get_booking_frequency( $customer_id ),
            'loyalty_tier'      => $this->get_customer_loyalty_tier( $customer_id )
        );
        
        return rest_ensure_response( $analytics );
    }
    
    /**
     * Get personalized recommendations
     */
    public function get_recommendations( $request ) {
        $user_id = $request['user_id'];
        
        $recommendations = array(
            'based_on_history'   => $this->get_history_based_recommendations( $user_id ),
            'trending'           => $this->get_trending_experiences(),
            'seasonal'           => $this->get_seasonal_recommendations(),
            'loyalty_rewards'    => $this->get_loyalty_reward_experiences( $user_id )
        );
        
        return rest_ensure_response( $recommendations );
    }
    
    /**
     * Get loyalty points
     */
    public function get_loyalty_points( $request ) {
        $user_id = $request['user_id'];
        
        $loyalty_data = array(
            'current_points'     => get_user_meta( $user_id, 'loyalty_points', true ),
            'points_history'     => $this->get_points_history( $user_id ),
            'available_rewards'  => $this->get_available_rewards( $user_id ),
            'next_tier_points'   => $this->get_points_to_next_tier( $user_id )
        );
        
        return rest_ensure_response( $loyalty_data );
    }
    
    /**
     * Trigger CRM synchronization
     */
    public function trigger_crm_sync( $request ) {
        // Queue CRM sync job
        wp_schedule_single_event( time(), 'my_extension_force_crm_sync' );
        
        return rest_ensure_response( array(
            'message' => 'CRM sync queued successfully',
            'status'  => 'queued'
        ) );
    }
    
    /**
     * Check admin permissions
     */
    public function check_admin_permissions() {
        return current_user_can( 'manage_options' );
    }
    
    /**
     * Check user permissions
     */
    public function check_user_permissions( $request ) {
        $user_id = $request['user_id'] ?? 0;
        
        // Users can only access their own data, admins can access any
        return current_user_can( 'manage_options' ) || get_current_user_id() == $user_id;
    }
    
    // Helper methods for analytics and recommendations
    private function get_customer_booking_count( $customer_id ) { /* Implementation */ }
    private function get_customer_total_spent( $customer_id ) { /* Implementation */ }
    private function get_customer_favorites( $customer_id ) { /* Implementation */ }
    private function get_booking_frequency( $customer_id ) { /* Implementation */ }
    private function get_customer_loyalty_tier( $customer_id ) { /* Implementation */ }
    private function get_history_based_recommendations( $user_id ) { /* Implementation */ }
    private function get_trending_experiences() { /* Implementation */ }
    private function get_seasonal_recommendations() { /* Implementation */ }
    private function get_loyalty_reward_experiences( $user_id ) { /* Implementation */ }
    private function get_points_history( $user_id ) { /* Implementation */ }
    private function get_available_rewards( $user_id ) { /* Implementation */ }
    private function get_points_to_next_tier( $user_id ) { /* Implementation */ }
}
```

## Testing and Quality Assurance

### Child Plugin Testing Framework

```php
<?php
/**
 * Child Plugin Unit Tests
 * 
 * @package My_Experience_Extension
 * @subpackage Tests
 */

class Test_My_Experience_Extension extends WP_UnitTestCase {
    
    private $extension;
    
    public function setUp(): void {
        parent::setUp();
        
        // Ensure parent plugin is loaded
        if ( ! class_exists( 'Experience_Plugin' ) ) {
            $this->markTestSkipped( 'Experience Plugin not available' );
        }
        
        $this->extension = My_Experience_Extension::get_instance();
    }
    
    /**
     * Test extension initialization
     */
    public function test_extension_initialization() {
        $this->assertInstanceOf( 'My_Experience_Extension', $this->extension );
        $this->assertTrue( has_action( 'experience_plugin_init' ) );
    }
    
    /**
     * Test CRM integration
     */
    public function test_crm_integration() {
        $booking_data = array(
            'booking_id'     => 123,
            'customer_email' => 'test@example.com',
            'experience_name' => 'Test Experience'
        );
        
        // Mock CRM response
        add_filter( 'pre_http_request', function( $preempt, $parsed_args, $url ) {
            if ( strpos( $url, 'api.mycrm.com' ) !== false ) {
                return array(
                    'response' => array( 'code' => 200 ),
                    'body'     => wp_json_encode( array( 'booking_id' => 'crm_123' ) )
                );
            }
            return $preempt;
        }, 10, 3 );
        
        // Test CRM sync
        do_action( 'my_extension_send_booking_to_crm', 123, $booking_data );
        
        // Verify CRM ID was stored
        $crm_id = get_post_meta( 123, '_crm_booking_id', true );
        $this->assertEquals( 'crm_123', $crm_id );
    }
    
    /**
     * Test custom form fields
     */
    public function test_custom_form_fields() {
        $frontend = new Extension_Frontend_Integration();
        
        $fields = array();
        $enhanced_fields = $frontend->add_custom_fields( $fields, 123 );
        
        $this->assertArrayHasKey( 'dietary_restrictions', $enhanced_fields );
        $this->assertArrayHasKey( 'emergency_contact', $enhanced_fields );
        $this->assertArrayHasKey( 'marketing_optin', $enhanced_fields );
    }
    
    /**
     * Test API endpoints
     */
    public function test_api_endpoints() {
        $api = new Extension_REST_API();
        
        // Test recommendations endpoint
        $request = new WP_REST_Request( 'GET', '/my-extension/v1/recommendations/1' );
        $response = $api->get_recommendations( $request );
        
        $this->assertInstanceOf( 'WP_REST_Response', $response );
        $data = $response->get_data();
        $this->assertArrayHasKey( 'based_on_history', $data );
        $this->assertArrayHasKey( 'trending', $data );
    }
    
    public function tearDown(): void {
        parent::tearDown();
    }
}
```

## Documentation and Support

### README Template for Child Plugins

```markdown
# My Experience Extension

A powerful extension for the WordPress Experience Plugin that adds CRM integration, enhanced booking forms, and customer loyalty features.

## Features

- **CRM Integration**: Automatic synchronization with popular CRM systems
- **Enhanced Booking Forms**: Additional form fields and validation
- **Customer Dashboard**: Personalized dashboard for customers
- **Loyalty Program**: Points-based loyalty system
- **Email Marketing**: Integration with email service providers
- **Analytics**: Advanced customer analytics and reporting

## Requirements

- WordPress 6.4+
- PHP 8.1+
- Experience Plugin 1.2.0+
- WooCommerce 8.0+ (optional)

## Installation

1. Ensure the Experience Plugin is installed and activated
2. Upload the extension to `/wp-content/plugins/my-experience-extension/`
3. Activate the plugin through the WordPress admin
4. Configure settings in Experience Plugin > My Extension

## Configuration

### CRM Integration

1. Go to Experience Plugin > My Extension > CRM Settings
2. Select your CRM provider
3. Enter API credentials
4. Configure field mapping
5. Test the connection

### Email Service Integration

1. Navigate to Experience Plugin > My Extension > Email Settings
2. Choose your email service provider
3. Enter API keys
4. Configure email templates
5. Set up tracking preferences

## Hooks and Filters

### Action Hooks

- `my_extension_send_booking_to_crm` - Triggered when sending booking to CRM
- `my_extension_loyalty_points_awarded` - When loyalty points are awarded
- `my_extension_daily_sync` - Daily synchronization event

### Filter Hooks

- `my_extension_crm_data` - Modify data sent to CRM
- `my_extension_email_template` - Customize email templates
- `my_extension_loyalty_calculation` - Modify loyalty points calculation

## Shortcodes

### Enhanced Booking Form

```
[enhanced_booking_form experience_id="123" style="modern" show_gallery="true"]
```

### Customer Dashboard

```
[customer_dashboard]
```

## Development

### Local Development Setup

1. Clone the repository
2. Run `composer install` for dependencies
3. Set up WordPress test environment
4. Run `phpunit` for tests

### Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Submit a pull request

## Support

For support and documentation:

- Documentation: https://docs.example.com/my-extension
- Support Forum: https://wordpress.org/support/plugin/my-experience-extension
- GitHub Issues: https://github.com/yourname/my-experience-extension/issues

## License

GPL v2 or later - same as WordPress
```

This comprehensive child plugin development guide provides everything needed to create robust extensions for the Experience Plugin while maintaining compatibility and following WordPress best practices.
