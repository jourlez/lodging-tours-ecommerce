# Template Override System Documentation

## Overview

The Experience Plugin provides a comprehensive template override system that allows themes and child plugins to customize the appearance and functionality without modifying the core plugin files. This system follows WordPress best practices and ensures compatibility across different themes.

## Template Hierarchy

The plugin follows a hierarchical template loading system similar to WordPress themes:

1. **Child Theme** (`/child-theme/experience-plugin/`)
2. **Parent Theme** (`/theme/experience-plugin/`)
3. **Plugin Templates** (`/plugins/experience-plugin/templates/`)

## Template Structure

```
experience-plugin/
├── templates/
│   ├── booking/
│   │   ├── booking-form.php
│   │   ├── booking-confirmation.php
│   │   ├── booking-details.php
│   │   └── booking-summary.php
│   ├── itinerary/
│   │   ├── itinerary-list.php
│   │   ├── itinerary-item.php
│   │   ├── itinerary-day.php
│   │   └── itinerary-timeline.php
│   ├── experience/
│   │   ├── experience-single.php
│   │   ├── experience-list.php
│   │   ├── experience-card.php
│   │   └── experience-details.php
│   ├── emails/
│   │   ├── booking-confirmation.php
│   │   ├── booking-reminder.php
│   │   ├── payment-receipt.php
│   │   └── cancellation-notice.php
│   └── widgets/
│       ├── upcoming-experiences.php
│       ├── booking-status.php
│       └── itinerary-widget.php
```

## Template Override Examples

### Basic Template Override

To override the booking form template:

1. **Copy the template** from `/plugins/experience-plugin/templates/booking/booking-form.php`
2. **Create theme directory** `/your-theme/experience-plugin/booking/`
3. **Paste and modify** the template file

### Custom Booking Form Template

```php
<?php
/**
 * Booking Form Template Override
 * 
 * This template can be overridden by copying it to:
 * your-theme/experience-plugin/booking/booking-form.php
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Get experience data
$experience = get_post( $experience_id );
$experience_meta = get_post_meta( $experience_id );

// Custom theme hook
do_action( 'my_theme_before_booking_form', $experience_id );
?>

<div class="experience-booking-form-wrapper">
    
    <?php
    /**
     * Plugin hook - allows other plugins to add content
     */
    do_action( 'experience_plugin_before_booking_form', $experience_id );
    ?>
    
    <form id="experience-booking-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
        
        <?php wp_nonce_field( 'experience_booking_' . $experience_id, 'booking_nonce' ); ?>
        <input type="hidden" name="action" value="experience_booking_submit">
        <input type="hidden" name="experience_id" value="<?php echo esc_attr( $experience_id ); ?>">
        
        <!-- Custom theme styling -->
        <div class="booking-form-section">
            <h3><?php esc_html_e( 'Book Your Experience', 'your-theme' ); ?></h3>
            
            <!-- Date selection -->
            <div class="form-field date-field">
                <label for="booking_date">
                    <?php esc_html_e( 'Select Date', 'experience-plugin' ); ?>
                    <span class="required">*</span>
                </label>
                <input type="date" 
                       id="booking_date" 
                       name="booking_date" 
                       required
                       min="<?php echo esc_attr( date( 'Y-m-d' ) ); ?>">
            </div>
            
            <!-- Number of participants -->
            <div class="form-field participants-field">
                <label for="participants">
                    <?php esc_html_e( 'Number of Participants', 'experience-plugin' ); ?>
                    <span class="required">*</span>
                </label>
                <select id="participants" name="participants" required>
                    <?php for ( $i = 1; $i <= 10; $i++ ) : ?>
                        <option value="<?php echo esc_attr( $i ); ?>">
                            <?php echo esc_html( $i ); ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            
            <!-- Custom theme-specific field -->
            <div class="form-field custom-field">
                <label for="special_requests">
                    <?php esc_html_e( 'Special Requests', 'your-theme' ); ?>
                </label>
                <textarea id="special_requests" 
                          name="special_requests" 
                          placeholder="<?php esc_attr_e( 'Any special requirements or requests?', 'your-theme' ); ?>"></textarea>
            </div>
            
            <!-- Dynamic pricing display -->
            <div class="pricing-summary">
                <div class="base-price">
                    <span class="label"><?php esc_html_e( 'Base Price:', 'experience-plugin' ); ?></span>
                    <span class="amount" data-base-price="<?php echo esc_attr( get_post_meta( $experience_id, 'base_price', true ) ); ?>">
                        <?php echo wp_kses_post( get_post_meta( $experience_id, 'formatted_price', true ) ); ?>
                    </span>
                </div>
                <div class="total-price">
                    <span class="label"><?php esc_html_e( 'Total:', 'experience-plugin' ); ?></span>
                    <span class="amount total-amount">$0.00</span>
                </div>
            </div>
            
            <!-- Submit button with theme styling -->
            <button type="submit" class="btn btn-primary booking-submit">
                <?php esc_html_e( 'Book Now', 'experience-plugin' ); ?>
                <span class="loading-spinner"></span>
            </button>
        </div>
    </form>
    
    <?php
    /**
     * Plugin hook - allows other plugins to add content
     */
    do_action( 'experience_plugin_after_booking_form', $experience_id );
    ?>
    
</div>

<?php
// Custom theme hook
do_action( 'my_theme_after_booking_form', $experience_id );
?>

<script>
// Custom theme JavaScript for dynamic pricing
jQuery(document).ready(function($) {
    const updatePricing = () => {
        const participants = $('#participants').val();
        const basePrice = $('.amount[data-base-price]').data('base-price');
        const total = participants * basePrice;
        $('.total-amount').text('$' + total.toFixed(2));
    };
    
    $('#participants').on('change', updatePricing);
    updatePricing(); // Initial calculation
});
</script>
```

