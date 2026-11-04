<?php
/**
 * Unit Tests for Experience Plugin Core Functionality
 *
 * Tests core plugin initialization, WordPress compliance, and basic functionality.
 *
 * @package Experience_Plugin
 * @subpackage Tests
 */

/**
 * Experience Plugin Core Test Class
 */
class Test_Experience_Plugin_Core extends WP_UnitTestCase {

    /**
     * Set up test fixtures before each test method.
     */
    public function setUp(): void {
        parent::setUp();
        
        // Ensure plugin is loaded
        if ( ! class_exists( 'Experience_Plugin' ) ) {
            $this->markTestSkipped( 'Experience Plugin not loaded' );
        }
    }

    /**
     * Test plugin class exists and can be instantiated.
     */
    public function test_plugin_initialization() {
        $this->assertTrue( class_exists( 'Experience_Plugin' ) );
        $this->assertInstanceOf( 'Experience_Plugin', Experience_Plugin::get_instance() );
    }

    /**
     * Test WordPress version compatibility.
     */
    public function test_wordpress_version_check() {
        global $wp_version;
        $this->assertTrue( 
            version_compare( $wp_version, Experience_Plugin::MIN_WP_VERSION, '>=' ),
            'WordPress version meets minimum requirements'
        );
    }

    /**
     * Test PHP version compatibility.
     */
    public function test_php_version_check() {
        $this->assertTrue( 
            version_compare( PHP_VERSION, Experience_Plugin::MIN_PHP_VERSION, '>=' ),
            'PHP version meets minimum requirements'
        );
    }

    /**
     * Test plugin constants are defined.
     */
    public function test_plugin_constants() {
        $this->assertTrue( defined( 'EXPERIENCE_PLUGIN_VERSION' ) );
        $this->assertTrue( defined( 'EXPERIENCE_PLUGIN_FILE' ) );
        $this->assertTrue( defined( 'EXPERIENCE_PLUGIN_PATH' ) );
        $this->assertTrue( defined( 'EXPERIENCE_PLUGIN_URL' ) );
        $this->assertTrue( defined( 'EXPERIENCE_PLUGIN_BASENAME' ) );
        $this->assertTrue( defined( 'EXPERIENCE_PLUGIN_TEXT_DOMAIN' ) );
    }

    /**
     * Test plugin version format.
     */
    public function test_plugin_version_format() {
        $this->assertMatchesRegularExpression( 
            '/^\d+\.\d+\.\d+$/', 
            EXPERIENCE_PLUGIN_VERSION,
            'Plugin version follows semantic versioning'
        );
    }

    /**
     * Test plugin textdomain loading.
     */
    public function test_textdomain_loading() {
        $this->assertTrue( is_textdomain_loaded( 'experience-plugin' ) );
    }

    /**
     * Test WordPress hooks are properly registered.
     */
    public function test_wordpress_hooks_registration() {
        // Test that plugin initialization hooks are registered
        $this->assertTrue( has_action( 'plugins_loaded' ) );
        $this->assertTrue( has_action( 'init' ) );
    }

    /**
     * Test WooCommerce HPOS compatibility declaration.
     */
    public function test_hpos_compatibility_declaration() {
        $this->assertTrue( 
            has_action( 'before_woocommerce_init' ),
            'HPOS compatibility hook is registered'
        );
    }

    /**
     * Test uninstall hook registration.
     */
    public function test_uninstall_hook() {
        $uninstall_file = dirname( dirname( dirname( __FILE__ ) ) ) . '/uninstall.php';
        $this->assertFileExists( $uninstall_file, 'Uninstall file exists' );
    }

    /**
     * Test security: direct access prevention.
     */
    public function test_direct_access_prevention() {
        $plugin_file = dirname( dirname( dirname( __FILE__ ) ) ) . '/experience-plugin.php';
        $plugin_content = file_get_contents( $plugin_file );
        
        $this->assertStringContainsString( 
            "defined( 'ABSPATH' )",
            $plugin_content,
            'Plugin prevents direct access'
        );
    }

    /**
     * Clean up after each test.
     */
    public function tearDown(): void {
        parent::tearDown();
    }
}
