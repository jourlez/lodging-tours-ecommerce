Feature: Core compliance and critical flows

  Background:
    Given a fresh WordPress 6.4+ site with WooCommerce 8.0+
    And the Experience plugin is activated with default data
    And the PSP test gateway is configured for hosted fields/pages

  @pci @saq-a
  Scenario: Hosted payment keeps platform out of CDE (SAQ-A)
    Given a user has items in the cart
    When the user checks out
    Then card entry fields are hosted by the PSP on a distinct origin
    And no PAN data traverses platform servers or logs
    And order metadata stores only PSP tokens and 3DS result info

  @3ds
  Scenario: EMV 3-D Secure 2.x challenge
    Given a payment requiring SCA
    When the issuer requires a 3DS challenge
    Then the ACS challenge completes successfully
    And the 3DS result is recorded on the order

  @ics
  Scenario: iCalendar export validates against RFC 5545
    Given confirmed itinerary items
    When the user exports an .ics file
    Then the file includes VTIMEZONE where needed
    And the file imports correctly to Google, Outlook, and Apple Calendar

  @delivery @slots
  Scenario: Delivery slot capacity is atomic
    Given a delivery window with capacity 5
    And 6 users attempt checkout concurrently for the same window
    When orders are placed
    Then total accepted orders for the window is at most 5

  @pod
  Scenario: Proof of delivery via QR/PIN
    Given an order is OutForDelivery
    When the courier scans the user QR or enters the PIN
    Then the server verifies and records immutable proof
    And the order status becomes Delivered

  @a11y
  Scenario: Core screens meet WCAG 2.2 AA
    Given the itinerary and checkout screens
    When tested with screen readers and keyboard only
    Then focus is not obscured and targets meet minimum size

  @privacy @dsr
  Scenario: Data subject rights (export/delete) are fulfilled
    Given a verified user requests data export and deletion
    When the admin runs WordPress privacy exporter/eraser
    Then the user's personal data is exported
    And plugin data for the user is deleted according to retention rules

  @uninstall
  Scenario: Optional full data removal on uninstall
    Given the admin has enabled "Remove all plugin data on uninstall"
    When the plugin is uninstalled
    Then custom tables, options, and CPT data are removed