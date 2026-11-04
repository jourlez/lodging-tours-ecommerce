<?php
/**
 * Unit Tests for Experience Plugin Privacy Integration
 *
 * Tests GDPR compliance, data erasure, and privacy framework functionality.
 *
 * @package Experience_Plugin
 * @subpackage Tests
 */

/**
 * Privacy Integration Test Class
 */
class Test_Privacy_Integration extends WP_UnitTestCase {

    /**
     * Test user instance.
     *
     * @var WP_User
     */
    private $test_user;

    /**
     * Set up test fixtures before each test method.
     */
    public function setUp(): void {
        parent::setUp();
        
        // Create test user
        $this->test_user = $this->factory()->user->create_and_get( array(
            'user_email' => 'test@example.com',
            'user_login' => 'privacy_test_user'
        ) );
    }

    /**
     * Test privacy integration class exists.
     */
    public function test_privacy_integration_class_exists() {
        $this->assertTrue( class_exists( 'Privacy_Integration' ) );
    }

    /**
     * Test privacy hooks are registered.
     */
    public function test_privacy_hooks_registration() {
        $this->assertTrue( 
            has_action( 'wp_privacy_personal_data_exporters' ),
            'Personal data exporter hook is registered'
        );
        
        $this->assertTrue( 
            has_action( 'wp_privacy_personal_data_erasers' ),
            'Personal data eraser hook is registered'
        );
    }

    /**
     * Test data exporter registration.
     */
    public function test_data_exporter_registration() {
        $exporters = apply_filters( 'wp_privacy_personal_data_exporters', array() );
        
        $this->assertArrayHasKey( 
            'experience-plugin-bookings',
            $exporters,
            'Experience plugin booking exporter is registered'
        );
        
        $this->assertArrayHasKey( 
            'experience-plugin-preferences',
            $exporters,
            'Experience plugin preferences exporter is registered'
        );
    }

    /**
     * Test data eraser registration.
     */
    public function test_data_eraser_registration() {
        $erasers = apply_filters( 'wp_privacy_personal_data_erasers', array() );
        
        $this->assertArrayHasKey( 
            'experience-plugin-bookings',
            $erasers,
            'Experience plugin booking eraser is registered'
        );
        
        $this->assertArrayHasKey( 
            'experience-plugin-preferences',
            $erasers,
            'Experience plugin preferences eraser is registered'
        );
    }

    /**
     * Test privacy policy content suggestion.
     */
    public function test_privacy_policy_content() {
        $privacy_policy_content = wp_get_default_privacy_policy_content();
        
        $this->assertStringContainsString( 
            'Experience Plugin',
            $privacy_policy_content,
            'Experience plugin privacy policy content is included'
        );
    }

    /**
     * Test data export functionality.
     */
    public function test_booking_data_export() {
        $privacy_integration = new Privacy_Integration();
        
        $export_data = $privacy_integration->export_booking_data( 
            $this->test_user->user_email,
            1
        );
        
        $this->assertIsArray( $export_data );
        $this->assertArrayHasKey( 'data', $export_data );
        $this->assertArrayHasKey( 'done', $export_data );
    }

    /**
     * Test data erasure functionality.
     */
    public function test_booking_data_erasure() {
        $privacy_integration = new Privacy_Integration();
        
        $erasure_result = $privacy_integration->erase_booking_data( 
            $this->test_user->user_email,
            1
        );
        
        $this->assertIsArray( $erasure_result );
        $this->assertArrayHasKey( 'items_removed', $erasure_result );
        $this->assertArrayHasKey( 'items_retained', $erasure_result );
        $this->assertArrayHasKey( 'messages', $erasure_result );
        $this->assertArrayHasKey( 'done', $erasure_result );
    }

    /**
     * Test consent validation.
     */
    public function test_consent_validation() {
        $privacy_integration = new Privacy_Integration();
        
        // Test invalid consent
        $this->assertFalse( 
            $privacy_integration->validate_consent( false ),
            'Invalid consent is properly rejected'
        );
        
        // Test valid consent
        $this->assertTrue( 
            $privacy_integration->validate_consent( true ),
            'Valid consent is properly accepted'
        );
    }

    /**
     * Test data anonymization.
     */
    public function test_data_anonymization() {
        $privacy_integration = new Privacy_Integration();
        
        $sensitive_data = array(
            'email' => 'user@example.com',
            'name' => 'John Doe',
            'phone' => '+1234567890'
        );
        
        $anonymized_data = $privacy_integration->anonymize_personal_data( $sensitive_data );
        
        $this->assertNotEquals( 
            $sensitive_data['email'],
            $anonymized_data['email'],
            'Email is properly anonymized'
        );
        
        $this->assertNotEquals( 
            $sensitive_data['name'],
            $anonymized_data['name'],
            'Name is properly anonymized'
        );
    }

    /**
     * Test retention period compliance.
     */
    public function test_data_retention_period() {
        $privacy_integration = new Privacy_Integration();
        
        $retention_period = $privacy_integration->get_data_retention_period();
        
        $this->assertIsInt( $retention_period );
        $this->assertGreaterThan( 0, $retention_period );
    }

    /**
     * Clean up after each test.
     */
    public function tearDown(): void {
        if ( $this->test_user instanceof WP_User ) {
            wp_delete_user( $this->test_user->ID );
        }
        
        parent::tearDown();
    }
}