## Template Functions and Variables

### Available Template Functions

#### `experience_plugin_get_template( $template_name, $args = array(), $template_path = '', $default_path = '' )`

Loads a template with the override system.

**Parameters:**
- `$template_name` (string) - Template file name
- `$args` (array) - Variables to extract in template
- `$template_path` (string) - Path within theme
- `$default_path` (string) - Fallback path

**Example:**
```php
experience_plugin_get_template( 'booking/booking-form.php', array(
    'experience_id' => 123,
    'user_data' => $current_user_data
) );
```

#### `experience_plugin_locate_template( $template_name, $template_path = '', $default_path = '' )`

Locates a template in the override hierarchy.

**Example:**
```php
$template_path = experience_plugin_locate_template( 'booking/booking-form.php' );
if ( $template_path ) {
    include $template_path;
}
```

#### `experience_plugin_template_exists( $template_name )`

Checks if a template override exists.

**Example:**
```php
if ( experience_plugin_template_exists( 'booking/custom-form.php' ) ) {
    // Use custom template
} else {
    // Use default template
}
```

### Template Variables

Common variables available in templates:

#### Booking Templates
- `$experience_id` - Experience post ID
- `$experience` - WP_Post object
- `$booking_data` - Current booking data
- `$user_id` - Current user ID
- `$availability` - Available dates/times

#### Itinerary Templates
- `$itinerary_id` - Itinerary post ID
- `$itinerary_items` - Array of itinerary items
- `$user_id` - Itinerary owner ID
- `$date_range` - Start and end dates

#### Experience Templates
- `$experience` - WP_Post object
- `$experience_meta` - Post meta data
- `$gallery` - Image gallery array
- `$pricing` - Pricing information
- `$availability` - Availability data

## Child Plugin Integration

### Creating a Child Plugin Template Override

```php
<?php
/**
 * Child Plugin Template Override Example
 */

class My_Experience_Plugin_Extension {
    
    public function __construct() {
        add_filter( 'experience_plugin_template_path', array( $this, 'add_template_path' ) );
        add_filter( 'experience_plugin_template_hierarchy', array( $this, 'modify_template_hierarchy' ) );
    }
    
    /**
     * Add custom template path for child plugin
     */
    public function add_template_path( $paths ) {
        $paths[] = plugin_dir_path( __FILE__ ) . 'templates/';
        return $paths;
    }
    
    /**
     * Modify template loading hierarchy
     */
    public function modify_template_hierarchy( $hierarchy ) {
        // Add child plugin path to hierarchy
        array_unshift( $hierarchy, 'my-extension/experience-plugin/' );
        return $hierarchy;
    }
}

new My_Experience_Plugin_Extension();
```

### Child Plugin Template Structure

```
my-extension-plugin/
├── templates/
│   ├── booking/
│   │   └── premium-booking-form.php
│   └── experience/
│       └── premium-experience-card.php
└── my-extension.php
```

## Template Hooks Reference

### Template-Specific Hooks

Each template includes specific hooks for customization:

#### Booking Form Hooks
```php
// Before form
do_action( 'experience_plugin_before_booking_form', $experience_id );

// After form fields
do_action( 'experience_plugin_booking_form_fields_end', $experience_id );

// Before submit button
do_action( 'experience_plugin_before_booking_submit', $experience_id );

// After form
do_action( 'experience_plugin_after_booking_form', $experience_id );
```

#### Itinerary Hooks
```php
// Before itinerary
do_action( 'experience_plugin_before_itinerary', $itinerary_id );

// Before each item
do_action( 'experience_plugin_before_itinerary_item', $item_id, $item_data );

// After each item
do_action( 'experience_plugin_after_itinerary_item', $item_id, $item_data );

// After itinerary
do_action( 'experience_plugin_after_itinerary', $itinerary_id );
```

