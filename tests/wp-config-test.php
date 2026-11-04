<?php
/**
 * WordPress Test Configuration
 *
 * Configuration file for WordPress PHPUnit tests.
 */

// Test environment configuration
define( 'WP_TESTS_CONFIG_FILE_PATH', dirname( __FILE__ ) . '/wp-config-test.php' );

// WordPress test configuration
define( 'ABSPATH', '/tmp/wordpress/' );
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', false );
define( 'WP_DEBUG_DISPLAY', false );
define( 'SCRIPT_DEBUG', true );

// Database configuration for tests
define( 'DB_NAME', 'experience_plugin_test' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// WordPress table prefix for tests
$table_prefix = 'wptests_';

// WordPress authentication keys and salts for tests
define( 'AUTH_KEY',         'put your unique phrase here' );
define( 'SECURE_AUTH_KEY',  'put your unique phrase here' );
define( 'LOGGED_IN_KEY',    'put your unique phrase here' );
define( 'NONCE_KEY',        'put your unique phrase here' );
define( 'AUTH_SALT',        'put your unique phrase here' );
define( 'SECURE_AUTH_SALT', 'put your unique phrase here' );
define( 'LOGGED_IN_SALT',   'put your unique phrase here' );
define( 'NONCE_SALT',       'put your unique phrase here' );

// WordPress debugging for tests
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', false );
define( 'WP_DEBUG_DISPLAY', false );

// WordPress URLs for tests
define( 'WP_HOME', 'http://localhost' );
define( 'WP_SITEURL', 'http://localhost' );

// Disable WordPress cron during tests
define( 'DISABLE_WP_CRON', true );

// WordPress multisite configuration (if needed)
// define( 'WP_TESTS_MULTISITE', true );

// WooCommerce test configuration
define( 'WC_TESTS_API_BASE_URL', 'http://localhost' );

// Plugin test configuration
define( 'EXPERIENCE_PLUGIN_TEST_MODE', true );
define( 'EXPERIENCE_PLUGIN_TEST_DATA_PATH', dirname( __FILE__ ) . '/data/' );

// Performance testing thresholds (aligned with NFR-PERF-WP-1)
define( 'EXPERIENCE_PLUGIN_MAX_PAGE_LOAD_TIME', 3 );
define( 'EXPERIENCE_PLUGIN_MAX_DB_QUERIES', 50 );
define( 'EXPERIENCE_PLUGIN_MAX_MEMORY_USAGE', 256 * 1024 * 1024 ); // 256MB

// Security testing configuration
define( 'EXPERIENCE_PLUGIN_ENABLE_SECURITY_TESTS', true );
define( 'EXPERIENCE_PLUGIN_TEST_NONCE_VALIDATION', true );
define( 'EXPERIENCE_PLUGIN_TEST_SQL_INJECTION', true );
define( 'EXPERIENCE_PLUGIN_TEST_XSS_PROTECTION', true );

// Test environment detection
if ( ! defined( 'WP_TESTS_DIR' ) ) {
    define( 'WP_TESTS_DIR', '/tmp/wordpress-tests-lib' );
}
