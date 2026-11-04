# WordPress Experience Plugin - Testing Guide

## Overview

This guide provides comprehensive testing procedures for the WordPress Experience & Itinerary Management Plugin Suite, ensuring code quality, WordPress compliance, and enterprise-grade reliability.

## Testing Framework Architecture

### Core Testing Components
1. **PHPUnit**: Primary testing framework for unit and integration tests
2. **WordPress Test Suite**: WordPress-specific testing environment
3. **PHPCS**: WordPress coding standards enforcement
4. **WP-CLI**: Command-line testing and automation tools
5. **Codeception**: Browser-based acceptance testing (optional)

## Environment Setup

### 1. Development Dependencies Installation

```bash
# Install testing dependencies via Composer
composer require --dev phpunit/phpunit:^9.0
composer require --dev wp-coding-standards/wpcs
composer require --dev automattic/vipwpcs
composer require --dev phpcompatibility/phpcompatibility-wp
composer require --dev dealerdirect/phpcodesniffer-composer-installer

# Configure PHPCS with WordPress standards
vendor/bin/phpcs --config-set installed_paths vendor/wp-coding-standards/wpcs,vendor/automattic/vipwpcs
vendor/bin/phpcs --config-set default_standard WordPress
```

### 2. WordPress Test Environment Setup

```bash
# Create test environment setup script
#!/bin/bash
# bin/install-wp-tests.sh

# Download WordPress test suite
if [ ! -d /tmp/wordpress-tests-lib ]; then
    git clone --depth=1 --branch=trunk https://develop.svn.wordpress.org/trunk/tests/phpunit/ /tmp/wordpress-tests-lib
fi

# Download WordPress core for testing
if [ ! -d /tmp/wordpress ]; then
    git clone --depth=1 --branch=trunk https://develop.svn.wordpress.org/trunk/ /tmp/wordpress
fi

# Setup test database
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS wordpress_test;"

echo "WordPress test environment installed successfully"
```

### 3. Test Configuration Files

#### phpunit.xml
```xml
<?xml version="1.0"?>
<phpunit
    bootstrap="tests/bootstrap.php"
    backupGlobals="false"
    colors="true"
    convertErrorsToExceptions="true"
    convertNoticesToExceptions="true"
    convertWarningsToExceptions="true"
    >
    <testsuites>
        <testsuite name="unit">
            <directory prefix="test-" suffix=".php">./tests/unit/</directory>
        </testsuite>
        <testsuite name="integration">
            <directory prefix="test-" suffix=".php">./tests/integration/</directory>
        </testsuite>
        <testsuite name="acceptance">
            <directory prefix="test-" suffix=".php">./tests/acceptance/</directory>
        </testsuite>
    </testsuites>
    <coverage>
        <include>
            <directory suffix=".php">./includes/</directory>
            <file>./experience-plugin.php</file>
            <file>./uninstall.php</file>
        </include>
        <exclude>
            <directory>./vendor/</directory>
            <directory>./tests/</directory>
            <directory>./node_modules/</directory>
        </exclude>
    </coverage>
    <php>
        <const name="WP_TESTS_PHPUNIT_POLYFILLS_PATH" value="./vendor/yoast/phpunit-polyfills" />
    </php>
</phpunit>
```

#### tests/bootstrap.php
```php
<?php
/**
 * PHPUnit bootstrap file for WordPress Experience Plugin
 */

$_tests_dir = getenv( 'WP_TESTS_DIR' );

if ( ! $_tests_dir ) {
    $_tests_dir = rtrim( sys_get_temp_dir(), '/\\' ) . '/wordpress-tests-lib';
}

if ( ! file_exists( $_tests_dir . '/includes/functions.php' ) ) {
    echo "Could not find $_tests_dir/includes/functions.php, have you run bin/install-wp-tests.sh ?" . PHP_EOL;
    exit( 1 );
}

// Give access to tests_add_filter() function.
require_once $_tests_dir . '/includes/functions.php';

/**
 * Manually load the plugin being tested.
 */
function _manually_load_plugin() {
    require dirname( dirname( __FILE__ ) ) . '/experience-plugin.php';
}
tests_add_filter( 'muplugins_loaded', '_manually_load_plugin' );

// Start up the WP testing environment.
require $_tests_dir . '/includes/bootstrap.php';
```

## Test Types & Implementation

### 1. Unit Tests

Unit tests verify individual functions and methods in isolation.