#### Experience Display Hooks
```php
// Before experience content
do_action( 'experience_plugin_before_experience_content', $experience_id );

// After experience title
do_action( 'experience_plugin_after_experience_title', $experience_id );

// Before experience description
do_action( 'experience_plugin_before_experience_description', $experience_id );

// After experience content
do_action( 'experience_plugin_after_experience_content', $experience_id );
```

## CSS and JavaScript Integration

### Theme Styling

Templates include theme-friendly CSS classes:

```css
/* Main wrapper classes */
.experience-plugin-wrapper {}
.experience-booking-form-wrapper {}
.experience-itinerary-wrapper {}

/* Component classes */
.experience-card {}
.booking-form-section {}
.itinerary-item {}
.experience-gallery {}

/* State classes */
.booking-confirmed {}
.booking-pending {}
.itinerary-completed {}
.experience-available {}

/* Responsive classes */
.experience-mobile {}
.experience-tablet {}
.experience-desktop {}
```

### JavaScript Integration

Templates can include theme-specific JavaScript:

```javascript
// Experience Plugin Theme Integration
(function($) {
    'use strict';
    
    // Initialize booking form
    $(document).ready(function() {
        if ($('.experience-booking-form-wrapper').length) {
            initBookingForm();
        }
        
        if ($('.experience-itinerary-wrapper').length) {
            initItineraryTimeline();
        }
    });
    
    function initBookingForm() {
        // Date picker integration
        $('#booking_date').datepicker({
            minDate: 0,
            dateFormat: 'yy-mm-dd'
        });
        
        // Real-time price calculation
        $('.form-field input, .form-field select').on('change', updatePricing);
    }
    
    function initItineraryTimeline() {
        // Timeline scroll effects
        $('.itinerary-item').waypoint(function() {
            $(this.element).addClass('animated fadeInUp');
        }, { offset: '75%' });
    }
    
    function updatePricing() {
        // Custom pricing calculation
        // Integrate with theme's pricing display
    }
    
})(jQuery);
```

## Email Template System

### Email Template Structure

```
templates/emails/
├── booking-confirmation.php
├── booking-reminder.php
├── payment-receipt.php
├── cancellation-notice.php
└── base-email.php
```

### Email Template Override

```php
<?php
/**
 * Booking Confirmation Email Template
 * 
 * Override by copying to: your-theme/experience-plugin/emails/booking-confirmation.php
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Email header
do_action( 'experience_plugin_email_header', $email_type, $booking_data );
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php esc_html_e( 'Booking Confirmation', 'experience-plugin' ); ?></title>
    
    <style>
        /* Inline CSS for email clients */
        .email-container { max-width: 600px; margin: 0 auto; font-family: Arial, sans-serif; }
        .header { background-color: #2271b1; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background-color: #ffffff; }
        .booking-details { background-color: #f9f9f9; padding: 15px; margin: 20px 0; }
        .footer { background-color: #f0f0f0; padding: 15px; text-align: center; font-size: 12px; }
    </style>
</head>
<body>
    <div class="email-container">
        
        <!-- Header -->
        <div class="header">
            <h1><?php esc_html_e( 'Booking Confirmed!', 'experience-plugin' ); ?></h1>
        </div>
        
        <!-- Content -->
        <div class="content">
            <p><?php esc_html_e( 'Thank you for your booking. Here are your confirmation details:', 'experience-plugin' ); ?></p>
            
            <!-- Booking Details -->
            <div class="booking-details">
                <h3><?php esc_html_e( 'Booking Information', 'experience-plugin' ); ?></h3>
                
                <p><strong><?php esc_html_e( 'Booking ID:', 'experience-plugin' ); ?></strong> <?php echo esc_html( $booking_data['booking_id'] ); ?></p>
                <p><strong><?php esc_html_e( 'Experience:', 'experience-plugin' ); ?></strong> <?php echo esc_html( $booking_data['experience_name'] ); ?></p>
                <p><strong><?php esc_html_e( 'Date:', 'experience-plugin' ); ?></strong> <?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $booking_data['booking_date'] ) ) ); ?></p>
                <p><strong><?php esc_html_e( 'Participants:', 'experience-plugin' ); ?></strong> <?php echo esc_html( $booking_data['participants'] ); ?></p>
                <p><strong><?php esc_html_e( 'Total Amount:', 'experience-plugin' ); ?></strong> <?php echo esc_html( $booking_data['total_amount'] ); ?></p>
            </div>
            
            <!-- Custom theme content -->
            <?php if ( function_exists( 'my_theme_booking_email_content' ) ) : ?>
                <?php my_theme_booking_email_content( $booking_data ); ?>
            <?php endif; ?>
            
            <!-- Action buttons -->
            <p style="text-align: center; margin: 30px 0;">
                <a href="<?php echo esc_url( $booking_data['itinerary_url'] ); ?>" 
                   style="background-color: #2271b1; color: white; padding: 12px 24px; text-decoration: none; border-radius: 4px; display: inline-block;">
                    <?php esc_html_e( 'View Your Itinerary', 'experience-plugin' ); ?>
                </a>
            </p>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p><?php echo wp_kses_post( get_option( 'blogname' ) ); ?></p>
            <p><?php esc_html_e( 'You received this email because you made a booking with us.', 'experience-plugin' ); ?></p>
        </div>
        
    </div>
</body>
</html>

<?php
// Email footer
do_action( 'experience_plugin_email_footer', $email_type, $booking_data );
?>
```

