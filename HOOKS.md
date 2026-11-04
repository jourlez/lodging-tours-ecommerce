# WordPress Hooks & Filters Documentation Framework

## Overview

This document provides comprehensive documentation of all WordPress action and filter hooks available in the Experience Plugin, designed to enable third-party integration and extensibility while maintaining backward compatibility and adhering to WordPress coding standards.

## Table of Contents

1. [Hook Naming Conventions](#hook-naming-conventions)
2. [Action Hooks](#action-hooks)
3. [Filter Hooks](#filter-hooks)
4. [Template Hooks](#template-hooks)
5. [WooCommerce Integration Hooks](#woocommerce-integration-hooks)
6. [Deprecation and Migration](#deprecation-and-migration)
7. [Usage Examples](#usage-examples)
8. [Third-Party Integration Guidelines](#third-party-integration-guidelines)

## Hook Naming Conventions

### Standard Naming Pattern

All Experience Plugin hooks follow the WordPress convention:

```
experience_plugin_{context}_{action}_{specific_item}
```

### Examples

- **Action Hooks:** `experience_plugin_booking_created`, `experience_plugin_payment_processed`
- **Filter Hooks:** `experience_plugin_booking_data`, `experience_plugin_email_content`
- **Template Hooks:** `experience_plugin_before_booking_form`, `experience_plugin_after_itinerary_item`

### Context Categories

- `init` - Plugin initialization
- `booking` - Booking management
- `payment` - Payment processing
- `email` - Email communications
- `template` - Template rendering
- `admin` - Admin interface
- `api` - REST API
- `privacy` - Privacy and data handling

## Action Hooks

### Core Plugin Hooks

#### `experience_plugin_init`

**Description:** Fired after the plugin has been fully initialized.

**Parameters:** None

**Usage Example:**
```php
add_action( 'experience_plugin_init', 'my_plugin_extension_init' );

function my_plugin_extension_init() {
    // Your initialization code here
    error_log( 'Experience Plugin has been initialized' );
}
```

**Since:** 1.2.0

---

#### `experience_plugin_activated`

**Description:** Fired when the plugin is activated.

**Parameters:** None

**Usage Example:**
```php
add_action( 'experience_plugin_activated', 'setup_my_integration' );

function setup_my_integration() {
    // Create custom database tables
    // Set up default options
    add_option( 'my_integration_version', '1.0.0' );
}
```

**Since:** 1.2.0

---

#### `experience_plugin_deactivated`

**Description:** Fired when the plugin is deactivated.

**Parameters:** None

**Usage Example:**
```php
add_action( 'experience_plugin_deactivated', 'cleanup_my_integration' );

function cleanup_my_integration() {
    // Clean up scheduled events
    wp_clear_scheduled_hook( 'my_integration_daily_sync' );
}
```

**Since:** 1.2.0

### Booking Management Hooks

#### `experience_plugin_booking_created`

**Description:** Fired when a new booking is created.

**Parameters:**
- `$booking_id` (int) - The booking ID
- `$booking_data` (array) - Complete booking data

**Usage Example:**
```php
add_action( 'experience_plugin_booking_created', 'send_booking_to_crm', 10, 2 );

function send_booking_to_crm( $booking_id, $booking_data ) {
    // Send booking data to external CRM
    wp_remote_post( 'https://api.mycrm.com/bookings', array(
        'body' => wp_json_encode( $booking_data ),
        'headers' => array( 'Content-Type' => 'application/json' )
    ) );
}
```

**Since:** 1.3.0 (Planned)

---

#### `experience_plugin_booking_updated`

**Description:** Fired when a booking is updated.

**Parameters:**
- `$booking_id` (int) - The booking ID
- `$old_data` (array) - Previous booking data
- `$new_data` (array) - Updated booking data

**Usage Example:**
```php
add_action( 'experience_plugin_booking_updated', 'track_booking_changes', 10, 3 );

function track_booking_changes( $booking_id, $old_data, $new_data ) {
    // Log booking changes for audit trail
    error_log( sprintf( 'Booking %d updated: %s', $booking_id, wp_json_encode( array(
        'old' => $old_data,
        'new' => $new_data
    ) ) ) );
}
```

**Since:** 1.3.0 (Planned)

---

#### `experience_plugin_booking_cancelled`

**Description:** Fired when a booking is cancelled.

**Parameters:**
- `$booking_id` (int) - The booking ID
- `$cancellation_reason` (string) - Reason for cancellation

**Usage Example:**
```php
add_action( 'experience_plugin_booking_cancelled', 'handle_booking_cancellation', 10, 2 );

function handle_booking_cancellation( $booking_id, $cancellation_reason ) {
    // Trigger refund process
    do_action( 'experience_plugin_process_refund', $booking_id, $cancellation_reason );
}
```

**Since:** 1.3.0 (Planned)

### Payment Processing Hooks

#### `experience_plugin_payment_processed`

**Description:** Fired when a payment is successfully processed.

**Parameters:**
- `$payment_id` (int) - The payment ID
- `$payment_data` (array) - Payment transaction data

**Usage Example:**
```php
add_action( 'experience_plugin_payment_processed', 'update_accounting_system', 10, 2 );

function update_accounting_system( $payment_id, $payment_data ) {
    // Send payment data to accounting system
    // Implementation specific to your accounting integration
}
```

**Since:** 1.3.0 (Planned)

---

#### `experience_plugin_payment_failed`

**Description:** Fired when a payment fails.

**Parameters:**
- `$payment_id` (int) - The payment ID
- `$error_message` (string) - Payment failure reason

**Usage Example:**
```php
add_action( 'experience_plugin_payment_failed', 'handle_payment_failure', 10, 2 );

function handle_payment_failure( $payment_id, $error_message ) {
    // Send notification to admin
    wp_mail( 
        get_option( 'admin_email' ),
        'Payment Failed',
        sprintf( 'Payment %d failed: %s', $payment_id, $error_message )
    );
}
```

**Since:** 1.3.0 (Planned)

### Email Communication Hooks

#### `experience_plugin_before_send_email`

**Description:** Fired before any email is sent by the plugin.

**Parameters:**
- `$email_type` (string) - Type of email (confirmation, reminder, etc.)
- `$recipient` (string) - Email recipient
- `$email_data` (array) - Email content and metadata

**Usage Example:**
```php
add_action( 'experience_plugin_before_send_email', 'log_outgoing_emails', 10, 3 );

function log_outgoing_emails( $email_type, $recipient, $email_data ) {
    // Log email for compliance/audit purposes
    error_log( sprintf( 'Sending %s email to %s', $email_type, $recipient ) );
}
```

**Since:** 1.3.0 (Planned)

---

#### `experience_plugin_after_send_email`

**Description:** Fired after an email is sent by the plugin.

**Parameters:**
- `$email_type` (string) - Type of email
- `$recipient` (string) - Email recipient
- `$success` (bool) - Whether email was sent successfully

**Usage Example:**
```php
add_action( 'experience_plugin_after_send_email', 'track_email_delivery', 10, 3 );

function track_email_delivery( $email_type, $recipient, $success ) {
    if ( ! $success ) {
        // Handle failed email delivery
        wp_schedule_single_event( time() + 300, 'retry_failed_email', array( $email_type, $recipient ) );
    }
}
```

**Since:** 1.3.0 (Planned)

## Filter Hooks

### Data Modification Filters

#### `experience_plugin_booking_data`

**Description:** Filters booking data before saving to database.

**Parameters:**
- `$booking_data` (array) - The booking data

**Return:** Modified booking data array

**Usage Example:**
```php
add_filter( 'experience_plugin_booking_data', 'add_custom_booking_fields' );

function add_custom_booking_fields( $booking_data ) {
    // Add custom fields to booking data
    $booking_data['custom_field'] = get_user_meta( $booking_data['user_id'], 'custom_preference', true );
    return $booking_data;
}
```

**Since:** 1.3.0 (Planned)

---

#### `experience_plugin_email_content`

**Description:** Filters email content before sending.

**Parameters:**
- `$content` (string) - Email content
- `$email_type` (string) - Type of email
- `$recipient_data` (array) - Recipient information

**Return:** Modified email content

**Usage Example:**
```php
add_filter( 'experience_plugin_email_content', 'customize_email_content', 10, 3 );

function customize_email_content( $content, $email_type, $recipient_data ) {
    if ( $email_type === 'booking_confirmation' ) {
        // Add custom branding to confirmation emails
        $content = str_replace( 
            '{{company_logo}}', 
            '<img src="' . get_option( 'my_company_logo_url' ) . '" alt="Company Logo">', 
            $content 
        );
    }
    return $content;
}
```

**Since:** 1.3.0 (Planned)

---

#### `experience_plugin_payment_gateway_options`

**Description:** Filters available payment gateway options.

**Parameters:**
- `$gateways` (array) - Available payment gateways

**Return:** Modified gateways array

**Usage Example:**
```php
add_filter( 'experience_plugin_payment_gateway_options', 'add_custom_payment_gateway' );

function add_custom_payment_gateway( $gateways ) {
    $gateways['my_custom_gateway'] = array(
        'name' => 'My Custom Gateway',
        'description' => 'Custom payment processing',
        'callback' => 'process_my_custom_payment'
    );
    return $gateways;
}
```

**Since:** 1.3.0 (Planned)

### Display and Formatting Filters

#### `experience_plugin_itinerary_display_format`

**Description:** Filters the format used for displaying itinerary items.

**Parameters:**
- `$format` (string) - Default display format
- `$itinerary_id` (int) - Itinerary ID

**Return:** Modified format string

**Usage Example:**
```php
add_filter( 'experience_plugin_itinerary_display_format', 'custom_itinerary_format', 10, 2 );

function custom_itinerary_format( $format, $itinerary_id ) {
    // Use a different format for VIP customers
    $user_id = get_post_meta( $itinerary_id, 'user_id', true );
    if ( user_can( $user_id, 'vip_customer' ) ) {
        return 'vip_format';
    }
    return $format;
}
```

**Since:** 1.3.0 (Planned)

---

#### `experience_plugin_booking_form_fields`

**Description:** Filters booking form fields before rendering.

**Parameters:**
- `$fields` (array) - Form fields configuration
- `$experience_id` (int) - Experience being booked

**Return:** Modified fields array

**Usage Example:**
```php
add_filter( 'experience_plugin_booking_form_fields', 'add_custom_form_fields', 10, 2 );

function add_custom_form_fields( $fields, $experience_id ) {
    // Add dietary restrictions field for food experiences
    $experience_type = get_post_meta( $experience_id, 'experience_type', true );
    if ( $experience_type === 'culinary' ) {
        $fields['dietary_restrictions'] = array(
            'type' => 'textarea',
            'label' => 'Dietary Restrictions',
            'required' => false,
            'placeholder' => 'Please list any dietary restrictions or allergies'
        );
    }
    return $fields;
}
```

**Since:** 1.3.0 (Planned)

## Template Hooks

### Frontend Template Hooks

#### `experience_plugin_before_booking_form`

**Description:** Outputs content before the booking form.

**Parameters:**
- `$experience_id` (int) - Experience being booked

**Usage Example:**
```php
add_action( 'experience_plugin_before_booking_form', 'display_experience_highlights' );

function display_experience_highlights( $experience_id ) {
    $highlights = get_post_meta( $experience_id, 'experience_highlights', true );
    if ( $highlights ) {
        echo '<div class="experience-highlights">' . wp_kses_post( $highlights ) . '</div>';
    }
}
```

**Since:** 1.3.0 (Planned)

---

#### `experience_plugin_after_booking_form`

**Description:** Outputs content after the booking form.

**Parameters:**
- `$experience_id` (int) - Experience being booked

**Usage Example:**
```php
add_action( 'experience_plugin_after_booking_form', 'display_related_experiences' );

function display_related_experiences( $experience_id ) {
    // Display related experiences
    $related = get_posts( array(
        'post_type' => 'experience_offering',
        'meta_query' => array(
            array(
                'key' => 'related_experience',
                'value' => $experience_id,
                'compare' => '='
            )
        )
    ) );
    
    if ( $related ) {
        echo '<div class="related-experiences">';
        echo '<h3>You might also like</h3>';
        foreach ( $related as $experience ) {
            echo '<a href="' . get_permalink( $experience->ID ) . '">' . get_the_title( $experience->ID ) . '</a>';
        }
        echo '</div>';
    }
}
```

**Since:** 1.3.0 (Planned)

---

#### `experience_plugin_itinerary_item_before`

**Description:** Outputs content before each itinerary item.

**Parameters:**
- `$item_id` (int) - Itinerary item ID
- `$item_data` (array) - Item data

**Usage Example:**
```php
add_action( 'experience_plugin_itinerary_item_before', 'add_item_status_indicator', 10, 2 );

function add_item_status_indicator( $item_id, $item_data ) {
    $status = $item_data['status'] ?? 'pending';
    $status_class = 'status-' . sanitize_html_class( $status );
    echo '<div class="itinerary-item-status ' . esc_attr( $status_class ) . '">';
    echo '<span class="status-indicator"></span>';
    echo '<span class="status-text">' . esc_html( ucfirst( $status ) ) . '</span>';
    echo '</div>';
}
```

**Since:** 1.3.0 (Planned)

---

#### `experience_plugin_itinerary_item_after`

**Description:** Outputs content after each itinerary item.

**Parameters:**
- `$item_id` (int) - Itinerary item ID
- `$item_data` (array) - Item data

**Usage Example:**
```php
add_action( 'experience_plugin_itinerary_item_after', 'add_item_actions', 10, 2 );

function add_item_actions( $item_id, $item_data ) {
    if ( $item_data['status'] === 'confirmed' && $item_data['type'] === 'activity' ) {
        echo '<div class="itinerary-item-actions">';
        echo '<a href="#" class="check-in-button" data-item-id="' . esc_attr( $item_id ) . '">Check In</a>';
        echo '</div>';
    }
}
```

**Since:** 1.3.0 (Planned)

### Admin Template Hooks

#### `experience_plugin_admin_booking_details_before`

**Description:** Outputs content before booking details in admin.

**Parameters:**
- `$booking_id` (int) - Booking ID

**Usage Example:**
```php
add_action( 'experience_plugin_admin_booking_details_before', 'show_booking_analytics' );

function show_booking_analytics( $booking_id ) {
    // Display booking analytics for admin
    $analytics = get_booking_analytics( $booking_id );
    if ( $analytics ) {
        echo '<div class="booking-analytics">';
        echo '<h4>Booking Analytics</h4>';
        echo '<p>Source: ' . esc_html( $analytics['source'] ) . '</p>';
        echo '<p>Conversion Time: ' . esc_html( $analytics['conversion_time'] ) . '</p>';
        echo '</div>';
    }
}
```

**Since:** 1.3.0 (Planned)

---

#### `experience_plugin_admin_booking_details_after`

**Description:** Outputs content after booking details in admin.

**Parameters:**
- `$booking_id` (int) - Booking ID

**Usage Example:**
```php
add_action( 'experience_plugin_admin_booking_details_after', 'show_customer_history' );

function show_customer_history( $booking_id ) {
    $customer_id = get_post_meta( $booking_id, 'customer_id', true );
    $previous_bookings = get_customer_booking_history( $customer_id );
    
    if ( $previous_bookings ) {
        echo '<div class="customer-history">';
        echo '<h4>Customer Booking History</h4>';
        foreach ( $previous_bookings as $booking ) {
            echo '<p>' . esc_html( $booking['experience_name'] ) . ' - ' . esc_html( $booking['date'] ) . '</p>';
        }
        echo '</div>';
    }
}
```

**Since:** 1.3.0 (Planned)

## WooCommerce Integration Hooks

### WooCommerce-Specific Hooks

#### `experience_plugin_woocommerce_product_created`

**Description:** Fired when a WooCommerce product is created for an experience.

**Parameters:**
- `$product_id` (int) - WooCommerce product ID
- `$experience_id` (int) - Experience offering ID

**Usage Example:**
```php
add_action( 'experience_plugin_woocommerce_product_created', 'sync_product_to_external_system', 10, 2 );

function sync_product_to_external_system( $product_id, $experience_id ) {
    // Sync product data to external inventory system
    $product = wc_get_product( $product_id );
    $external_api_sync = new External_Inventory_API();
    $external_api_sync->create_product( $product, $experience_id );
}
```

**Since:** 1.3.0 (Planned)

---

#### `experience_plugin_woocommerce_order_completed`

**Description:** Fired when a WooCommerce order containing experiences is completed.

**Parameters:**
- `$order_id` (int) - WooCommerce order ID
- `$experience_items` (array) - Array of experience items in the order

**Usage Example:**
```php
add_action( 'experience_plugin_woocommerce_order_completed', 'trigger_experience_fulfillment', 10, 2 );

function trigger_experience_fulfillment( $order_id, $experience_items ) {
    foreach ( $experience_items as $item ) {
        // Trigger fulfillment process for each experience
        do_action( 'experience_plugin_begin_fulfillment', $item['experience_id'], $order_id );
    }
}
```

**Since:** 1.3.0 (Planned)

## Deprecation and Migration

### Hook Deprecation Policy

1. **Deprecation Notice Period:** Hooks will be deprecated with at least 6 months notice
2. **Backward Compatibility:** Deprecated hooks will continue to work for at least 2 major versions
3. **Migration Path:** Clear migration documentation and helper functions will be provided
4. **Developer Notifications:** Deprecation notices will be logged when `WP_DEBUG` is enabled

### Deprecated Hooks

#### `experience_plugin_old_hook_name` (Deprecated)

**Deprecated in:** 1.4.0  
**Will be removed in:** 2.0.0  
**Replacement:** `experience_plugin_new_hook_name`

**Migration Example:**
```php
// Old (deprecated)
add_action( 'experience_plugin_old_hook_name', 'my_function' );

// New (recommended)
add_action( 'experience_plugin_new_hook_name', 'my_function' );
```

### Migration Helper Functions

```php
/**
 * Helper function to migrate from deprecated hooks
 */
function experience_plugin_migrate_deprecated_hook( $old_hook, $new_hook, $version ) {
    if ( has_action( $old_hook ) ) {
        _deprecated_hook( $old_hook, $version, $new_hook );
        
        // Copy actions from old hook to new hook
        global $wp_filter;
        if ( isset( $wp_filter[$old_hook] ) ) {
            $wp_filter[$new_hook] = $wp_filter[$old_hook];
        }
    }
}
```

## Usage Examples

### Complete Integration Example

```php
<?php
/**
 * Example Third-Party Integration Plugin
 * 
 * This example shows how to properly integrate with the Experience Plugin
 * using the documented hooks and filters.
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Experience_Plugin_Integration {
    
    public function __construct() {
        // Wait for Experience Plugin to initialize
        add_action( 'experience_plugin_init', array( $this, 'init_integration' ) );
    }
    
    public function init_integration() {
        // Plugin is ready, set up our hooks
        add_action( 'experience_plugin_booking_created', array( $this, 'handle_new_booking' ), 10, 2 );
        add_filter( 'experience_plugin_email_content', array( $this, 'customize_emails' ), 10, 3 );
        add_action( 'experience_plugin_before_booking_form', array( $this, 'add_custom_form_content' ) );
    }
    
    public function handle_new_booking( $booking_id, $booking_data ) {
        // Send booking to external CRM
        $this->send_to_crm( $booking_data );
        
        // Create corresponding record in our system
        $this->create_internal_record( $booking_id, $booking_data );
    }
    
    public function customize_emails( $content, $email_type, $recipient_data ) {
        if ( $email_type === 'booking_confirmation' ) {
            // Add our custom footer to confirmation emails
            $content .= $this->get_custom_email_footer();
        }
        return $content;
    }
    
    public function add_custom_form_content( $experience_id ) {
        // Add promotional message before booking form
        echo '<div class="custom-promotion">Book now and save 10% on your next experience!</div>';
    }
    
    private function send_to_crm( $booking_data ) {
        // Implementation details for CRM integration
    }
    
    private function create_internal_record( $booking_id, $booking_data ) {
        // Implementation details for internal record creation
    }
    
    private function get_custom_email_footer() {
        return '<hr><p>This email was sent by our integrated booking system.</p>';
    }
}

// Initialize the integration
new Experience_Plugin_Integration();
```

## Third-Party Integration Guidelines

### Best Practices

1. **Always check for plugin availability:**
   ```php
   if ( class_exists( 'Experience_Plugin' ) ) {
       // Your integration code
   }
   ```

2. **Use proper hook priorities:**
   ```php
   // Run early
   add_action( 'experience_plugin_init', 'my_function', 5 );
   
   // Run late (after other integrations)
   add_action( 'experience_plugin_init', 'my_function', 20 );
   ```

3. **Handle data validation:**
   ```php
   add_filter( 'experience_plugin_booking_data', 'validate_my_custom_fields' );
   
   function validate_my_custom_fields( $booking_data ) {
       if ( isset( $booking_data['my_field'] ) ) {
           $booking_data['my_field'] = sanitize_text_field( $booking_data['my_field'] );
       }
       return $booking_data;
   }
   ```

4. **Implement proper error handling:**
   ```php
   add_action( 'experience_plugin_booking_created', 'my_booking_handler', 10, 2 );
   
   function my_booking_handler( $booking_id, $booking_data ) {
       try {
           // Your processing code
       } catch ( Exception $e ) {
           error_log( 'Booking handler error: ' . $e->getMessage() );
           // Don't break the booking process
       }
   }
   ```

### Performance Considerations

1. **Use transients for caching:**
   ```php
   $cached_data = get_transient( 'my_integration_data_' . $booking_id );
   if ( false === $cached_data ) {
       $cached_data = expensive_operation();
       set_transient( 'my_integration_data_' . $booking_id, $cached_data, HOUR_IN_SECONDS );
   }
   ```

2. **Defer heavy operations:**
   ```php
   add_action( 'experience_plugin_booking_created', 'schedule_heavy_operation' );
   
   function schedule_heavy_operation( $booking_id, $booking_data ) {
       wp_schedule_single_event( time() + 60, 'my_heavy_operation', array( $booking_id ) );
   }
   ```

3. **Limit external API calls:**
   ```php
   // Batch API calls instead of individual calls
   add_action( 'experience_plugin_daily_sync', 'batch_sync_to_external_api' );
   ```

### Security Guidelines

1. **Validate and sanitize all data:**
   ```php
   add_filter( 'experience_plugin_booking_data', 'secure_custom_data' );
   
   function secure_custom_data( $booking_data ) {
       if ( isset( $booking_data['custom_field'] ) ) {
           $booking_data['custom_field'] = sanitize_text_field( $booking_data['custom_field'] );
       }
       return $booking_data;
   }
   ```

2. **Check user capabilities:**
   ```php
   add_action( 'experience_plugin_admin_action', 'my_admin_action' );
   
   function my_admin_action() {
       if ( ! current_user_can( 'manage_options' ) ) {
           wp_die( 'Insufficient permissions' );
       }
       // Your admin action code
   }
   ```

3. **Use nonces for form submissions:**
   ```php
   // When creating forms
   wp_nonce_field( 'my_integration_action', 'my_integration_nonce' );
   
   // When processing forms
   if ( ! wp_verify_nonce( $_POST['my_integration_nonce'], 'my_integration_action' ) ) {
       wp_die( 'Security check failed' );
   }
   ```

## Hook Reference Quick Access

### Action Hooks Summary

| Hook Name | Parameters | Description | Since |
|-----------|------------|-------------|-------|
| `experience_plugin_init` | None | Plugin initialized | 1.2.0 |
| `experience_plugin_activated` | None | Plugin activated | 1.2.0 |
| `experience_plugin_deactivated` | None | Plugin deactivated | 1.2.0 |
| `experience_plugin_booking_created` | `$booking_id`, `$booking_data` | New booking created | 1.3.0 |
| `experience_plugin_booking_updated` | `$booking_id`, `$old_data`, `$new_data` | Booking updated | 1.3.0 |
| `experience_plugin_payment_processed` | `$payment_id`, `$payment_data` | Payment processed | 1.3.0 |

### Filter Hooks Summary

| Hook Name | Parameters | Returns | Description | Since |
|-----------|------------|---------|-------------|-------|
| `experience_plugin_booking_data` | `$booking_data` | `array` | Modify booking data | 1.3.0 |
| `experience_plugin_email_content` | `$content`, `$email_type`, `$recipient_data` | `string` | Modify email content | 1.3.0 |
| `experience_plugin_payment_gateway_options` | `$gateways` | `array` | Add payment gateways | 1.3.0 |

### Template Hooks Summary

| Hook Name | Parameters | Description | Location | Since |
|-----------|------------|-------------|----------|-------|
| `experience_plugin_before_booking_form` | `$experience_id` | Before booking form | Frontend | 1.3.0 |
| `experience_plugin_after_booking_form` | `$experience_id` | After booking form | Frontend | 1.3.0 |
| `experience_plugin_itinerary_item_before` | `$item_id`, `$item_data` | Before itinerary item | Frontend | 1.3.0 |

---

**Note:** Hooks marked with version 1.3.0 and later are planned features and will be implemented in future releases. Current implementation includes the core plugin lifecycle hooks (1.2.0).

## Support and Contributions

For questions about hook usage or to request new hooks, please:

1. Check this documentation first
2. Review the plugin source code for implementation details
3. Submit issues or feature requests through the plugin's support channels
4. Follow WordPress coding standards when implementing integrations

This documentation is maintained alongside the plugin codebase and updated with each release.