```php
<?php
/**
 * Unit Tests for Experience Plugin Core Functionality
 */
class Test_Experience_Plugin_Core extends WP_UnitTestCase {

    public function setUp(): void {
        parent::setUp();
        // Set up test fixtures
    }

    public function test_plugin_initialization() {
        $this->assertTrue( class_exists( 'Experience_Plugin' ) );
        $this->assertInstanceOf( 'Experience_Plugin', Experience_Plugin::get_instance() );
    }

    public function test_wordpress_version_check() {
        global $wp_version;
        $this->assertTrue( 
            version_compare( $wp_version, Experience_Plugin::MIN_WP_VERSION, '>=' ),
            'WordPress version meets minimum requirements'
        );
    }

    public function test_custom_post_type_registration() {
        $this->assertTrue( post_type_exists( 'experience_offering' ) );
        $this->assertTrue( post_type_exists( 'experience_booking' ) );
    }

    public function test_user_capabilities() {
        $admin = $this->factory->user->create( array( 'role' => 'administrator' ) );
        wp_set_current_user( $admin );
        
        $this->assertTrue( current_user_can( 'manage_experiences' ) );
        $this->assertTrue( current_user_can( 'edit_experiences' ) );
    }
}
```

### 2. Integration Tests

Integration tests verify WordPress hooks, database operations, and plugin interactions.

```php
<?php
/**
 * Integration Tests for WooCommerce Integration
 */
class Test_WooCommerce_Integration extends WP_UnitTestCase {

    public function setUp(): void {
        parent::setUp();
        
        // Activate WooCommerce if available
        if ( class_exists( 'WooCommerce' ) ) {
            activate_plugin( 'woocommerce/woocommerce.php' );
        }
    }

    public function test_hpos_compatibility_declaration() {
        $this->assertTrue( 
            has_action( 'before_woocommerce_init' ),
            'HPOS compatibility hook is registered'
        );
    }

    public function test_woocommerce_hooks_registration() {
        $this->assertTrue( has_action( 'woocommerce_init' ) );
        $this->assertTrue( has_filter( 'woocommerce_product_types' ) );
    }

    public function test_order_creation_workflow() {
        if ( ! class_exists( 'WooCommerce' ) ) {
            $this->markTestSkipped( 'WooCommerce not available' );
        }

        $order = wc_create_order();
        $this->assertInstanceOf( 'WC_Order', $order );
        
        // Test custom order meta integration
        $order->update_meta_data( 'experience_booking_id', 123 );
        $order->save();
        
        $this->assertEquals( 123, $order->get_meta( 'experience_booking_id' ) );
    }
}
```

### 3. Security Tests

Security tests verify proper sanitization, validation, and capability checks.

```php
<?php
/**
 * Security Tests for Experience Plugin
 */
class Test_Experience_Plugin_Security extends WP_UnitTestCase {

    public function test_admin_capability_checks() {
        // Test unauthorized access
        $user = $this->factory->user->create( array( 'role' => 'subscriber' ) );
        wp_set_current_user( $user );
        
        $this->assertFalse( current_user_can( 'manage_experiences' ) );
        
        // Test authorized access
        $admin = $this->factory->user->create( array( 'role' => 'administrator' ) );
        wp_set_current_user( $admin );
        
        $this->assertTrue( current_user_can( 'manage_experiences' ) );
    }

    public function test_nonce_verification() {
        $_POST['experience_nonce'] = wp_create_nonce( 'experience_admin_action' );
        
        $this->assertTrue( wp_verify_nonce( $_POST['experience_nonce'], 'experience_admin_action' ) );
    }

    public function test_input_sanitization() {
        $malicious_input = '<script>alert("XSS")</script>';
        $sanitized = sanitize_text_field( $malicious_input );
        
        $this->assertStringNotContainsString( '<script>', $sanitized );
        $this->assertEquals( 'alert("XSS")', $sanitized );
    }

    public function test_sql_injection_prevention() {
        global $wpdb;
        
        $malicious_id = "1' OR '1'='1";
        $safe_query = $wpdb->prepare( 
            "SELECT * FROM {$wpdb->posts} WHERE ID = %d", 
            intval( $malicious_id ) 
        );
        
        $this->assertStringNotContainsString( "OR '1'='1", $safe_query );
    }
}
```

### 4. Performance Tests

Performance tests monitor query counts, memory usage, and caching efficiency.

```php
<?php
/**
 * Performance Tests for Experience Plugin
 */
class Test_Experience_Plugin_Performance extends WP_UnitTestCase {

    public function test_query_count_limits() {
        // Enable query monitoring
        if ( ! defined( 'SAVEQUERIES' ) ) {
            define( 'SAVEQUERIES', true );
        }

        global $wpdb;
        $wpdb->queries = array();

        // Simulate plugin page load
        do_action( 'wp_loaded' );
        do_action( 'admin_init' );

        $query_count = count( $wpdb->queries );
        $this->assertLessThan( 50, $query_count, 'Query count should be under 50 per page' );
    }

    public function test_memory_usage() {
        $memory_before = memory_get_usage();
        
        // Simulate heavy plugin operations
        Experience_Plugin::get_instance();
        
        $memory_after = memory_get_usage();
        $memory_used = $memory_after - $memory_before;
        
        $this->assertLessThan( 
            64 * 1024 * 1024, // 64MB
            $memory_used,
            'Memory usage should be under 64MB'
        );
    }

    public function test_transient_caching() {
        $cache_key = 'experience_test_cache';
        $test_data = array( 'test' => 'data' );
        
        set_transient( $cache_key, $test_data, HOUR_IN_SECONDS );
        $cached_data = get_transient( $cache_key );
        
        $this->assertEquals( $test_data, $cached_data );
        
        // Cleanup
        delete_transient( $cache_key );
    }
}
```