## Widget Template System

### Widget Template Override

```php
<?php
/**
 * Upcoming Experiences Widget Template
 * 
 * Override by copying to: your-theme/experience-plugin/widgets/upcoming-experiences.php
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Widget hook
do_action( 'experience_plugin_before_widget', $widget_id, $instance );
?>

<div class="experience-plugin-widget upcoming-experiences-widget">
    
    <?php if ( $instance['title'] ) : ?>
        <h3 class="widget-title"><?php echo esc_html( $instance['title'] ); ?></h3>
    <?php endif; ?>
    
    <?php if ( ! empty( $upcoming_experiences ) ) : ?>
        <ul class="upcoming-experiences-list">
            <?php foreach ( $upcoming_experiences as $experience ) : ?>
                <li class="experience-item">
                    
                    <?php if ( has_post_thumbnail( $experience->ID ) ) : ?>
                        <div class="experience-thumbnail">
                            <a href="<?php echo esc_url( get_permalink( $experience->ID ) ); ?>">
                                <?php echo get_the_post_thumbnail( $experience->ID, 'thumbnail' ); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <div class="experience-content">
                        <h4 class="experience-title">
                            <a href="<?php echo esc_url( get_permalink( $experience->ID ) ); ?>">
                                <?php echo esc_html( get_the_title( $experience->ID ) ); ?>
                            </a>
                        </h4>
                        
                        <div class="experience-meta">
                            <span class="experience-date">
                                <?php echo esc_html( get_post_meta( $experience->ID, 'next_available_date', true ) ); ?>
                            </span>
                            <span class="experience-price">
                                <?php echo esc_html( get_post_meta( $experience->ID, 'formatted_price', true ) ); ?>
                            </span>
                        </div>
                        
                        <div class="experience-excerpt">
                            <?php echo wp_trim_words( get_the_excerpt( $experience->ID ), 15 ); ?>
                        </div>
                        
                        <a href="<?php echo esc_url( get_permalink( $experience->ID ) ); ?>" 
                           class="btn btn-sm btn-outline">
                            <?php esc_html_e( 'Learn More', 'experience-plugin' ); ?>
                        </a>
                    </div>
                    
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else : ?>
        <p class="no-experiences">
            <?php esc_html_e( 'No upcoming experiences found.', 'experience-plugin' ); ?>
        </p>
    <?php endif; ?>
    
</div>

<?php
// Widget hook
do_action( 'experience_plugin_after_widget', $widget_id, $instance );
?>
```

## Template Debugging

### Debug Mode

Enable template debugging in wp-config.php:

```php
define( 'EXPERIENCE_PLUGIN_TEMPLATE_DEBUG', true );
```

This will:
- Log template loading paths
- Show template source comments in HTML
- Provide debug information in browser console

### Template Path Debugging

Add this to your theme's functions.php to see template loading:

```php
add_action( 'experience_plugin_template_loaded', 'debug_template_loading', 10, 2 );

function debug_template_loading( $template_name, $template_path ) {
    if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
        error_log( sprintf( 'Experience Plugin Template: %s loaded from %s', $template_name, $template_path ) );
    }
}
```

## Best Practices

### Template Override Guidelines

1. **Keep original structure** - Maintain the basic HTML structure and classes
2. **Preserve hooks** - Keep all `do_action()` calls for plugin compatibility
3. **Test thoroughly** - Test overrides with different themes and plugins
4. **Document changes** - Add comments explaining custom modifications
5. **Update carefully** - Check overrides when updating the plugin

### Performance Considerations

1. **Minimize database queries** - Use template variables instead of new queries
2. **Optimize images** - Use appropriate image sizes in templates
3. **Cache when possible** - Implement caching for complex template logic
4. **Minimize HTTP requests** - Combine CSS/JS files when possible

### Accessibility

1. **Maintain ARIA labels** - Keep accessibility attributes
2. **Preserve keyboard navigation** - Don't break tabbing order
3. **Contrast compliance** - Ensure sufficient color contrast
4. **Screen reader support** - Include proper heading hierarchy

This template override system provides maximum flexibility while maintaining plugin compatibility and WordPress best practices.