## Automated Testing Procedures

### 1. Pre-commit Hooks

```bash
#!/bin/sh
# .git/hooks/pre-commit

echo "Running WordPress coding standards check..."
vendor/bin/phpcs --standard=WordPress experience-plugin.php includes/

if [ $? -ne 0 ]; then
    echo "Coding standards check failed. Please fix issues before committing."
    exit 1
fi

echo "Running PHPUnit tests..."
vendor/bin/phpunit --testsuite=unit

if [ $? -ne 0 ]; then
    echo "Unit tests failed. Please fix tests before committing."
    exit 1
fi

echo "All checks passed!"
```

### 2. GitHub Actions CI/CD

```yaml
# .github/workflows/tests.yml
name: WordPress Plugin Tests

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    
    strategy:
      matrix:
        php: ['8.1', '8.2', '8.3']
        wordpress: ['latest', 'previous']
        
    services:
      mysql:
        image: mysql:8.0
        env:
          MYSQL_ROOT_PASSWORD: root
          MYSQL_DATABASE: wordpress_test
        options: --health-cmd="mysqladmin ping" --health-interval=10s --health-timeout=5s --health-retries=3

    steps:
    - uses: actions/checkout@v3
    
    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: ${{ matrix.php }}
        coverage: xdebug
        
    - name: Install dependencies
      run: |
        composer install --no-dev --optimize-autoloader
        composer require --dev phpunit/phpunit wp-coding-standards/wpcs
        
    - name: Setup WordPress test environment
      run: |
        bash bin/install-wp-tests.sh wordpress_test root root localhost ${{ matrix.wordpress }}
        
    - name: Run PHPCS
      run: vendor/bin/phpcs --standard=WordPress experience-plugin.php includes/
      
    - name: Run PHPUnit
      run: vendor/bin/phpunit --coverage-clover=coverage.xml
      
    - name: Upload coverage to Codecov
      uses: codecov/codecov-action@v3
      with:
        file: ./coverage.xml
```

## Manual Testing Procedures

### 1. WordPress Admin Testing
- [ ] Plugin activation/deactivation
- [ ] Settings page functionality
- [ ] Custom post type interfaces
- [ ] User role and capability management
- [ ] Multisite network activation

### 2. Frontend Testing
- [ ] Public-facing functionality
- [ ] Theme compatibility testing
- [ ] Mobile responsiveness
- [ ] Accessibility compliance (WCAG 2.1 AA)
- [ ] Performance on various hosting environments

### 3. WooCommerce Integration Testing
- [ ] Product creation workflows
- [ ] Checkout process customization
- [ ] Order management integration
- [ ] Payment gateway compatibility
- [ ] HPOS compatibility verification

### 4. Security Testing
- [ ] User capability boundary testing
- [ ] Nonce verification in forms
- [ ] Input sanitization validation
- [ ] SQL injection prevention
- [ ] XSS vulnerability checks

## Continuous Monitoring

### Quality Metrics Dashboard
- **Code Coverage**: Minimum 80% line coverage
- **PHPCS Compliance**: 100% WordPress coding standards compliance
- **Performance**: <50 queries per page, <64MB memory usage
- **Security**: Zero high/critical vulnerabilities
- **Compatibility**: Latest 3 WordPress versions + current WooCommerce

### Reporting and Documentation
- **Test Reports**: Generated after each CI run
- **Coverage Reports**: Available via Codecov integration
- **Performance Benchmarks**: Tracked over time
- **Security Scan Results**: Weekly automated scans
- **Manual Test Results**: Documented in test management system

## Best Practices

### Test Organization
1. **Logical Grouping**: Organize tests by functionality, not file structure
2. **Descriptive Names**: Test method names should describe what they verify
3. **Isolation**: Each test should be independent and repeatable
4. **Data Cleanup**: Always clean up test data to prevent side effects

### WordPress-Specific Testing
1. **Hook Testing**: Verify hooks are registered and fire correctly
2. **Database Testing**: Test custom table operations and WordPress data integrity
3. **Capability Testing**: Ensure proper user role and capability enforcement
4. **Multisite Testing**: Verify network activation and site-specific functionality

### Maintenance and Updates
1. **Regular Updates**: Keep testing dependencies current
2. **WordPress Version Testing**: Test against new WordPress releases promptly
3. **Performance Monitoring**: Track performance metrics over time
4. **Security Updates**: Integrate security testing tools and keep them updated

---

**Document Version**: 1.0  
**Last Updated**: September 12, 2025  
**Review Cycle**: Monthly  
**Maintenance Team**: Development & QA
