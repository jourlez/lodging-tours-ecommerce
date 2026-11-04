# WordPress Experience & Itinerary Management Plugin# WordPress Experience & Itinerary Management Plugin# WordPress Experience & Itinerary Management PluginBelow is a **single, client‑ready Software Requirements Specification (SRS)** you can copy‑paste as is.



A WordPress plugin for managing lodging, tours, and experiences with integrated booking, payment processing, and itinerary management.



## OverviewA WordPress plugin for managing lodging, tours, and experiences with integrated booking, payment processing, and itinerary management.It’s written to be: (1) professional and standards‑aligned, (2) readable for non‑technical stakeholders, and (3) precise and actionable for your development team.



This plugin enables businesses to offer comprehensive experience packages including lodging, activities, transportation, and sessions through a WordPress/WooCommerce-powered booking system.



### Core Features## OverviewA WordPress plugin for managing lodging, tours, and experiences with integrated booking, payment processing, and itinerary management.All requirements are uniquely numbered for **cross‑referencing** into use cases, prototypes, tests, and Jira. References are collected at the end.



- **Experience Management**: Create and manage multi-component experiences (lodging + activities + transport + sessions)

- **Participant Portal**: User-friendly booking interface with personalized itineraries  

- **Provider Integration**: Partner portal for vendors to manage availability and confirmationsThis plugin enables businesses to offer comprehensive experience packages including lodging, activities, transportation, and sessions through a WordPress/WooCommerce-powered booking system.

- **Payment Processing**: Secure checkout through WooCommerce payment gateways

- **Communication System**: Automated confirmations, reminders, and alerts via email/SMS

- **Itinerary Export**: Calendar integration with .ics export for external calendar apps

### Core Features## Overview---

## User Types



### Participants

- Browse and book experience packages- **Experience Management**: Create and manage multi-component experiences (lodging + activities + transport + sessions)

- Manage personal itineraries

- Receive confirmations and updates- **Participant Portal**: User-friendly booking interface with personalized itineraries

- Access offline itinerary information

- **Provider Integration**: Partner portal for vendors to manage availability and confirmationsThis plugin enables businesses to offer comprehensive experience packages including lodging, activities, transportation, and sessions through a WordPress/WooCommerce-powered booking system.# Software Requirements Specification (SRS)

### Organizers

- Configure offerings, pricing, and policies- **Payment Processing**: Secure checkout through WooCommerce payment gateways

- Manage inventory and capacity

- Monitor bookings and revenue- **Communication System**: Automated confirmations, reminders, and alerts via email/SMS

- Send announcements and alerts

- **Itinerary Export**: Calendar integration with .ics export for external calendar apps

### Providers

- Update availability and confirmations### Core Features**Project:** WordPress Experience & Itinerary Management Plugin Suite

- Manage settlement information

- View booking details and requirements## User Types



## Functional Requirements**Version:** 1.2 (For Client Approval)



### User Management & Authentication (FR-1.x)### Participants

- **FR-1.1** Users shall register and authenticate through WordPress user system

- **FR-1.2** System shall support custom user roles: participant, organizer, provider, finance, support- Browse and book experience packages- **Experience Management**: Create and manage multi-component experiences (lodging + activities + transport + sessions)**Date:** 09 Sep 2025

- **FR-1.3** System shall support multi-factor authentication integration via WordPress plugins

- **FR-1.4** System shall maintain audit logs for authentication and role changes- Manage personal itineraries



### Experience & Inventory Management (FR-2.x)- Receive confirmations and updates- **Participant Portal**: User-friendly booking interface with personalized itineraries**Prepared by:** \<Your Company>

- **FR-2.1** Organizers shall create experience offerings with descriptions, dates, locations, and policies

- **FR-2.2** System shall manage inventory items (lodging, activities, transport, sessions) with schedules and capacities- Access offline itinerary information

- **FR-2.3** Providers shall update availability in real-time through provider dashboard

- **FR-2.4** System shall support bundled experiences with composite pricing- **Provider Integration**: Partner portal for vendors to manage availability and confirmations**Confidentiality:** Proprietary & Confidential

- **FR-2.5** System shall enforce capacity limits and maintain automated waitlists

- **FR-2.6** System shall support categorization and filtering of offerings### Organizers



### Booking & Commerce (FR-3.x)- Configure offerings, pricing, and policies- **Payment Processing**: Secure checkout through WooCommerce payment gateways

- **FR-3.1** Participants shall search, filter, and add experiences to WooCommerce cart

- **FR-3.2** System shall process payments through WooCommerce payment gateways (PCI compliant)- Manage inventory and capacity

- **FR-3.3** System shall support 3-D Secure authentication where required

- **FR-3.4** System shall handle cancellations and refunds per configured policies- Monitor bookings and revenue- **Communication System**: Automated confirmations, reminders, and alerts via email/SMS---

- **FR-3.5** System shall create booking records and send confirmations upon payment success

- **FR-3.6** System shall integrate with WooCommerce inventory for real-time capacity tracking- Send announcements and alerts



### Itinerary & Calendar (FR-4.x)- **Itinerary Export**: Calendar integration with .ics export for external calendar apps

- **FR-4.1** System shall display consolidated itinerary timeline with maps and quick actions

- **FR-4.2** System shall export itineraries as .ics calendar files with timezone support### Providers

- **FR-4.3** System shall provide offline access to essential itinerary information

- Update availability and confirmations## Document Control

### Scheduling & Forms (FR-5.x)

- **FR-5.1** System shall support appointment scheduling with time slots and intake forms- Manage settlement information

- **FR-5.2** System shall handle sensitive data collection with role-based access controls

- View booking details and requirements## User Types

### Communications (FR-6.x)

- **FR-6.1** System shall send confirmations, reminders, and updates via email and SMS

- **FR-6.2** Organizers shall broadcast announcements to selected participant groups

- **FR-6.3** System shall support urgent alerts with delivery reporting## Functional Requirements**Revision History**



### Provider Management (FR-7.x)

- **FR-7.1** Providers shall complete onboarding with profile and verification documents

- **FR-7.2** System shall manage rate plans and commissions with audit history### User Management & Authentication (FR-1.x)### Participants

- **FR-7.3** System shall support API-based availability sync with provider systems

- **FR-1.1** Users shall register and authenticate through WordPress user system

### Reporting & Administration (FR-8.x)

- **FR-8.1** Organizers shall access dashboards for registrations, occupancy, and revenue- **FR-1.2** System shall support custom user roles: participant, organizer, provider, finance, support- Browse and book experience packages| Version | Date       | Description                                | Author       |

- **FR-8.2** Finance users shall export settlement and payout reports

- **FR-8.3** System shall maintain immutable audit trails for all transactions- **FR-1.3** System shall support multi-factor authentication integration via WordPress plugins



### Safety & Compliance (FR-9.x)- **FR-1.4** System shall maintain audit logs for authentication and role changes- Manage personal itineraries| ------: | ---------- | ------------------------------------------ | ------------ |

- **FR-9.1** System shall display emergency contacts and policies within itineraries

- **FR-9.2** System shall capture versioned consent and waiver acceptance



## Non-Functional Requirements### Experience & Inventory Management (FR-2.x)- Receive confirmations and updates|     1.0 | 2025‑09‑02 | Initial client‑ready baseline for approval | \<Your Name> |



### Security (NFR-SEC.x)- **FR-2.1** Organizers shall create experience offerings with descriptions, dates, locations, and policies

- **NFR-SEC.1** System shall implement OWASP security controls for authentication and access

- **NFR-SEC.2** System shall support configurable multi-factor authentication by role- **FR-2.2** System shall manage inventory items (lodging, activities, transport, sessions) with schedules and capacities- Access offline itinerary information|     1.1 | 2025‑09‑08 | WordPress plugin architecture integration & second-pass quality audit | \<Your Name> |

- **NFR-SEC.3** System shall encrypt data in transit and at rest

- **NFR-SEC.4** System shall implement API rate limiting and authorization checks- **FR-2.3** Providers shall update availability in real-time through provider dashboard



### Performance (NFR-PERF.x)- **FR-2.4** System shall support bundled experiences with composite pricing|     1.2 | 2025‑09‑09 | P0 audit gap resolution with ChatGPT redline integration | \<Your Name> |

- **NFR-PERF.1** Page load times shall not exceed 2.5 seconds on mobile devices

- **NFR-PERF.2** System shall support 5,000+ concurrent users during peak periods- **FR-2.5** System shall enforce capacity limits and maintain automated waitlists

- **NFR-PERF.3** Database queries shall not exceed 50 per page load

- **FR-2.6** System shall support categorization and filtering of offerings### Organizers

### Accessibility (NFR-A11Y.x)

- **NFR-A11Y.1** System shall conform to WCAG 2.2 AA accessibility standards



### Privacy (NFR-PRV.x)### Booking & Commerce (FR-3.x)- Configure offerings, pricing, and policies**Approvals**

- **NFR-PRV.1** System shall provide GDPR/CCPA compliant data export and deletion

- **NFR-PRV.2** System shall implement additional safeguards for health-related data- **FR-3.1** Participants shall search, filter, and add experiences to WooCommerce cart



### Internationalization (NFR-I18N.x)- **FR-3.2** System shall process payments through WooCommerce payment gateways (PCI compliant)- Manage inventory and capacity

- **NFR-I18N.1** System shall support multiple languages using WordPress i18n framework

- **NFR-I18N.2** System shall validate phone numbers in E.164 international format- **FR-3.3** System shall support 3-D Secure authentication where required



## Use Cases- **FR-3.4** System shall handle cancellations and refunds per configured policies- Monitor bookings and revenue| Role             | Name | Signature | Date |



### UC-01: Participant Enrollment- **FR-3.5** System shall create booking records and send confirmations upon payment success

**Actors:** Participant  

**Preconditions:** Offering published with available capacity  - **FR-3.6** System shall integrate with WooCommerce inventory for real-time capacity tracking- Send announcements and alerts| ---------------- | ---- | --------- | ---- |

**Main Flow:**

1. Participant browses available experiences

2. Participant selects offering and completes registration

3. System validates capacity and creates enrollment### Itinerary & Calendar (FR-4.x)| Client Sponsor   |      |           |      |

4. System sends confirmation email [FR-6.1]

5. Itinerary shell created [FR-4.1]- **FR-4.1** System shall display consolidated itinerary timeline with maps and quick actions



**Cross-refs:** FR-1.1, FR-2.1, FR-2.5, FR-4.1, FR-6.1- **FR-4.2** System shall export itineraries as .ics calendar files with timezone support### Providers| Product Owner    |      |           |      |



### UC-02: Experience Booking & Payment- **FR-4.3** System shall provide offline access to essential itinerary information

**Actors:** Participant, Payment Gateway  

**Preconditions:** Participant enrolled, items available  - Update availability and confirmations| Engineering Lead |      |           |      |

**Main Flow:**

1. Participant adds items to cart [FR-3.1]### Scheduling & Forms (FR-5.x)

2. Participant proceeds to checkout [FR-3.2]

3. Payment gateway processes payment [FR-3.2, FR-3.3]- **FR-5.1** System shall support appointment scheduling with time slots and intake forms- Manage settlement information| Compliance Lead  |      |           |      |

4. System creates booking records [FR-3.5]

5. System updates itinerary [FR-4.1]- **FR-5.2** System shall handle sensitive data collection with role-based access controls

6. System sends confirmations [FR-6.1]

- View booking details and requirements

**Exceptions:**

- Payment failure: retry options provided### Communications (FR-6.x)

- Capacity reached: waitlist offered [FR-2.5]

- **FR-6.1** System shall send confirmations, reminders, and updates via email and SMS---

**Cross-refs:** FR-3.1, FR-3.2, FR-3.3, FR-3.5, FR-4.1, FR-6.1

- **FR-6.2** Organizers shall broadcast announcements to selected participant groups

### UC-03: Provider Availability Management

**Actors:** Provider  - **FR-6.3** System shall support urgent alerts with delivery reporting## Key Functionality

**Preconditions:** Provider onboarded and verified [FR-7.1]  

**Main Flow:**

1. Provider logs into dashboard

2. Provider updates availability for their services [FR-7.3]### Provider Management (FR-7.x)## Executive Summary

3. System validates changes and updates inventory [FR-2.3]

4. System notifies relevant bookings of changes- **FR-7.1** Providers shall complete onboarding with profile and verification documents



**Cross-refs:** FR-2.3, FR-7.1, FR-7.3- **FR-7.2** System shall manage rate plans and commissions with audit history### Booking & Commerce



### UC-04: Itinerary Export- **FR-7.3** System shall support API-based availability sync with provider systems

**Actors:** Participant  

**Preconditions:** Confirmed bookings exist  - Integration with WooCommerce for cart and checkout### Business Value Proposition

**Main Flow:**

1. Participant requests calendar export [FR-4.2]### Reporting & Administration (FR-8.x)

2. System generates .ics file with timezone data

3. Participant downloads file for external calendar- **FR-8.1** Organizers shall access dashboards for registrations, occupancy, and revenue- Support for complex pricing rules and capacity managementThis **WordPress Experience Management Plugin Suite** represents a strategic investment in scalable, enterprise-grade software that leverages the world's most popular content management system (43% global market share) and WooCommerce (38% e-commerce market share). By building on WordPress architecture, this solution provides immediate market validation, extensive third-party integrations, and a proven deployment infrastructure.



**Cross-refs:** FR-4.2- **FR-8.2** Finance users shall export settlement and payout reports



### UC-05: Cancellation & Refund- **FR-8.3** System shall maintain immutable audit trails for all transactions- Automated waitlist management with promotion

**Actors:** Participant, Payment Gateway  

**Preconditions:** Active booking exists  

**Main Flow:**

1. Participant requests cancellation [FR-3.4]### Safety & Compliance (FR-9.x)- Flexible refund policies with fee structures### Key Competitive Advantages

2. System evaluates refund policy

3. System processes refund via payment gateway [FR-3.4]- **FR-9.1** System shall display emergency contacts and policies within itineraries

4. System updates booking status and audit trail [FR-8.3]

5. System sends cancellation confirmation [FR-6.1]- **FR-9.2** System shall capture versioned consent and waiver acceptance- **Market-Proven Foundation**: WordPress/WooCommerce ecosystem with millions of active installations



**Cross-refs:** FR-3.4, FR-6.1, FR-8.3



## Business Rules## Non-Functional Requirements### Experience Management- **Rapid Time-to-Market**: Leverages existing plugins for payments, SMS, email, and hosting infrastructure



- **BR-01** Capacity limits are enforced at booking time; overbooking triggers waitlist

- **BR-02** Refund policies are evaluated based on cancellation timing and item type

- **BR-03** Payment processing must maintain PCI compliance through hosted gateways### Security (NFR-SEC.x)- Multi-component packages (lodging + activities + sessions)- **White-Label Scalability**: Single codebase serves multiple clients with theme-level customization

- **BR-04** Audit trails are immutable once created

- **BR-05** Emergency contacts must be accessible from all itinerary views- **NFR-SEC.1** System shall implement OWASP security controls for authentication and access

- **BR-06** Multi-factor authentication requirements vary by user role and risk level

- **BR-07** Provider rate changes require organizer approval for existing bookings- **NFR-SEC.2** System shall support configurable multi-factor authentication by role- Time slot scheduling with conflict prevention- **Enterprise Security**: Built-in compliance with OWASP, PCI DSS, GDPR, and accessibility standards

- **BR-08** SMS notifications require E.164 formatted phone numbers

- **BR-09** Calendar exports must include proper timezone information- **NFR-SEC.3** System shall encrypt data in transit and at rest

- **BR-10** Sensitive data access is logged and role-restricted

- **NFR-SEC.4** System shall implement API rate limiting and authorization checks- Location-based services and delivery options- **Developer Ecosystem**: Access to thousands of WordPress developers and established coding standards

## Acceptance Criteria



### AC-01: PCI Compliance

*Given* a participant ready to pay, *when* they enter payment details, *then* all card data is processed by hosted payment gateway without touching plugin servers.  ### Performance (NFR-PERF.x)- Custom forms and consent collection

**Cross-refs:** FR-3.2, NFR-SEC.1

- **NFR-PERF.1** Page load times shall not exceed 2.5 seconds on mobile devices

### AC-02: Calendar Export

*Given* confirmed bookings exist, *when* participant exports calendar, *then* .ics file validates and imports correctly to major calendar applications.  - **NFR-PERF.2** System shall support 5,000+ concurrent users during peak periods### Technical Risk Mitigation

**Cross-refs:** FR-4.2

- **NFR-PERF.3** Database queries shall not exceed 50 per page load

### AC-03: Capacity Management

*Given* concurrent booking attempts, *when* capacity limit is reached, *then* excess requests are automatically waitlisted without overbooking.  ### Communication & Notifications- **Vendor Lock-in Prevention**: Open-source foundation prevents proprietary platform dependencies

**Cross-refs:** FR-2.5

### Accessibility (NFR-A11Y.x)

### AC-04: WCAG Compliance

*Given* core user interfaces, *when* tested with keyboard and screen readers, *then* all functionality meets WCAG 2.2 AA standards.  - **NFR-A11Y.1** System shall conform to WCAG 2.2 AA accessibility standards- Email and SMS notifications for all booking stages- **Hosting Flexibility**: Compatible with shared hosting through enterprise managed WordPress solutions

**Cross-refs:** NFR-A11Y.1



### AC-05: Performance Standards

*Given* normal system load, *when* participants access pages, *then* load times do not exceed 2.5 seconds on mobile devices.  ### Privacy (NFR-PRV.x)- Urgent alert system for emergencies- **Update Safety**: WordPress plugin architecture ensures safe updates without core modifications

**Cross-refs:** NFR-PERF.1

- **NFR-PRV.1** System shall provide GDPR/CCPA compliant data export and deletion

## Technical Requirements

- **NFR-PRV.2** System shall implement additional safeguards for health-related data- Broadcast messaging to participant groups- **Extensibility**: Hook/filter system allows unlimited customization without breaking core functionality

### WordPress Integration

- Compatible with WordPress 6.4+ and WooCommerce 8.0+

- Custom post types for experiences, bookings, and providers

- Role-based access control with custom capabilities### Internationalization (NFR-I18N.x)- Real-time status updates and delivery tracking

- Multi-site network support for enterprise deployments

- **NFR-I18N.1** System shall support multiple languages using WordPress i18n framework

### Security & Compliance

- PCI DSS compliance through hosted payment processing- **NFR-I18N.2** System shall validate phone numbers in E.164 international format### Investment Protection

- GDPR compliance with data export/deletion capabilities

- Secure authentication with optional multi-factor support

- Audit logging for all critical operations

## Use Cases### Administration- **Future-Proof Architecture**: WordPress roadmap includes headless CMS, REST API expansion, and performance improvements

### Performance & Scalability

- Support for high-concurrency booking periods

- Responsive design for mobile and desktop

- Offline access to essential itinerary information### UC-01: Participant Enrollment- Dashboard views for registrations, revenue, and occupancy- **Market Longevity**: WordPress powers 43% of websites globally with continued growth trajectory

- Caching and optimization for large catalogs

**Actors:** Participant  

## Business Model

**Preconditions:** Offering published with available capacity  - Financial reporting and settlement exports- **Cost Efficiency**: Shared development costs across multiple white-label deployments

### Licensing Options

- **GPL Core Plugin**: Free community version via WordPress.org**Main Flow:**

- **Commercial Extensions**: Premium features for enterprise clients

- **White-Label Licensing**: Full customization rights for agencies and resellers1. Participant browses available experiences- Audit trails for all transactions and changes- **Maintenance Sustainability**: Large WordPress developer community ensures long-term support availability



### Feature Distribution2. Participant selects offering and completes registration

- Core booking and itinerary management in GPL version

- Advanced analytics, integrations, and customization in commercial version3. System validates capacity and creates enrollment- Multi-site support for white-label deployments

- White-label branding and multi-client management requires premium license

4. System sends confirmation email [FR-6.1]

## Implementation Phases

5. Itinerary shell created [FR-4.1]### Business Model & Licensing Framework

### Phase 1: Foundation (Weeks 1-4)

**Requirements:** FR-1.1, FR-1.2, FR-2.1, FR-2.2  

- WordPress plugin structure and security

- Basic experience and booking management**Cross-refs:** FR-1.1, FR-2.1, FR-2.5, FR-4.1, FR-6.1## Technical Requirements

- WooCommerce integration for payments

- User roles and permissions



### Phase 2: Core Features (Weeks 5-8)### UC-02: Experience Booking & Payment#### Dual Licensing Strategy

**Requirements:** FR-2.3, FR-3.1, FR-3.2, FR-4.1, FR-6.1  

- Inventory management and capacity tracking**Actors:** Participant, Payment Gateway  

- Participant portal and itinerary system

- Provider dashboard and availability sync**Preconditions:** Participant enrolled, items available  ### WordPress IntegrationThis plugin employs a **hybrid GPL/commercial licensing model** optimized for WordPress ecosystem compliance and enterprise deployment flexibility:

- Communication system (email/SMS)

**Main Flow:**

### Phase 3: Advanced Features (Weeks 9-12)

**Requirements:** FR-3.4, FR-4.2, FR-5.1, FR-8.1  1. Participant adds items to cart [FR-3.1]- Compatible with WordPress 6.4+ and WooCommerce 8.0+

- Complex pricing and bundle management

- Calendar export and external integrations2. Participant proceeds to checkout [FR-3.2]

- Reporting and analytics dashboard

- Mobile optimization and offline support3. Payment gateway processes payment [FR-3.2, FR-3.3]- Custom post types for experiences, bookings, and providers**GPL Core Plugin (WordPress.org)**



### Phase 4: Enterprise Features (Weeks 13-16)4. System creates booking records [FR-3.5]

**Requirements:** NFR-PERF.x, NFR-SEC.x, FR-7.3  

- Multi-site and white-label deployment5. System updates itinerary [FR-4.1]- Role-based access control with custom capabilities- **License**: GPL v2 or later (100% WordPress.org compliant)

- Advanced security and compliance features

- Performance optimization and scalability6. System sends confirmations [FR-6.1]

- Documentation and training materials

- Multi-site network support for enterprise deployments- **Distribution**: Free via WordPress.org plugin directory

## Development Standards

**Exceptions:**

### WordPress Compliance

- Follow WordPress coding standards and best practices- Payment failure: retry options provided- **Features**: Core experience management functionality, basic WooCommerce integration

- Plugin directory guidelines and security requirements

- Proper use of WordPress APIs and hooks- Capacity reached: waitlist offered [FR-2.5]

- Compatibility with major themes and plugins

### Security & Compliance- **Support**: Community forums, documentation, and issue tracking

### Testing Requirements

- Unit tests for core functionality**Cross-refs:** FR-3.1, FR-3.2, FR-3.3, FR-3.5, FR-4.1, FR-6.1

- Integration tests with WordPress/WooCommerce

- Security testing and vulnerability assessment- PCI DSS compliance through hosted payment processing- **Target Market**: Individual businesses, small organizations, developers

- Performance testing under load

### UC-03: Provider Availability Management

### Quality Assurance

- Code review processes**Actors:** Provider  - GDPR compliance with data export/deletion capabilities

- Automated testing in CI/CD pipeline

- Browser and device compatibility testing**Preconditions:** Provider onboarded and verified [FR-7.1]  

- Accessibility compliance validation

**Main Flow:**- Secure authentication with optional multi-factor support**Commercial Premium Extensions**

## Support & Maintenance

1. Provider logs into dashboard

### Community Support (GPL Version)

- WordPress.org forum support2. Provider updates availability for their services [FR-7.3]- Audit logging for all critical operations- **License**: Proprietary commercial licenses for premium add-ons and white-label deployments

- Documentation and tutorials

- Bug tracking and feature requests3. System validates changes and updates inventory [FR-2.3]



### Commercial Support4. System notifies relevant bookings of changes- **Distribution**: Direct sales, authorized reseller network, enterprise marketplace

- Priority email and phone support

- Professional services and customization

- Training and implementation assistance

- SLA commitments for enterprise clients**Cross-refs:** FR-2.3, FR-7.1, FR-7.3### Performance & Scalability- **Features**: Advanced analytics, premium integrations, white-label branding, priority support



---



## Getting Started### UC-04: Itinerary Export- Support for high-concurrency booking periods- **Support**: Dedicated support channels, SLA commitments, professional services



1. **Installation**: Download from WordPress.org or purchase commercial license**Actors:** Participant  

2. **Configuration**: Set up experience types, pricing, and policies

3. **Provider Setup**: Onboard partners and configure availability**Preconditions:** Confirmed bookings exist  - Responsive design for mobile and desktop- **Target Market**: Enterprise clients, agencies, managed service providers

4. **Testing**: Verify booking flows and payment processing

5. **Launch**: Go live with monitoring and support**Main Flow:**



## Contributing1. Participant requests calendar export [FR-4.2]- Offline access to essential itinerary information



We welcome contributions to the GPL core plugin. Please see [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines.2. System generates .ics file with timezone data



## License3. Participant downloads file for external calendar- Caching and optimization for large catalogs#### White-Label Deployment Rights



- Core plugin: GPL v2 or later

- Commercial extensions: Proprietary license

- See [LICENSE](LICENSE) for details**Cross-refs:** FR-4.2**Client Deployment Scenarios:**



### UC-05: Cancellation & Refund### Accessibility & Internationalization1. **GPL Deployment**: Clients may deploy and modify GPL core plugin under GPL terms

**Actors:** Participant, Payment Gateway  

**Preconditions:** Active booking exists  - WCAG 2.2 AA compliance2. **Commercial White-Label**: Premium licensing includes full white-label rights with custom branding

**Main Flow:**

1. Participant requests cancellation [FR-3.4]- Multi-language support with proper localization3. **Agency Reseller**: Authorized agencies may resell white-label deployments with appropriate licensing

2. System evaluates refund policy

3. System processes refund via payment gateway [FR-3.4]- Currency and timezone awareness4. **Enterprise Licensing**: Volume licensing available for multi-site enterprise deployments

4. System updates booking status and audit trail [FR-8.3]

5. System sends cancellation confirmation [FR-6.1]- Phone number validation with international formats



**Cross-refs:** FR-3.4, FR-6.1, FR-8.3**Distribution Rights & Restrictions:**



## Business Rules## Business Model- GPL core plugin: Full GPL redistribution rights maintained



- **BR-01** Capacity limits are enforced at booking time; overbooking triggers waitlist- Commercial extensions: Proprietary licensing restricts redistribution without authorization

- **BR-02** Refund policies are evaluated based on cancellation timing and item type

- **BR-03** Payment processing must maintain PCI compliance through hosted gateways### Licensing Options- White-label branding: Premium license includes trademark and branding usage rights

- **BR-04** Audit trails are immutable once created

- **BR-05** Emergency contacts must be accessible from all itinerary views- **GPL Core Plugin**: Free community version via WordPress.org- Support boundaries: Clear demarcation between community (GPL) and commercial support

- **BR-06** Multi-factor authentication requirements vary by user role and risk level

- **BR-07** Provider rate changes require organizer approval for existing bookings- **Commercial Extensions**: Premium features for enterprise clients

- **BR-08** SMS notifications require E.164 formatted phone numbers

- **BR-09** Calendar exports must include proper timezone information- **White-Label Licensing**: Full customization rights for agencies and resellers#### Pricing Strategy & Support Model

- **BR-10** Sensitive data access is logged and role-restricted

**Support Tiers:**

## Technical Requirements

### Feature Distribution- **Community Support**: Free via WordPress.org forums and documentation (GPL version)

### WordPress Integration

- Compatible with WordPress 6.4+ and WooCommerce 8.0+- Core booking and itinerary management in GPL version- **Standard Support**: Email support, updates, basic customization guidance (commercial licenses)

- Custom post types for experiences, bookings, and providers

- Role-based access control with custom capabilities- Advanced analytics, integrations, and customization in commercial version- **Premium Support**: Priority support, SLA commitments, phone support, professional services

- Multi-site network support for enterprise deployments

- White-label branding and multi-client management requires premium license- **Enterprise Support**: Dedicated account management, custom development, on-site consulting

### Security & Compliance

- PCI DSS compliance through hosted payment processing

- GDPR compliance with data export/deletion capabilities

- Secure authentication with optional multi-factor support## Implementation Phases**Marketplace Positioning:**

- Audit logging for all critical operations

- **WordPress.org**: Free GPL plugin establishes market presence and developer community

### Performance & Scalability

- Support for high-concurrency booking periods### Phase 1: Foundation (Weeks 1-4)- **Commercial Marketplace**: Premium features and support drive revenue generation

- Responsive design for mobile and desktop

- Offline access to essential itinerary information- WordPress plugin structure and security- **Partner Channel**: Authorized resellers and agencies expand market reach

- Caching and optimization for large catalogs

- Basic experience and booking management- **Enterprise Direct Sales**: High-value enterprise licensing and professional services

## Business Model

- WooCommerce integration for payments

### Licensing Options

- **GPL Core Plugin**: Free community version via WordPress.org- User roles and permissions#### Compliance & Legal Framework

- **Commercial Extensions**: Premium features for enterprise clients

- **White-Label Licensing**: Full customization rights for agencies and resellers**WordPress.org Compliance:**



### Feature Distribution### Phase 2: Core Features (Weeks 5-8)- 100% GPL licensing for core plugin ensures WordPress.org directory compliance

- Core booking and itinerary management in GPL version

- Advanced analytics, integrations, and customization in commercial version- Inventory management and capacity tracking- No artificial feature limitations or "freemium" restrictions in GPL version

- White-label branding and multi-client management requires premium license

- Participant portal and itinerary system- Community support and development transparency maintained

## Implementation Phases

- Provider dashboard and availability sync

### Phase 1: Foundation (Weeks 1-4)

**Requirements:** FR-1.1, FR-1.2, FR-2.1, FR-2.2  - Communication system (email/SMS)**Commercial License Compliance:**

- WordPress plugin structure and security

- Basic experience and booking management- Clear separation between GPL core and proprietary commercial extensions

- WooCommerce integration for payments

- User roles and permissions### Phase 3: Advanced Features (Weeks 9-12)- Premium features are genuine additions, not GPL feature restrictions



### Phase 2: Core Features (Weeks 5-8)- Complex pricing and bundle management- Commercial licensing terms clearly defined and legally compliant

**Requirements:** FR-2.3, FR-3.1, FR-3.2, FR-4.1, FR-6.1  

- Inventory management and capacity tracking- Calendar export and external integrations

- Participant portal and itinerary system

- Provider dashboard and availability sync- Reporting and analytics dashboard**Intellectual Property Protection:**

- Communication system (email/SMS)

- Mobile optimization and offline support- GPL core code: Open source with GPL copyleft requirements

### Phase 3: Advanced Features (Weeks 9-12)

**Requirements:** FR-3.4, FR-4.2, FR-5.1, FR-8.1  - Commercial extensions: Proprietary code with standard commercial IP protection

- Complex pricing and bundle management

- Calendar export and external integrations### Phase 4: Enterprise Features (Weeks 13-16)- Trademark: Company branding and white-label licensing clearly defined

- Reporting and analytics dashboard

- Mobile optimization and offline support- Multi-site and white-label deployment- Customer Data: Privacy and data protection compliance across all licensing models



### Phase 4: Enterprise Features (Weeks 13-16)- Advanced security and compliance features

**Requirements:** NFR-PERF.x, NFR-SEC.x, FR-7.3  

- Multi-site and white-label deployment- Performance optimization and scalability---

- Advanced security and compliance features

- Performance optimization and scalability- Documentation and training materials

- Documentation and training materials

## 1. Introduction

## Acceptance Criteria

## Development Standards

### AC-01: PCI Compliance

*Given* a participant ready to pay, *when* they enter payment details, *then* all card data is processed by hosted payment gateway without touching plugin servers.  ### 1.1 Purpose

**Cross-refs:** FR-3.2, NFR-SEC.1

### WordPress Compliance

### AC-02: Calendar Export

*Given* confirmed bookings exist, *when* participant exports calendar, *then* .ics file validates and imports correctly to major calendar applications.  - Follow WordPress coding standards and best practicesThis document defines the software requirements for a **WordPress plugin suite** that coordinates end‑to‑end guest/attendee experiences within the WordPress ecosystem: enrollment, lodging, activities, sessions/appointments, transport, payments, communications, and consolidated itineraries. The plugin leverages WordPress's extensible architecture and integrates seamlessly with WooCommerce and the broader WordPress plugin ecosystem. It is the contract between stakeholders and the delivery team and provides the baseline for design, implementation, testing, and acceptance. Requirements are structured per modern SRS practice (ISO/IEC/IEEE 29148). ([ISO][1])

**Cross-refs:** FR-4.2

- Plugin directory guidelines and security requirements

### AC-03: Capacity Management

*Given* concurrent booking attempts, *when* capacity limit is reached, *then* excess requests are automatically waitlisted without overbooking.  - Proper use of WordPress APIs and hooks### 1.2 Scope

**Cross-refs:** FR-2.5

- Compatibility with major themes and plugins

### AC-04: WCAG Compliance

*Given* core user interfaces, *when* tested with keyboard and screen readers, *then* all functionality meets WCAG 2.2 AA standards.  The WordPress plugin suite provides:

**Cross-refs:** NFR-A11Y.1

### Testing Requirements

### AC-05: Performance Standards

*Given* normal system load, *when* participants access pages, *then* load times do not exceed 2.5 seconds on mobile devices.  - Unit tests for core functionality* A **participant experience** (WordPress frontend/mobile-responsive) to enroll, plan, purchase, and view itineraries online and offline.

**Cross-refs:** NFR-PERF.1

- Integration tests with WordPress/WooCommerce* An **organizer dashboard** (WordPress admin integration) to configure offerings, capacities, pricing, policies, and communications.

## Development Standards

- Security testing and vulnerability assessment* A **provider portal** (custom WordPress roles/capabilities) for trusted partners to manage availability, confirmations, and settlements.

### WordPress Compliance

- Follow WordPress coding standards and best practices- Performance testing under load* **WooCommerce integration** for advanced ecommerce functionality including product catalogs, payment processing, and order management.

- Plugin directory guidelines and security requirements

- Proper use of WordPress APIs and hooks* **WordPress ecosystem integrations** for payments, messaging (email/SMS), mapping/geocoding, calendar export (.ics), and third-party services.

- Compatibility with major themes and plugins

### Quality Assurance* **White-label configuration system** enabling multi-client deployment with theme-level customization and branding.

### Testing Requirements

- Unit tests for core functionality- Code review processes

- Integration tests with WordPress/WooCommerce

- Security testing and vulnerability assessment- Automated testing in CI/CD pipeline### 1.3 Goals & success criteria

- Performance testing under load

- Browser and device compatibility testing

## Support & Maintenance

- Accessibility compliance validation* **Clarity:** Each requirement is testable, traceable, and unambiguous.

### Community Support (GPL Version)

- WordPress.org forum support* **Safety & compliance:** Baselines for security, privacy, accessibility, and payments are explicit and verifiable.

- Documentation and tutorials

- Bug tracking and feature requests## Support & Maintenance* **Scalability:** Support high concurrency during event peaks and straightforward onboarding of new providers.



### Commercial Support* **User trust:** Clear policies, offline access to key information, and reliable notifications.

- Priority email and phone support

- Professional services and customization### Community Support (GPL Version)

- Training and implementation assistance

- SLA commitments for enterprise clients- WordPress.org forum support### 1.4 Definitions & acronyms



---- Documentation and tutorials



## Getting Started- Bug tracking and feature requests* **Attendee / Participant** – End user engaging with an offering.



1. **Installation**: Download from WordPress.org or purchase commercial license* **Organizer** – Authorized staff configuring and operating the offering.

2. **Configuration**: Set up experience types, pricing, and policies

3. **Provider Setup**: Onboard partners and configure availability### Commercial Support* **Provider** – External partner supplying inventory (lodging, activity, transport, session, etc.).

4. **Testing**: Verify booking flows and payment processing

5. **Launch**: Go live with monitoring and support- Priority email and phone support* **Itinerary** – Consolidated timeline view for a participant’s confirmed items.



## Contributing- Professional services and customization* **SSO** – Single Sign‑On via OpenID Connect over OAuth 2.0. ([OpenID Foundation][2], [RFC Editor][3])



We welcome contributions to the GPL core plugin. Please see [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines.- Training and implementation assistance* **iCalendar** – Interoperable calendar file format (RFC 5545). ([IETF Datatracker][4])



## License- SLA commitments for enterprise clients



- Core plugin: GPL v2 or later### 1.5 Document conventions

- Commercial extensions: Proprietary license

- See [LICENSE](LICENSE) for details---

* **“Shall”** denotes a binding requirement; **“Should”** a strong recommendation.

## Getting Started* Requirement identifiers are **unique** and **cross‑referenceable**: FR‑x.y (functional), NFR‑CAT‑x (non‑functional), INT‑x (interfaces), DATA‑x (data), UC‑xx (use cases), ST‑xx (state models), BR‑xx (business rules), AC‑xx (acceptance).



1. **Installation**: Download from WordPress.org or purchase commercial license---

2. **Configuration**: Set up experience types, pricing, and policies

3. **Provider Setup**: Onboard partners and configure availability## 2. Stakeholders, Users, and Context

4. **Testing**: Verify booking flows and payment processing

5. **Launch**: Go live with monitoring and support### 2.1 Stakeholders & user classes



For detailed installation and configuration instructions, see the [Documentation](docs/) folder.* **U1 – Participant:** enrolls, books, pays, and manages itinerary.

* **U2 – Organizer:** configures offerings, inventory, pricing, and policies; manages exceptions.

## Contributing* **U3 – Provider:** manages availability/confirmations; views settlement data.

* **U4 – Finance/Back‑office:** reconciles payments, refunds, and partner commissions.

We welcome contributions to the GPL core plugin. Please see [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines.* **U5 – Support/Emergency:** issues announcements and urgent alerts.



## License### 2.2 Operating environment



- Core plugin: GPL v2 or later**WordPress Plugin Suite** compatible with WordPress 6.4+ and WooCommerce 8.0+. Responsive frontend (WordPress themes), mobile-optimized with Progressive Web App (PWA) capabilities via WordPress plugins. Multi-site compatible for enterprise deployments. Time‑zone and currency awareness, multi‑language UI using WordPress i18n/l10n framework and standard language tags. ([IETF Datatracker][5])

- Commercial extensions: Proprietary license

- See [LICENSE](LICENSE) for details### 2.3 System context (high‑level)

* **WordPress Core Integration:** Custom post types, taxonomies, user roles, and capabilities.
* **WooCommerce Integration:** Product management, cart/checkout flows, payment processing, and order lifecycle.
* **Plugin Ecosystem:** Leverages existing WordPress plugins for specialized functionality (payment gateways, SMS, mapping, etc.).
* **Inbound:** user identity (WordPress users/SSO), provider updates (availability, confirmations), WooCommerce payments, and messaging events.
* **Outbound:** WordPress notifications (email/SMS), calendar files (.ics), WooCommerce webhooks for booking/payment lifecycle.
* **White-label Framework:** Theme-level customization, plugin configuration panels, and multi-site deployment architecture.

### 2.4 Assumptions & dependencies

* **WordPress Environment:** WordPress 6.4+ with appropriate hosting infrastructure supporting plugin requirements.
* **WooCommerce Integration:** WooCommerce 8.0+ for ecommerce functionality; existing payment gateways and shipping methods.
* Trusted **payment service provider (PSP)** via WooCommerce payment gateways; the plugin does not process or store cardholder data. ([PCI Security Standards Council][6])
* SMS delivery via WordPress SMS plugins with reputable aggregators; phone numbers stored/formatted in **E.164**. ([ITU][7])
* Calendar export adheres to **RFC 5545** for broad client compatibility. ([IETF Datatracker][4])
* **Theme Compatibility:** Responsive WordPress themes with proper hook implementation for plugin integration.
* **Multi-site Capability:** WordPress multi-site network for enterprise and multi-client deployments.

### 2.5 WordPress Plugin Compliance & Licensing

#### WordPress.org Standards Compliance
- **Plugin Review Guidelines**: Full compliance with WordPress.org plugin directory requirements
- **Coding Standards**: Adherence to WordPress PHP, JavaScript, and CSS coding standards
- **Security Review**: Passes automated and manual security vulnerability assessments
- **GPL Compatibility**: WordPress-compatible licensing ensuring legal distribution rights

#### Commercial Licensing Framework
- **Dual Licensing Model**: GPL-compliant core with premium commercial features
- **White-Label Rights**: Full rebranding and customization rights for enterprise clients
- **Distribution Rights**: Unlimited client deployments under commercial license
- **Update Mechanism**: Secure update delivery system with license validation

#### Third-Party Integration Compliance
- **WooCommerce Compatibility**: Certified compatibility with WooCommerce extension guidelines
- **Plugin Ecosystem**: Tested compatibility with top 50 WordPress plugins
- **Theme Compatibility**: Universal theme support with graceful fallbacks
- **Hosting Compatibility**: Verified compatibility across major WordPress hosting providers

### 2.6 Out of scope (Release 1)

Airline ticketing, loyalty programs, and automatic translation of free‑text chat.

### 2.7 Contract Governance & Change Control

* **CG‑1** The SRS baseline **shall** be controlled via change requests (CRs) with impact analysis on scope, schedule, and cost. *(I)*
* **CG‑2** Each sprint/release **shall** have a **Definition of Ready** and **Definition of Done**; no work enters a sprint without DoR; release cannot ship without DoD met and RTM updated. *(I/T)*
* **CG‑3** UAT **shall** be executed in a staging environment matching production configs; all **AC‑xx** must pass before sign‑off. *(D/T)*
* **CG‑4** A **Support & Warranty** appendix **shall** define severity levels, response/restore targets, and escalation. *(I)*
* **CG‑5** **Exit/Termination**: at client's request, the team **shall** provide data export (machine‑readable) and instructions to deactivate licensing keys and purge telemetry. *(D/I)*

---

## 3. WordPress Plugin Architecture & White-Label Framework

### 3.1 Core Plugin Structure

The solution consists of a **modular plugin suite** built on WordPress architecture:

* **Main Plugin:** Core functionality, database schema, and WordPress integration
* **WooCommerce Extension:** Seamless integration with WooCommerce for product management and payments
* **Add-on Modules:** Specialized features (delivery management, appointment scheduling, provider portals)
* **Theme Integration Kit:** Pre-built templates and styling frameworks for rapid customization

### 3.2 WordPress Integration Patterns

* **Custom Post Types:** `experience_offering`, `itinerary_item`, `delivery_order`, `provider_profile`
* **Custom Taxonomies:** `experience_category`, `activity_type`, `location_group`, `provider_category`
* **User Roles & Capabilities:** `experience_participant`, `experience_organizer`, `experience_provider`, `experience_admin`
* **WordPress Hooks & Filters:** Extensive action/filter system for third-party customization
* **Settings API:** WordPress-native configuration panels for non-technical administrators

### 3.3 WooCommerce Integration Architecture

* **Product Integration:** Experience items as WooCommerce products with custom meta fields
* **Cart/Checkout Enhancement:** Custom cart logic for bundling and capacity management
* **Order Lifecycle:** Hooks into WooCommerce order statuses for booking confirmation workflows
* **Payment Gateway Compatibility:** Leverages existing WooCommerce payment gateways
* **Shipping Integration:** Custom shipping methods for delivery scheduling and location-based services

### 3.4 White-Label & Multi-Client Framework

* **Theme-Level Branding:** CSS customization framework with theme options panels
* **Configuration Presets:** Industry-specific configuration templates (missions, wellness, conferences)
* **Multi-Site Deployment:** WordPress network architecture for enterprise multi-client management
* **Plugin Licensing System:** Secure licensing with client-specific feature activation
* **API Customization:** Client-specific API endpoints and webhook configurations

### 3.5 Extensibility & Developer Framework

* **WordPress Plugin Standards:** Follows WordPress coding standards and plugin development best practices
* **Hook Documentation:** Comprehensive developer documentation for customization points
* **Child Plugin Support:** Framework for client-specific customizations without core modifications
* **Third-Party Integrations:** Standardized patterns for integrating additional WordPress plugins
* **REST API Extensions:** Custom endpoints extending WordPress REST API for mobile/headless implementations

---

## 4. Functional Requirements (FR)

> **Verification codes:** **T**est, **D**emonstration, **I**nspection, **A**nalysis.

### 4.1 WordPress Integration & Access Control (FR‑1.\*)

* **FR‑1.1** The plugin **shall** integrate with WordPress user management and support account creation via WordPress registration, login via WordPress authentication, and **SSO** using WordPress SSO plugins (OpenID Connect). *(T)* ([OpenID Foundation][2])
* **FR‑1.2** The plugin **shall** implement custom WordPress user roles: `experience_participant`, `experience_organizer`, `experience_provider`, `experience_finance`, `experience_support` with appropriate capabilities. *(I/T)*
* **FR‑1.3** The plugin **shall** support configurable **multi‑factor authentication (MFA)** integration via WordPress MFA plugins by role/region. *(T)* Guidance aligns to NIST SP 800‑63B‑4 assurance levels. *(A)* ([NIST Publications][8])
* **FR‑1.4** The plugin **shall** maintain audit logs using WordPress logging standards for authentication, role changes, and privileged actions. *(T)*
* **FR‑1.5** The plugin **shall** support WordPress multi-site network deployment with role synchronization across sites. *(T)*

### 4.2 WordPress Content Management & Inventory (FR‑2.\*)

* **FR‑2.1** Organizers **shall** create offerings using WordPress custom post type `experience_offering` with title, description, dates, locations, capacities, and policies via WordPress admin interface. *(T)*
* **FR‑2.2** Organizers **shall** define inventory items using custom post type `inventory_item` of types **Lodging / Activity / Transport / Session** with schedules, capacities, pricing rules, and blackout dates. *(T)*
* **FR‑2.3** Providers **shall** manage their listings via WordPress provider dashboard; changes update availability in near‑real time using WordPress hooks. *(D/T)*
* **FR‑2.4** The plugin **shall** support **WooCommerce product bundles** integration for combined lodging + activities + sessions with composite policies and totals. *(A/T)*
* **FR‑2.5** The plugin **shall** enforce capacities using WordPress custom fields and maintain **waitlists** with automated promotion via WordPress cron jobs. *(T)*
* **FR‑2.6** The plugin **shall** support WordPress taxonomy-based categorization and filtering of offerings and inventory items. *(T)*

### 4.3 WooCommerce Integration: Search, Cart, Booking & Checkout (FR‑3.\*)

* **FR‑3.1** Participants **shall** search and filter experience items using WordPress/WooCommerce search with custom taxonomies, add items to WooCommerce cart, and proceed to WooCommerce checkout. *(T)*
* **FR‑3.2** Checkout **shall** leverage **WooCommerce payment gateways** with hosted payment fields/pages ensuring **SAQ‑A** scope; the plugin **shall not** store/process PAN. *(I/T)* Aligns with PCI DSS v4.0.1. *(A)* ([PCI Security Standards Council][6])
* **FR‑3.3** Where required by issuers/region, the plugin **shall** support **EMV® 3‑D Secure 2.x** flows via WooCommerce payment gateway capabilities. *(T)* ([EMVCo][9])
* **FR‑3.4** The plugin **shall** extend WooCommerce order management to support item‑level cancellation and **refunds** per policy; fees and non‑refundable items are managed via WooCommerce order notes. *(T)*
* **FR‑3.5** On successful WooCommerce order completion, **experience booking records** are created via WordPress action hooks and confirmations issued; failed orders provide retry options through WooCommerce. *(T)*
* **FR‑3.6** The plugin **shall** integrate with WooCommerce inventory management for real-time capacity tracking. *(T)*

### 4.4 Itinerary & Calendar (FR‑4.\*)

* **FR‑4.1** The system **shall** present a consolidated **itinerary timeline** in local time with day‑by‑day views, maps, and quick actions. *(T/A)*
* **FR‑4.2** The system **shall** export selected items or the full itinerary as **.ics** files; recurring elements use RFC‑compliant RRULEs and time zones. *(T)* ([IETF Datatracker][4])
* **FR‑4.3** The system **shall** provide **offline access** to the itinerary on mobile with cached essentials (contacts, directions, policy notes). *(D/T)*

### 4.5 Scheduling & Forms (FR‑5.\*)

* **FR‑5.1** The system **shall** support **appointment/session scheduling** with time slots, intake forms, and consent collection. *(T)*
* **FR‑5.2** Where health‑related data is collected, the system **shall** restrict access to authorized roles, encrypt at rest, and log all access. *(T)* (See NFR‑PRV‑2.) ([HHS.gov][10])

### 4.6 Communications & Notifications (FR‑6.\*)

* **FR‑6.1** The system **shall** send confirmations, reminders, and updates via **email and SMS**; phone numbers use **E.164** format. *(T)* ([ITU][7])
* **FR‑6.2** Organizers **shall** broadcast announcements to selected cohorts (e.g., by date, location, role). *(D/T)*
* **FR‑6.3** The system **shall** support **urgent alerts** (email/SMS/push) with delivery reporting. *(T)*

### 4.7 Provider & Partnership Management (FR‑7.\*)

* **FR‑7.1** Providers **shall** onboard with profile, verification documents, and payout details. *(T)*
* **FR‑7.2** The system **shall** manage **negotiated rate plans and commissions** with effective dates and audit history. *(I/T)*
* **FR‑7.3** The system **should** support **API‑based** availability/confirmation with providers when compatible, with **webhook** callbacks. *(A/T)* (Industry schemas such as OpenTravel may be used when partners support them.) ([Open Travel][11])

### 4.8 Admin, Reporting & Audit (FR‑8.\*)

* **FR‑8.1** Organizers **shall** access dashboards for registrations, occupancy, revenue, commissions, and refunds. *(D)*
* **FR‑8.2** Finance **shall** export settlements and payout reports (CSV). *(T)*
* **FR‑8.3** The system **shall** maintain **immutable audit trails** for data changes and financial events. *(T)*

### 4.9 Safety & Policy (FR‑9.\*)

* **FR‑9.1** The system **shall** display **emergency contacts** and policy guidance within itineraries. *(I/T)*
* **FR‑9.2** The system **shall** capture **versioned acceptance** of terms/waivers and store evidence of consent. *(T)*

### 4.10 Storefront & On-Site Delivery (FR-10.\*)

**Overview.** Participants can purchase goods/services via WooCommerce integration for delivery to their current lodging or a selected handoff point within a configurable time window. Orders appear in the itinerary and follow a tracked delivery lifecycle.

#### Catalog & Cart

* **FR-10.1** The plugin **shall** extend WooCommerce product catalogs with delivery-specific categories, custom fields for delivery windows, stock status, and eligibility rules via custom meta fields. *(T)*
* **FR-10.2** The plugin **shall** integrate with WooCommerce cart to add delivery items with quantity, variants, add-ons, and delivery window selection via custom cart item data. *(T)*
* **FR-10.3** The plugin **shall** validate item eligibility using WordPress hooks during cart validation for participant's location, program dates, and vendor coverage area. *(T/A)*

#### Location & Delivery Windows

* **FR-10.4** The plugin **shall** use the participant's **current lodging location** from custom user meta (or chosen handoff spot) to calculate delivery options and fees; location use requires explicit consent via WordPress privacy framework. *(T/I)*
* **FR-10.5** The plugin **shall** support **time-window delivery** using custom post type `delivery_window` with configurable slot length, cutoff times, and capacity per slot. *(T)*
* **FR-10.6** The plugin **shall** handle delivery to: (a) front desk, (b) room/door where allowed, (c) designated lobby/concierge pickup, or (d) outdoor meet-point with live ETA via custom delivery status system. *(D/T)*

#### WooCommerce Checkout & Payment

* **FR-10.7** Storefront orders **shall** use WooCommerce checkout flow as in FR-3.2; delivery fees, service charges, and tips (if enabled) are itemized as order line items. *(T/I)*
* **FR-10.8** The plugin **shall** support WooCommerce coupon system with delivery-specific restrictions and stack rules without affecting other booking types. *(T/A)*

#### Order Lifecycle & Tracking

* **FR-10.9** The plugin **shall** create a custom post type **DeliveryOrder** linked to WooCommerce orders with status transitions: *Queued → Packed → OutForDelivery → Arrived → Delivered*; exception states: *Delayed, Failed, Cancelled, Returned*. *(T)*
* **FR-10.10** The plugin **shall** display **live ETA** and courier progress via WordPress admin interface and frontend dashboard with status update notifications. *(D/T)*
* **FR-10.11** The plugin **shall** record **proof of delivery** using custom meta fields (PIN/QR scan, recipient name, concierge signature, photo attachment) linked to the delivery order record. *(T/I)*
* **FR-10.12** The plugin **shall** add delivery as **ItineraryItem** custom post type with window, location, vendor contact, and instructions; changes trigger WordPress hooks for itinerary updates. *(T)*

#### Exceptions, Changes, and Refunds

* **FR-10.13** The plugin **shall** support participant-initiated **order edits/cancellations** via WooCommerce order management until configured cutoff; after cutoff, cancellation rules and fees apply per WooCommerce settings. *(T)*
* **FR-10.14** The plugin **shall** handle **substitutions** using custom product relationships with explicit participant approval unless pre-approved substitution lists exist in custom meta. *(T)*
* **FR-10.15** The plugin **shall** support **partial and full refunds** via WooCommerce refund system for undeliverable items per policy, linked to payment gateway flows. *(T)*

#### Vendor & Courier Operations

* **FR-10.16** Vendors **shall** manage storefront inventory via WordPress vendor dashboard with custom post types for stock, pick/pack status, slot capacity, and cutoff rules. *(D/T)*
* **FR-10.17** Couriers **shall** receive routed delivery assignments via WordPress mobile-responsive interface with QR/PIN verification and status updates. *(D/T)*
* **FR-10.18** The plugin **should** allow **multi-vendor** orders using WooCommerce multi-vendor architecture; each vendor leg is tracked and settled independently under one customer receipt. *(A/T)*

### 4.11 White-Label Configuration & Multi-Client Management (FR-11.\*)

#### Theme Integration & Branding

* **FR-11.1** The plugin **shall** provide a comprehensive **theme customization framework** with WordPress Customizer integration for colors, fonts, logos, and layout options. *(T)*
* **FR-11.2** The plugin **shall** support **CSS/SCSS customization** with safe upgrade paths and child theme compatibility for advanced branding requirements. *(T)*
* **FR-11.3** The plugin **shall** include **pre-built template variations** for different industries (missions, wellness, conferences, tours) selectable via WordPress admin. *(D/T)*

#### Configuration Management

* **FR-11.4** The plugin **shall** provide **industry-specific configuration presets** that automatically configure workflows, terminology, and feature sets appropriate to the client's niche. *(T)*
* **FR-11.5** The plugin **shall** support **feature toggling** via WordPress admin to enable/disable functionality modules based on client requirements and licensing. *(T)*
* **FR-11.6** The plugin **shall** maintain **configuration versioning** to track changes and support rollback of configuration modifications. *(T)*

#### Multi-Site & Enterprise Deployment

* **FR-11.7** The plugin **shall** support **WordPress multi-site network** deployment with centralized plugin management and site-specific configuration inheritance. *(T)*
* **FR-11.8** The plugin **shall** provide **client-specific subdomain** or domain mapping capabilities integrated with WordPress multi-site domain mapping. *(T)*
* **FR-11.9** The plugin **shall** support **centralized user management** across multi-site networks with role synchronization and single sign-on capabilities. *(T)*

#### Licensing & Client Management

* **FR-11.10** The plugin **shall** implement a **secure licensing system** with client-specific activation keys and feature validation integrated with WordPress update mechanisms. *(T)*
* **FR-11.11** The plugin **shall** provide **usage analytics and reporting** for enterprise clients via WordPress admin dashboard with white-label branding. *(D/T)*
* **FR-11.12** The plugin **shall** support **automatic updates** with client-specific update channels and rollback capabilities for enterprise deployments. *(T)*

---

## 5. Data Requirements (DATA‑x)

### 5.1 Core entities (selected)

* **DATA‑1** **Offering**: id, title, description, date range(s), locations, policies (versioned).
* **DATA‑2** **InventoryItem**: id, type (Lodging/Activity/Transport/Session), schedule (ISO‑8601/RRULE), capacity, pricing rules, blackout dates.
* **DATA‑3** **Booking**: id, participant id, items\[], status, totals (amount/currency), policy snapshot.
* **DATA‑4** **Payment/Refund**: PSP references, method, auth/capture status, 3DS result metadata (**no PAN**). ([PCI Security Standards Council][6])
* **DATA‑5** **ItineraryItem**: id, type, start/end (with time zone), location, notes.
* **DATA‑6** **Provider**: profile (legal name, contact), verification docs, payout details.
* **DATA‑7** **User**: name, email, **phone (E.164)**, locale (language tag), role(s). ([ITU][7], [IETF Datatracker][5])
* **DATA‑8** **Document**: waivers/consents, versions, signatures and timestamps.
* **DATA‑9** **AuditEvent**: actor, action, resource, before/after, timestamp, ip/device.
* **DATA-10** **CatalogItem**: `CatalogItemId`, `Title`, `Desc`, `Category`, `Price`, `TaxClass`, `Fees[]`, `Options[]`, `Images[]`, `VendorId`, `EligibilityRules` (JSON), `StockOnHand`, `BackorderPolicy`.
* **DATA-11** **DeliveryWindow**: `WindowId`, `VendorId`, `Start`, `End`, `Capacity`, `CutoffAt`, `Fee`, `AreaPolygon` (geojson), `Constraints` (e.g., "no glass bottles").
* **DATA-12** **DeliveryOrder**: `OrderId`, `BookingId?`, `UserId`, `Items[] {CatalogItemId, Qty, Price, SubstitutionPolicy}`, `WindowId`, `DeliveryAddress` (lodging/meet-point), `GeoHint` (optional lat/lng), `Status`, `CourierId?`, `Proof[]` (photo hash, signature, PIN/QR), `Notes`, `Fees`, `Tip`, `Totals`.
* **DATA-13** **Courier**: `CourierId`, `VendorId`, `Name`, `Phone (E.164)`, `VehicleType`, `Active`, `LastKnownLocation?`.
* **DATA-14** **SubstitutionRule**: `RuleId`, `CatalogItemId`, `ApprovedAlternatives[]`, `RequiresApproval` (bool).
* **DATA-15** **DeliveryEvent** (for audit/telemetry): `EventId`, `OrderId`, `Type`, `Timestamp`, `Actor` (system/vendor/courier/user), `Payload`.

### 5.2 Data quality, retention, and subject rights

* **DATA‑10** Collect only **minimum necessary** personal data with clear purpose disclosure; retention is configurable per class. *(I)*

### 5.3 WordPress Database Schema Requirements

* **DATA‑WP‑1** All custom database tables **shall** use WordPress `$wpdb->prefix` for table naming consistency and multisite compatibility. Custom table creation **shall** follow WordPress database design patterns with proper indexes, charset (utf8mb4), and collation (utf8mb4_unicode_ci). Database operations **shall** use WordPress `$wpdb` class for query preparation and sanitization. *(T)*
* **DATA‑11** Provide **export/correction/deletion** flows for user data where required by law (e.g., GDPR/CCPA). *(T)* ([European Commission][12], [California DOJ][13])

### 5.3 Data Retention & Deletion

| Data Class                      | Retention                            | Disposal Method                   | Lawful Basis / Notes                       |
| ------------------------------- | ------------------------------------ | --------------------------------- | ------------------------------------------ |
| **Booking/Audit (DATA‑3/9/15)** | 24 months after completion           | DB purge + log rotation           | Legitimate interest / accounting           |
| **Payments/Refunds (DATA‑4)**   | Per PSP/finance (e.g., 7 years)      | Tokenized references only         | PCI – platform stores no PAN; SAQ‑A scope. |
| **Proof of Delivery (DATA‑12)** | 30–90 days                           | Media deletion w/ key destruction | NFR‑PRV‑D2 privacy minimization            |
| **Consents/Waivers (DATA‑8)**   | As long as required by program/legal | Versioned archive                 | Evidence of consent                        |

* **PRV‑R0** Users **shall** be able to request access/correction/deletion per **NFR‑PRV‑1**; deletions cascade to caches/backups at the next retention cycle. *(T)*

---

## 6. External Interface Requirements (INT‑x)

### 6.1 WordPress & theme interfaces (INT‑WP‑x)

* **INT‑WP‑1** Plugin UIs **shall** integrate seamlessly with WordPress admin interface using WordPress UI standards and be responsive and keyboard‑accessible; target **WCAG 2.2 AA** conformance. *(T)* ([W3C][14])
* **INT‑WP‑2** Frontend interfaces **shall** be theme-agnostic with proper WordPress hook implementation and fallback templates for unsupported themes. *(T)*
* **INT‑WP‑3** The plugin **shall** provide comprehensive **template override system** allowing themes to customize appearance without plugin modifications. *(T)*
* **INT‑WP‑4** Error states shall integrate with WordPress error handling and be recoverable; emergency contacts shall be accessible from itinerary views. *(T)*
* **INT‑WP‑HOOKS‑1** Plugin **shall** provide comprehensive documentation of all available WordPress action and filter hooks for third-party integration, including hook parameters, usage examples, and backward compatibility guidelines. Plugin **shall** implement standardized hook naming conventions and deprecation migration strategies. *(T)*

### 6.2 WordPress REST API & Integration (INT‑API‑x)

* **INT‑API‑1** Plugin APIs **shall** extend **WordPress REST API** with custom endpoints secured by **WordPress nonces and capabilities**; user authentication via **WordPress sessions and cookies**. *(T)* ([RFC Editor][3], [OpenID Foundation][2])
* **INT‑API‑2** API endpoints **shall** implement **WordPress transients** for caching, **idempotency keys** for POST/PUT, **rate limits** via plugin framework, and **webhooks** for booking/payment lifecycle using WordPress action hooks. *(T)*
* **INT‑API‑3** API design and controls align with **OWASP API Security Top 10 (2023)** and WordPress security best practices including capability checks and nonce verification. *(I/T)* ([OWASP Foundation][15])

### 6.2.1 WooCommerce High-Performance Order Storage (HPOS) Integration (INT‑WC‑HPOS‑x)

* **INT‑WC‑HPOS‑1** Plugin **shall** declare HPOS compatibility using `FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true)` and support both traditional `wp_posts` order storage and dedicated HPOS tables (`wp_wc_orders`, `wp_wc_order_addresses`, `wp_wc_order_operational_data`, `wp_wc_orders_meta`). *(T)*
* **INT‑WC‑HPOS‑2** Order data access **shall** use WooCommerce CRUD APIs (`wc_get_order()`, `$order->update_meta_data()`, `$order->save()`) instead of direct WordPress post/postmeta functions to ensure compatibility with both storage backends. *(T)*
* **INT‑WC‑HPOS‑3** Plugin **shall** detect active storage backend using `OrderUtil::custom_orders_table_usage_is_enabled()` and implement appropriate query strategies for optimal performance with HPOS tables. *(T)*
* **INT‑WC‑HPOS‑4** Admin interface metaboxes **shall** support both legacy post edit screens and new HPOS order edit screens using unified screen detection and order object handling. *(T)*

### 6.3 WooCommerce Payment Integration (INT‑PAYS‑x)

* **INT‑PAYS‑1** Payment processing **shall** leverage **WooCommerce payment gateways** ensuring **SAQ‑A** scope through hosted payment fields/pages; 3‑D Secure 2.x supported per gateway/issuer policy. *(T)* ([PCI Security Standards Council][6], [EMVCo][9])
* **INT‑PAYS‑2** The plugin **shall** extend WooCommerce order hooks for booking confirmation workflows and custom order statuses for experience management. *(T)*

### 6.4 WordPress Plugin Ecosystem Integration (INT‑ECO‑x)

* **INT‑ECO‑1** The plugin **shall** provide **documented hooks and filters** for third-party plugin integration following WordPress plugin development standards. *(T)*
* **INT‑ECO‑2** Calendar export **shall** integrate with WordPress calendar plugins and export `.ics` per **RFC 5545**; include **VTIMEZONE** when local times and DST apply. *(T)* ([IETF Datatracker][4])
* **INT‑ECO‑3** The plugin **shall** support integration with popular WordPress **SEO plugins** (Yoast, RankMath) for proper meta data and schema markup. *(T)*
* **INT‑ECO‑4** The plugin **shall** integrate with WordPress **backup plugins** ensuring complete data backup including custom tables and configurations. *(T)*

### 6.5 WordPress Messaging & Communication (INT‑MSG‑x)

* **INT‑MSG‑1** Email integration **shall** leverage WordPress **wp_mail()** function with support for SMTP plugins; SMS via WordPress SMS plugins with delivery reporting; **E.164** number formatting enforced. *(T)* ([ITU][7])
* **INT‑MSG‑2** The plugin **shall** integrate with WordPress **notification plugins** for enhanced delivery methods including push notifications and in-app messaging. *(T)*

### 6.6 Multi-Site & Enterprise Interfaces (INT‑MS‑x)

* **INT‑MS‑1** Multi-site deployment **shall** leverage **WordPress network APIs** for centralized management with site-specific configuration inheritance. *(T)*
* **INT‑MS‑2** The plugin **shall** support **WordPress user network** synchronization and cross-site authentication for enterprise deployments. *(T)*
* **INT‑MS‑3** Enterprise analytics **shall** integrate with WordPress **multisite reporting** frameworks and support data aggregation across network sites. *(T)*

### 6.7 Storefront & Delivery Interfaces (INT‑DEL‑x)

#### INT-DEL-1 Vendor API (optional if not using portal)

* `POST /vendors/{id}/slots` (create/update **DeliveryWindow**s)
* `POST /vendors/{id}/catalog` (bulk upsert **CatalogItem**s & stock)
* `POST /delivery/orders/{id}/status` (Packed/OutForDelivery/Arrived/Delivered/Failed with reason codes)
* **Webhooks**: `delivery.order.created`, `delivery.order.updated`, `delivery.order.failed`, `delivery.order.refunded`
* **Security**: OAuth 2.0 (client credentials) + signed webhooks (HMAC w/ timestamp & nonce).

#### INT-DEL-2 Courier App/Endpoints

* `POST /courier/{id}/status` (shift on/off, capacity)
* `POST /delivery/orders/{id}/handoff` (QR/PIN verification, photo, signature)
* Optional **location pings** (rate-limited) to compute ETA; not required if privacy settings disable background location.

#### INT-DEL-3 Cart/Checkout

* Reuse **INT-PAYS-1** (hosted payment) and **INT-API-1** (idempotency keys, rate limits) for storefront orders; delivery fees appear as line items.

---

## 7. Non‑Functional Requirements (NFR‑x)

### 7.1 Security (NFR‑SEC‑x)

* **NFR‑SEC‑1** Apply **OWASP ASVS 4.0.3 Level 2** controls across authentication, session management, access control, input validation, cryptography, error handling, and logging. *(I/T)* ([OWASP Foundation][16])
* **NFR‑SEC‑2** **MFA** policy configurable per role/region; support phishing‑resistant authenticators where feasible per **NIST SP 800‑63B‑4**. *(A/T)* ([NIST Publications][8])
* **NFR‑SEC‑3** Encrypt data in transit (TLS 1.2+) and at rest (managed keys/KMS/HSM); rotate secrets centrally. *(I/T)*
* **NFR‑SEC‑4** Implement API‑level **authorization checks** to prevent BOLA/BFLA; enforce rate limiting/resource quotas. *(T)* Aligns to **OWASP API Top 10 (2023)**. ([OWASP Foundation][15])
* **NFR‑SEC‑5** Penetration testing annually; continuous SCA/SAST/DAST with remediation SLAs. *(I/T)*
* **NFR‑SEC‑DISC‑1** Establish comprehensive **security vulnerability disclosure policy** with dedicated security contact email (security@company.com), PGP key for encrypted communication, and **coordinated disclosure timeline**: Critical vulnerabilities (24h acknowledgment, 90d disclosure), High (48h acknowledgment, 120d disclosure), Medium/Low (7d acknowledgment, 180d disclosure). *(D/I)*
* **NFR‑SEC‑DISC‑2** Implement **vulnerability response framework** with severity classification (CVSS 3.1), security advisory publication process, patch development and testing procedures, and WordPress.org plugin directory security notification compliance. *(D/I)*

### 7.2 Privacy & regulatory (NFR‑PRV‑x)

* **NFR‑PRV‑1** Provide workflows for **access, correction, deletion, and limitations** of personal data where applicable (GDPR, CCPA/CPRA). *(T)* ([European Commission][12], [California DOJ][13])
* **NFR‑PRV‑2** If **health‑related data** is processed, implement safeguards per **HIPAA Security Rule** (admin/physical/technical), and log all access to ePHI. *(I/T)* ([HHS.gov][10])

### 7.3 Accessibility (NFR‑A11Y‑x)

* **NFR‑A11Y‑1** Conform to **WCAG 2.2 AA** including new 2.2 criteria (e.g., Focus Not Obscured, Focus Appearance, Target Size). *(T)* Use WAI techniques/understanding docs during implementation reviews. *(I)* ([W3C][17])

### 7.4 Performance & scalability (NFR‑PERF‑x)

* **NFR‑PERF‑1** P95 **page load** ≤ **2.5s** on mid‑tier mobile over 4G; P95 **API latency** ≤ **300ms** read and ≤ **700ms** write under normal load. *(T)*
* **NFR‑PERF‑2** Support ≥ **5,000** concurrent participant sessions during peak check‑in windows. *(A/T)*
* **NFR‑PERF‑WP‑1** WordPress-specific performance targets: **≤ 50 database queries per page**, **≤ 64MB memory usage per request**, implement WordPress transient caching for frequently accessed data with appropriate cache expiration. *(T)*

### 7.5 Reliability & availability (NFR‑REL‑x)

* **NFR‑REL‑1** Monthly uptime ≥ **99.5%**; **RPO ≤ 24h**, **RTO ≤ 4h** for critical services. *(A/I)*
* **NFR‑REL‑2** Graceful degradation for external dependency outages (PSP, SMS, maps) with retries and operator alerts. *(T)*

### 7.6 Observability (NFR‑OBS‑x)

* **NFR‑OBS‑1** Centralized structured logs (auth, access control decisions, booking changes, financial events) with correlation ids. *(I/T)*
* **NFR‑OBS‑2** Metrics for availability, latency, error rates, and throughput with alerting thresholds. *(T)*

### 7.7 Internationalization (NFR‑I18N‑x)

* **NFR‑I18N‑1** Language negotiation uses **BCP 47** tags; all dates/times/currencies localized. *(T)* ([IETF Datatracker][5])
* **NFR‑I18N‑2** Phone numbers stored and validated using **E.164** format. *(T)* ([ITU][7])

### 7.8 Storefront & Delivery Non-Functional Requirements (NFR‑DEL‑x)

#### Security & Privacy

* **NFR-SEC-D1** Delivery handoff **shall** require QR/PIN and server-side verification; failed attempts are rate-limited and logged. *(T)*
* **NFR-PRV-D1** **Location use is opt-in** with clear purpose and retention; participants can switch to a non-GPS handoff (front desk/lobby) at any time. *(I/T)*
* **NFR-PRV-D2** If photos are used for proof, images are minimized (no faces when feasible), encrypted at rest, and retained only per policy. *(I/T)*

#### Performance & Reliability

* **NFR-PERF-D1** Delivery ETA updates visible within **≤ 10s** of courier status change under normal network conditions. *(T)*
* **NFR-REL-D1** Slot allocation **shall** be atomic to prevent overbooking; concurrent checkouts must not exceed slot capacity. *(T/A)*
* **NFR-REL-D2** If the vendor or courier API is unavailable, the system **shall** queue updates and notify the participant of delays with revised ETA. *(T)*

### 7.10 PCI SAQ-A Hardening & CSP

* **PAYS‑CSP‑1** Checkout/account pages **shall** enforce **Content‑Security‑Policy** disallowing inline script; 3rd‑party scripts allowlisted only where essential; **Subresource Integrity** used for static assets. *(T/I)*
* **PAYS‑ELIG‑2** A maintained **SAQ‑A eligibility checklist** **shall** confirm that no PAN is processed/stored/transmitted; hosted fields/pages only; PSP AOC on file. *(I)*

---

## 8. Detailed Use‑Case Specifications (UC‑xx)

> **Format:** Purpose • Actors • Preconditions • Trigger • Main Success Scenario • Alternate/Exception Flows • Postconditions • Business Rules (BR‑xx) • Data • Cross‑refs.

### UC‑01 Participant Enrollment

* **Actors:** Participant (primary)
* **Preconditions:** Offering published; capacity available; identity provider reachable.
* **Trigger:** Participant selects “Enroll.”
* **Main Success Scenario:**

  1. System displays enrollment form with locale/time‑zone defaults. \[FR‑2.1, FR‑4.1]
  2. Participant authenticates (email/password or SSO). \[FR‑1.1]
  3. If required, MFA challenge is completed. \[FR‑1.3; NFR‑SEC‑2] ([NIST Publications][8])
  4. Participant accepts policies/waivers (versioned). \[FR‑9.2]
  5. Enrollment created; itinerary shell opened; confirmation sent. \[FR‑4.1, FR‑6.1]
* **Alternates/Exceptions:**
  A1) **Capacity reached** → waitlist offer; auto‑promote on availability. \[FR‑2.5]
  A2) **SSO profile incomplete** → prompt for required attributes; continue. \[FR‑1.1]
  A3) **MFA failure** → retry; lockout after N attempts; notify. \[FR‑1.3]
* **Postconditions:** Enrollment **Active** or **Waitlisted**; audit log written. \[FR‑8.3]
* **Data:** DATA‑User, DATA‑Offering, DATA‑Document, DATA‑AuditEvent.

### UC‑02 Configure Offering & Inventory (Organizer)

* **Actors:** Organizer
* **Preconditions:** Organizer has permission; contracts/policies defined.
* **Main Success Scenario:**

  1. Create offering (title, description, locations, date range, policies). \[FR‑2.1]
  2. Add **Lodging/Activity/Transport/Session** items with schedules (RRULE where applicable), capacities, pricing, blackout dates. \[FR‑2.2]
  3. Associate providers and negotiated rates/commissions (effective‑dated). \[FR‑7.2]
  4. Publish offering and inventory (draft → published). \[FR‑2.1]
* **Alternates/Exceptions:**
  A1) **Provider via API** → sync availability; organizer can override with justification note. \[FR‑7.3]
  A2) **Capacity conflicts** → validation highlights conflicts; organizer resolves and republishes.
* **Postconditions:** Offering visible to eligible users; search and booking enabled.
* **Data:** DATA‑Offering, DATA‑InventoryItem, DATA‑Availability, DATA‑Price, DATA‑Provider, DATA‑Contract.

### UC‑03 Search → Cart → Checkout → Confirmation

* **Actors:** Participant; PSP
* **Preconditions:** Items available; PSP reachable.
* **Main Success Scenario:**

  1. Search filters items; Participant adds to cart. \[FR‑3.1]
  2. Review cart: totals, policies, refund windows. \[FR‑3.4]
  3. **Hosted payment** fields/page displayed; platform does not handle PAN. \[FR‑3.2] (PCI DSS) ([PCI Security Standards Council][6])
  4. **3‑D Secure** flow triggered where required; challenge or frictionless completes. \[FR‑3.3] ([EMVCo][9])
  5. Authorization succeeds; booking records created; confirmations sent; itinerary updated. \[FR‑3.5, FR‑6.1, FR‑4.1]
* **Alternates/Exceptions:**
  A1) **Authorization failure** → retry or alternate method; cart retained.
  A2) **Capacity race** → reprice or waitlist offer; Participant confirms. \[FR‑2.5]
* **Postconditions:** Bookings **Confirmed** (or **ProviderPending** if confirmation is required).
* **Data:** DATA‑Booking, DATA‑Payment, DATA‑ItineraryItem.

### UC‑04 Provider Fulfillment & Availability Sync

* **Actors:** Provider
* **Preconditions:** Provider has access; pending bookings exist.
* **Main Success Scenario:**

  1. Provider views new bookings and **confirms/declines** within SLA. \[FR‑2.3]
  2. Availability updates automatically on action. \[FR‑2.3]
  3. If declined, system offers alternatives or waitlist autopromotion. \[FR‑2.5]
* **Alternates:** API‑connected provider confirms via webhook (when supported). \[FR‑7.3]
* **Postconditions:** Status transitions recorded; audit updated. \[FR‑8.3]

### UC‑05 Schedule a Session/Appointment (with Forms & Consent)

* **Actors:** Participant, Organizer, Provider (e.g., clinic)
* **Preconditions:** Intake forms and consents configured; slot capacity available.
* **Main Success Scenario:**

  1. Participant chooses a service and time slot; pre‑visit form is presented. \[FR‑5.1]
  2. Participant submits form and consents; restricted fields protected. \[FR‑5.2]
  3. Reminders are sent; itinerary updated. \[FR‑6.1, FR‑4.1]
* **Alternates:** Consent revoked → item masked; Organizer notified. \[FR‑5.2]
* **Postconditions:** Session **Confirmed**; data access limited per role. \[NFR‑PRV‑2] ([HHS.gov][10])

### UC‑06 Export Itinerary to Calendar

* **Actors:** Participant
* **Preconditions:** Confirmed itinerary items exist.
* **Main Success Scenario:**

  1. Participant selects items; system generates **RFC 5545** `.ics` including time zone info when needed. \[FR‑4.2]
  2. File imports correctly to major calendars (Google, Outlook, Apple).
* **Postconditions:** External calendar reflects itinerary with correct local times/DST. ([IETF Datatracker][4])

### UC‑07 Broadcast Announcement / Urgent Alert

* **Actors:** Organizer/Support
* **Preconditions:** Valid cohort filters; content approved.
* **Main Success Scenario:**

  1. Select cohort (date, location, segment). \[FR‑6.2]
  2. Compose message; send via email/SMS (and push if available). \[FR‑6.1, FR‑6.3]
  3. View delivery analytics; retry failures.
* **Postconditions:** Recipients notified; delivery report archived.

### UC‑08 Cancellation & Refund

* **Actors:** Participant, Organizer, PSP
* **Preconditions:** Policy defines refund windows and fees.
* **Main Success Scenario:**

  1. Participant requests cancellation (item or itinerary). \[FR‑3.4]
  2. Policy engine evaluates eligibility and fees.
  3. PSP executes full/partial refund; confirmations sent. \[FR‑6.1]
* **Postconditions:** Refund recorded; audit trail updated. \[FR‑8.3]

### UC‑09 Group & Delegate Management (optional, when enabled)

* **Actors:** Delegate/Lead, Organizer
* **Main Success Scenario:** invite members, manage rooming preferences, pay deposit, distribute balances; group announcements. \[FR‑6.*, FR‑3.*]

### UC‑10 Access & Role Administration

* **Actors:** Organizer (Admin)
* **Main Success Scenario:** assign roles, rotate keys/secrets where applicable; all changes audited. \[FR‑1.2, FR‑8.3]

### UC-11 Place Storefront Order for On-Site Delivery

* **Actors:** Participant (primary); Vendor, PSP (secondary)
* **Preconditions:** Catalog available; delivery windows published for participant's lodging/area; user has granted location or selected handoff location.
* **Trigger:** Participant adds items to cart and selects a delivery window.
* **Main Success Scenario:**

  1. Catalog items are filtered by eligibility for the participant's location and dates. \[FR-10.1, FR-10.3]
  2. Participant selects a delivery window and adds items to cart. \[FR-10.2, FR-10.5]
  3. Checkout via hosted payment; order created with **DeliveryOrder** status *Queued*. \[FR-10.7, FR-10.9]
  4. Vendor accepts and marks items *Packed*. \[FR-10.16, FR-10.9]
  5. Courier assigned; status *OutForDelivery* with live ETA. \[FR-10.10, INT-DEL-2]
  6. Courier arrives within the window; handoff verified via **QR/PIN** (or concierge signature). \[FR-10.11]
  7. Order marked *Delivered*; itinerary item updated; receipt sent. \[FR-10.12, FR-6.1]
* **Alternates/Exceptions:**
  A1) **Cutoff passed** → next available window offered. \[FR-10.5]
  A2) **Substitution needed** → participant approves or cancels item. \[FR-10.14]
  A3) **Courier cannot reach participant** → fallback to front desk; if not possible, status *Failed* and refund per policy. \[FR-10.15]
  A4) **API outage** → queued updates; participant notified of delay. \[NFR-REL-D2]
* **Postconditions:** Delivery proof stored; settlement ready; audit events recorded.
* **Data:** DATA-10..15; DATA-4 (payment).
* **Cross-refs:** FR-10.\*, FR-6.1, FR-3.2/3.4, INT-DEL-1/2, INT-PAYS-1.

### UC-12 Courier Handoff & Proof of Delivery

* **Actors:** Courier (primary); Participant / Concierge (counterparty)
* **Preconditions:** Order *OutForDelivery*; QR/PIN generated; allowed handoff method configured.
* **Main Success Scenario:**

  1. Courier navigates to location; taps **Arrived**. \[FR-10.10]
  2. Participant presents QR or provides PIN; or concierge signs on device. \[FR-10.11]
  3. System verifies and records proof (QR/PIN/signature/photo as configured). \[FR-10.11]
  4. Status → *Delivered*; notifications issued. \[FR-10.10]
* **Exceptions:** PIN mismatch/timeout → limited retries then escalation; fallback to concierge or failure with refund rules.
* **Postconditions:** Immutable proof linked to order; itinerary reflects delivery.

*(Additional UCs—Check‑in/Badging, Partner Offers, Dispute Handling—can be added following the same template.)*

---

## 9. State Models (ST‑xx)

### ST‑01 Booking Lifecycle

**States:** DraftCart → PendingPayment → Authorized → Confirmed → (optional) ProviderPending → InUse → Completed; terminal: Cancelled, Refunded, Expired.
**Events:** PaymentAuthorized, PaymentFailed, ProviderConfirmed, ProviderDeclined, UserCancelled, OrganizerCancelled, AutoExpire.
**Actions:**

* on **PaymentAuthorized**: hold capacity, create confirmation, notify.
* on **ProviderDeclined**: suggest alternatives or waitlist autopromote.
* on **UserCancelled**: evaluate policy; if refundable, initiate Refund.
  **Cross‑refs:** FR‑3.\*, FR‑2.5, FR‑6.1.

### ST‑02 Refund Lifecycle

**States:** Requested → EvaluatingPolicy → Approved → PSPRefunded → Settled | Failed.
**Rules:** BR‑31 refund windows; BR‑32 non‑refundable items; BR‑33 fees.
**Cross‑refs:** FR‑3.4, INT‑PAYS‑1.

### ST‑03 Provider Onboarding

**States:** Invited → ProfileSubmitted → DocsVerified → PayoutConfigured → Active.
**Guards:** required insurance/permits verified; payout completed.

### ST‑04 Announcement/Alert

**States:** Draft → Scheduled → Sending → Completed → PartialFailure; actions include retry and export delivery report.

### ST-05 Delivery Lifecycle

**States:** *Queued* → *Packed* → *OutForDelivery* → *Arrived* → *Delivered*; exceptions: *Delayed*, *Failed*, *Cancelled*, *Returned*.
**Transitions & Actions:**

* `on Packed`: reserve slot capacity.
* `on OutForDelivery`: begin ETA updates.
* `on Arrived`: start short-window timer; notify participant.
* `on Delivered`: attach proof & close.
* `on Failed`: trigger refund/return flow per policy; notify organizer/vendor.
  **Cross-refs:** FR-10.9..10.12; INT-DEL-1/2; DATA-12/15.

---

## 10. Acceptance & Verification (AC‑xx)

> Representative acceptance criteria; extend into a full RTM during test planning.

* **AC‑3.2 Hosted Payment Scope (PCI)**
  *Given* a cart ready for payment, *when* the Participant enters card data, *then* fields are served by the PSP (distinct origin), **no PAN** traverses platform servers/logs, and authorization plus 3DS result metadata are captured without PAN. *(Pass if network traces confirm PSP origin and platform logs contain no PAN values.)* ([PCI Security Standards Council][6])

* **AC‑3.3 3‑D Secure Support**
  *Given* a payment requiring SCA, *when* the issuer requests a challenge, *then* the system completes EMV 3‑D Secure 2.x flow and records outcome. *(Pass if ACS challenge and result are captured and stored per PSP guidance.)* ([EMVCo][9])

* **AC‑4.2 Calendar Export**
  *Given* itinerary items, *when* the user exports `.ics`, *then* the file validates against **RFC 5545** and imports to target calendars with correct local time and DST. *(Pass if iCalendar validator accepts the file.)* ([IETF Datatracker][4])

* **AC‑5.2 Health Data Gates**
  *Given* a session with sensitive fields, *when* a non‑authorized role requests data, *then* access is denied and auditable; consent revocation masks future views. *(Pass if access logs show denied events and masking.)* ([HHS.gov][10])

* **AC‑A11Y WCAG 2.2 AA**
  *Given* core screens, *when* tested with keyboard and screen readers, *then* focus is not obscured, focus appearance is visible, targets meet minimum size, and forms avoid cognitive tests. *(Pass if manual + automated checks meet WCAG 2.2 AA.)* ([W3C][17])

* **AC-10.5 Delivery Slot Integrity**
  *Given* N users selecting the same slot, *when* they checkout concurrently, *then* total accepted orders for that slot ≤ configured capacity, *and* no order transitions to *Packed* without a reserved capacity token. *(Load test with contention; expect zero over-allocations.)*

* **AC-10.10 Live ETA Updates**
  *Given* an order set to *OutForDelivery*, *when* the courier updates location or leg status, *then* the participant UI reflects a new ETA **within ≤ 10 seconds**.

* **AC-10.11 Proof of Delivery**
  *Given* a handoff, *when* the courier scans the participant's QR or enters the PIN (or concierge signs), *then* the system verifies server-side, records immutable proof, and sets status to *Delivered*.

* **AC-10.13 Cutoff Enforcement**
  *Given* an order inside the cutoff window, *when* the participant tries to cancel or change the window, *then* the system enforces policy and either blocks the change or applies fees as configured.

* **AC-10.14 Substitution Flow**
  *Given* an out-of-stock item with substitution enabled, *when* a vendor proposes an alternative, *then* the participant receives a prompt and the order remains *Queued* until accepted/declined.

---

## 11. Risks, Dependencies, and Open Issues

* **R‑01 Provider variability:** API capabilities vary; adapters may be required for availability/confirmations. (Use industry schemas when partners support them.) ([Open Travel][11])
* **R‑02 Regulatory scope:** Confirm whether any offering collects **health‑related data**; if yes, HIPAA Security Rule safeguards apply. ([HHS.gov][10])
* **R‑03 Payments/SCA differences:** 3‑D Secure behaviors vary by region/issuer; test per market with the PSP. ([EMVCo][9])

---

## 12. Business Rules (BR‑xx)

* **BR‑01 Identity assurance**: MFA level and authenticator types determined by risk profile; reference NIST AAL guidance. ([NIST Publications][8])
* **BR‑10 Pricing inheritance**: offering → inventory → date override precedence.
* **BR‑11 Commission tiers**: negotiated by provider and volume; effective‑dated.
* **BR‑20 Card processing outsourced**: use PSP‑hosted fields/pages; platform remains out of CDE (SAQ‑A). ([PCI Security Standards Council][6])
* **BR‑21 SCA/3DS**: invoke EMV 3‑D Secure where required. ([EMVCo][9])
* **BR‑22 Currency rounding**: consistent rounding rules for display and settlement.
* **BR‑31 Refund windows**: evaluated in **local venue time**; policy precedence: law > offering > provider.
* **BR‑40 SMS**: phone numbers stored/validated in **E.164**; reject ambiguous formats. ([ITU][7])
* **BR‑50 Localization**: language negotiation uses **BCP 47** tags with configured fallbacks. ([IETF Datatracker][5])
* **BR-60 Delivery Slot Capacity**: capacity per window per vendor; atomic reservation during checkout; auto-release on payment failure.
* **BR-61 Cutoff Times**: per vendor/window; no edits after cutoff except by organizer with override note.
* **BR-62 Eligibility**: catalog items can be geofenced to areas or lodging properties; ineligible items are hidden.
* **BR-63 Substitution**: allowed per item; requires participant approval unless **ApprovedAlternatives** list exists.
* **BR-64 Proof of Delivery**: at least one method required; for front-desk handoff, staff name and desk code are captured.
* **BR-65 Returns/Refunds**: reason codes standardized; partial refunds supported; restocking fees optional.
* **BR-66 Privacy**: location tracking is opt-in, purpose-limited, and disabled after program end; non-GPS handoff must remain available.
* **BR-70 GPL Core Licensing**: WordPress.org plugin version maintains 100% GPL v2+ compliance with no artificial feature restrictions; all core functionality freely available.
* **BR-71 Commercial Extensions**: Premium features are genuine additions to GPL core, not artificial limitations; clear separation maintained between GPL and proprietary code.
* **BR-72 White-Label Rights**: Premium commercial license required for custom branding, logo replacement, and client redistribution; GPL version retains original attribution.
* **BR-73 Support Model Boundaries**: Community support (GPL) vs commercial support clearly demarcated; commercial features require appropriate licensing for support eligibility.
* **BR-74 Distribution Compliance**: WordPress.org directory compliance maintained for GPL core; commercial extensions distributed through authorized channels only.

---

## 13. Implementation Roadmap & Development Phases

### 13.1 WordPress Testing Framework & Development Standards

#### DEV-STANDARDS-1: WordPress Plugin Testing Framework

**PHPUnit Integration with WordPress Test Suite:**
```bash
# WordPress testing environment setup
composer require --dev phpunit/phpunit
composer require --dev wp-coding-standards/wpcs
composer require --dev automattic/vipwpcs

# WordPress test environment installation
bash bin/install-wp-tests.sh wordpress_test root '' localhost latest

# Test execution commands
vendor/bin/phpunit                     # Run all tests
vendor/bin/phpunit --group=unit        # Unit tests only
vendor/bin/phpunit --group=integration # Integration tests only
vendor/bin/phpunit --coverage-html coverage/ # Coverage reports
```

**WordPress Coding Standards Enforcement:**
```xml
<!-- phpcs.xml configuration -->
<ruleset name="WordPress Experience Plugin">
    <description>WordPress coding standards for Experience Plugin</description>
    <rule ref="WordPress-Core" />
    <rule ref="WordPress-Docs" />
    <rule ref="WordPress-VIP-Go" />
    <rule ref="WordPress.Security.EscapeOutput" />
    <rule ref="WordPress.Security.NonceVerification" />
    <rule ref="WordPress.Security.ValidatedSanitizedInput" />
    
    <!-- File exclusions -->
    <exclude-pattern>*/vendor/*</exclude-pattern>
    <exclude-pattern>*/node_modules/*</exclude-pattern>
    <exclude-pattern>*/tests/*</exclude-pattern>
</ruleset>
```

**Automated Testing Requirements:**
- **Unit Tests**: Test individual functions and methods in isolation using PHPUnit
- **Integration Tests**: Test WordPress hook integration, database operations, and plugin interactions
- **Functional Tests**: Test complete user workflows using WordPress test framework
- **Security Tests**: Automated nonce validation, sanitization, and capability checks
- **Performance Tests**: Query count monitoring, memory usage validation, and caching verification

**Test Environment Specifications:**
```php
// WordPress test configuration (wp-tests-config.php)
define( 'DB_NAME', 'wordpress_test' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', 'localhost' );
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'SCRIPT_DEBUG', true );

// Enable WordPress testing framework
define( 'WP_TESTS_DOMAIN', 'example.org' );
define( 'WP_TESTS_EMAIL', 'admin@example.org' );
define( 'WP_TESTS_TITLE', 'Test Site' );
```

**Continuous Integration Requirements:**
- **GitHub Actions**: Automated testing on PHP 8.1, 8.2, 8.3 with WordPress 6.4+
- **Code Quality Gates**: PHPCS compliance, PHPUnit coverage >80%, security scan passing
- **WordPress Version Matrix**: Test against WordPress current, previous, and beta versions
- **WooCommerce Compatibility**: Test against supported WooCommerce versions
- **Multisite Testing**: Verify network activation and multisite functionality

### 12.1 WordPress Plugin Development Phases

#### Phase 1: Core Plugin Foundation (Weeks 1-3)
- **WordPress plugin structure setup**
- **Custom post types registration** (experiences, inventory, bookings)
- **User roles and capabilities** definition
- **Basic admin interface** implementation
- **WordPress security compliance** (nonces, sanitization, escaping)

#### Phase 2: WooCommerce Integration (Weeks 4-6)
- **WooCommerce product type extension** for experiences
- **Checkout process customization** for booking-specific fields
- **Order management integration** with booking workflows
- **Payment gateway compatibility** testing
- **Cart and checkout optimization** for experience products

#### Phase 3: Advanced Features (Weeks 7-10)
- **Availability calendar system** with WordPress transients caching
- **Dynamic pricing engine** integration
- **Customer itinerary management** with custom dashboard
- **Provider portal** with custom capabilities
- **Mobile-responsive interface** optimization

#### Phase 4: Enterprise Features (Weeks 11-14)
- **Multi-site network support** for white-label deployment
- **Advanced reporting system** using WordPress custom tables
- **API extensions** for third-party integrations
- **Performance optimization** (object caching, query optimization)
- **Advanced security hardening** and vulnerability testing

#### Phase 5: Deployment & Support (Weeks 15-16)
- **Production deployment** procedures
- **Client training** and documentation
- **Performance monitoring** setup
- **Maintenance and support** protocols
- **Future enhancement planning**

### 12.2 WordPress-Specific Development Standards

#### Current Implementation Compliance Status

The existing `experience-plugin.php` file demonstrates robust WordPress.org compliance standards including:
- **Plugin Header Compliance**: Complete plugin header with all required fields (Plugin Name, Version, Author, License, Text Domain, Domain Path)
- **WordPress Version Requirements**: Properly specified "Requires at least: 6.4" and "Tested up to: 6.4"
- **WooCommerce Compatibility**: Declared WooCommerce version compatibility ("WC requires at least: 8.0", "WC tested up to: 8.0")
- **Network/Multisite Support**: Enabled with "Network: true" declaration
- **Internationalization Ready**: Text Domain and Domain Path properly configured for translation support
- **PHP Version Requirements**: Modern PHP 8.1+ requirement specified
- **License Compliance**: GPL v2 or later with proper license headers and copyright notices
- **Security Standards**: Implements direct access prevention and follows WordPress security best practices

This existing implementation already satisfies most WordPress.org plugin directory submission requirements.

#### Plugin Development Best Practices
```php
// WordPress Coding Standards Compliance
add_action('plugins_loaded', 'experience_plugin_init');
function experience_plugin_init() {
    // Plugin initialization
    load_plugin_textdomain('experience-plugin', false, 
        dirname(plugin_basename(__FILE__)) . '/languages');
}

// WordPress Security Standards
function experience_admin_action() {
    if (!current_user_can('manage_experiences')) {
        wp_die(__('You do not have permission to access this page.'));
    }
    
    check_admin_referer('experience_admin_action');
    // Process admin action
}
```

#### WooCommerce Integration Standards
```php
// WooCommerce Compatibility
class Experience_WooCommerce_Integration {
    public function __construct() {
        add_action('before_woocommerce_init', function() {
            if (class_exists('\Automattic\WooCommerce\Utilities\FeaturesUtil')) {
                \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
                    'custom_order_tables', 
                    __FILE__, 
                    true
                );
            }
        });
    }
}
```

#### Development Environment Requirements

**WordPress Development Environment Standards:**
- **WordPress Core**: WordPress 6.4+ with recommended plugins for development (Query Monitor, Debug Bar)
- **PHP Environment**: PHP 8.1+ with required extensions (mysqli, curl, gd, openssl, zip, intl)
- **Database**: MySQL 8.0+ or MariaDB 10.6+ with utf8mb4 charset support
- **Web Server**: Apache 2.4+ or Nginx 1.18+ with URL rewriting enabled
- **WooCommerce**: WooCommerce 8.0+ for ecommerce integration testing
- **Development Tools**: WordPress CLI (WP-CLI) for automated testing and deployment
- **File Structure**: Plugin follows WordPress file organization standards with `/includes/`, `/languages/`, `/assets/` directories
- **Code Standards**: WordPress Coding Standards (WPCS) compliance with automated linting

**Testing Environment:**
- **Local Development**: WordPress Docker environment or Local by Flywheel for consistent testing
- **Staging Environment**: WordPress multisite setup for white-label deployment testing
- **Continuous Integration**: WordPress unit testing framework with PHPUnit integration

#### WooCommerce HPOS Integration Patterns & Migration Strategy

**HPOS Compatibility Implementation:**
```php
// HPOS Compatibility Declaration (already implemented in experience-plugin.php)
add_action( 'before_woocommerce_init', function() {
    if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
            'custom_order_tables',
            __FILE__,
            true
        );
    }
} );

// Detection of Active Storage Backend
use Automattic\WooCommerce\Utilities\OrderUtil;
if ( OrderUtil::custom_orders_table_usage_is_enabled() ) {
    // HPOS tables are active
} else {
    // Traditional wp_posts storage is active
}

// Unified Order Data Access (compatible with both storage backends)
$order = wc_get_order( $order_id );  // Works with both HPOS and traditional storage
$order->update_meta_data( 'key', 'value' );
$order->save();
```

**Migration Strategy for Existing WooCommerce Integrations:**
1. **Audit Phase**: Review all direct `wp_posts`/`wp_postmeta` database queries for order data
2. **Replacement Phase**: Replace WordPress post functions with WooCommerce CRUD APIs
3. **Testing Phase**: Test plugin functionality with both storage backends enabled
4. **Performance Optimization**: Implement HPOS-specific query optimizations where applicable

**Version Compatibility Strategy:**
- **WooCommerce 8.0+**: Full HPOS support with compatibility declaration
- **WooCommerce 7.1-7.9**: HPOS feature detection with fallback to traditional storage
- **Legacy WooCommerce**: Traditional wp_posts storage with deprecation warnings
```

### 12.3 Quality Assurance Framework

#### WordPress Plugin Testing Standards
- **Unit Testing**: PHPUnit with WordPress testing framework
- **Integration Testing**: WordPress multisite compatibility testing
- **Performance Testing**: Query performance and caching validation
- **Security Testing**: WordPress security vulnerability scanning
- **Compatibility Testing**: WordPress core and WooCommerce version compatibility

#### Security Testing & Monitoring Requirements

**Automated Security Testing:**
- **Static Application Security Testing (SAST)**: CodeQL, SonarQube, or Psalm for PHP security analysis
- **Dynamic Application Security Testing (DAST)**: OWASP ZAP or Burp Suite for runtime vulnerability detection
- **Software Composition Analysis (SCA)**: Snyk or OWASP Dependency-Check for third-party vulnerability scanning
- **Interactive Application Security Testing (IAST)**: Real-time security monitoring during development testing

**Manual Security Testing:**
- **Annual Penetration Testing**: Certified ethical hacker assessment following OWASP Testing Guide v4.1
- **Code Security Reviews**: Manual review of authentication, authorization, input validation, and output encoding
- **WordPress-Specific Security Testing**: Custom post type security, capability bypasses, nonce validation
- **WooCommerce Security Integration**: Payment flow security, order data protection, HPOS compatibility

**Continuous Security Monitoring:**
- **Vulnerability Management**: Weekly dependency scans with 30-day remediation SLA for high/critical issues
- **Security Event Logging**: Comprehensive audit trails for authentication, authorization, and data access
- **Intrusion Detection**: Monitoring for suspicious patterns in plugin usage and admin access
- **Security Metrics**: Track security incident response times, vulnerability remediation rates, and compliance status

#### User Acceptance Testing
- **Client workflow validation** with real-world scenarios
- **Multi-device testing** (desktop, tablet, mobile)
- **Cross-browser compatibility** testing
- **Accessibility compliance** (WCAG 2.1 AA standards)
- **Performance benchmarking** against WordPress optimization standards

---

## 14. Numbering & Traceability

### WordPress Plugin Requirements Traceability

* **WordPress Core Requirements:**
  - WP-FR-01 ↔ Custom Post Types ↔ UC-01 (Experience Management)
  - WP-FR-02 ↔ User Roles/Capabilities ↔ UC-02 (Access Control)
  - WP-FR-03 ↔ REST API Extensions ↔ UC-04 (API Integration)

* **WooCommerce Integration Requirements:**
  - WC-FR-01 ↔ Product Type Extension ↔ UC-03 (Booking Management)
  - WC-FR-02 ↔ Checkout Customization ↔ UC-05 (Payment Processing)
  - WC-FR-03 ↔ Order Integration ↔ UC-06 (Order Management)

* **Plugin-Specific Requirements:**
  - PLG-FR-01 ↔ Multi-site Support ↔ UC-07 (White-label Deployment)
  - PLG-FR-02 ↔ Configuration Management ↔ UC-08 (Client Customization)
  - PLG-FR-03 ↔ Performance Optimization ↔ NFR-02 (Scalability)

* **Traceability Matrix:**
  ```
  Requirement ID → WordPress Feature → Use Case → Test Case → Implementation
  FR-01         → Custom Post Type → UC-01    → TC-01     → /includes/post-types.php
  FR-02         → User Capabilities → UC-02    → TC-02     → /includes/user-roles.php
  FR-03         → REST API Endpoint → UC-04    → TC-04     → /includes/api-endpoints.php
  ```

* **WordPress Plugin Validation Requirements:**
  - **WordPress.org Standards Compliance**: Plugin review guidelines adherence
  - **Security Validation**: WordPress security team standards compliance
  - **Performance Standards**: WordPress VIP-level performance requirements
  - **Accessibility Compliance**: WordPress accessibility standards (WCAG 2.1 AA)

---

## 15. WordPress Plugin Technical Architecture

### 14.1 System Architecture Overview

The **WordPress Experience Management Plugin Suite** follows a modular, enterprise-grade architecture built on WordPress and WooCommerce foundations:

```
┌─────────────────────── PRESENTATION LAYER ───────────────────────┐
│ WordPress Themes │ Mobile Responsive │ PWA Support │ Admin UI    │
├─────────────────────── APPLICATION LAYER ────────────────────────┤
│ Core Plugin      │ WooCommerce Ext   │ Add-on Modules │ REST API  │
├─────────────────────── INTEGRATION LAYER ────────────────────────┤
│ WordPress Hooks  │ WC Hooks/Filters  │ 3rd Party APIs │ Webhooks  │
├─────────────────────── DATA LAYER ───────────────────────────────┤
│ WordPress DB     │ Custom Tables     │ WC Orders      │ Meta Fields│
└─────────────────────── INFRASTRUCTURE LAYER ────────────────────┘
│ WordPress Hosting│ CDN               │ Payment Gways  │ SMS/Email │
```

### 14.2 Technology Stack Decisions

#### Core Technologies
- **WordPress 6.4+**: Content management and user framework
- **WooCommerce 8.0+**: E-commerce and payment processing
- **PHP 8.1+**: Server-side development language
- **MySQL 8.0+**: Primary database with WordPress schema
- **JavaScript ES6+**: Frontend interactivity and AJAX
- **REST API**: WordPress native API with custom extensions

#### Frontend Technologies
- **WordPress Themes**: Responsive design framework
- **CSS Grid/Flexbox**: Modern layout systems
- **Progressive Web App (PWA)**: Offline capability
- **WordPress Customizer**: Theme configuration interface

#### Integration Technologies
- **WordPress Hooks/Filters**: Plugin ecosystem integration
- **WooCommerce Actions**: E-commerce workflow integration
- **WordPress Transients**: Caching and performance
- **WordPress Cron**: Scheduled task processing

### 14.3 Database Schema Architecture

#### WordPress Integration Schema
```sql
-- Extends WordPress user system
wp_users (WordPress Core)
├── wp_usermeta (Extended with experience-specific fields)
├── wp_experience_user_profiles (Custom table)
└── wp_experience_user_preferences (Custom table)

-- Custom Post Types in wp_posts
wp_posts (WordPress Core)
├── experience_offering (post_type)
├── inventory_item (post_type)
├── itinerary_item (post_type)
├── delivery_order (post_type)
├── provider_profile (post_type)
└── booking_record (post_type)

-- Custom Taxonomies in wp_terms
wp_terms/wp_term_taxonomy (WordPress Core)
├── experience_category
├── activity_type
├── location_group
└── provider_category
```

#### WooCommerce Integration Schema
```sql
-- WooCommerce Integration
wc_orders (WooCommerce Core)
├── wp_experience_bookings (Links to WC orders)
├── wp_experience_order_items (Custom order item types)
└── wp_experience_payments (Payment tracking)

-- Product Extensions
wp_posts (product post_type)
├── wp_experience_product_meta (Experience-specific fields)
├── wp_experience_availability (Capacity/scheduling)
└── wp_experience_pricing_rules (Dynamic pricing)
```

#### Custom Tables for Complex Data
```sql
-- Performance-Critical Tables
wp_experience_availability_calendar
├── availability_id (Primary)
├── product_id (Foreign to wp_posts)
├── date_available
├── capacity_total
├── capacity_booked
└── pricing_override

wp_experience_delivery_tracking
├── tracking_id (Primary)
├── order_id (Foreign to wc_orders)
├── status_current
├── location_data (JSON)
└── proof_delivery (JSON)
```

### 14.4 API Architecture & Endpoints

#### WordPress REST API Extensions
```php
// Custom Endpoints
/wp-json/experience/v1/offerings
/wp-json/experience/v1/inventory/{id}
/wp-json/experience/v1/bookings
/wp-json/experience/v1/itinerary/{user_id}
/wp-json/experience/v1/delivery/{order_id}/status

// WooCommerce API Extensions
/wp-json/wc/v3/experience-products
/wp-json/wc/v3/experience-orders
/wp-json/wc/v3/experience-availability
```

#### Authentication & Security
```php
// WordPress Native Authentication
- WordPress sessions and nonces
- Capability-based access control
- Role-based permissions
- Multi-factor authentication (via plugins)
```

### 14.5 Deployment Models

#### Standard WordPress Deployment
- **Single Site**: Traditional WordPress installation
- **Shared Hosting Compatible**: Optimized for common hosting
- **Performance Optimized**: Caching and optimization ready
- **Plugin Conflict Prevention**: Namespace isolation

#### WordPress Multi-Site Network
- **Network Administration**: Centralized plugin management
- **Site-Specific Configuration**: Per-site customization
- **Shared User Base**: Network-wide authentication
- **Subdomain/Subdirectory**: Flexible URL structure

#### Enterprise/White-Label Deployment
- **Managed WordPress**: Dedicated hosting environments
- **Custom Branding**: Complete white-label capability
- **Advanced Caching**: Redis/Memcached integration
- **CDN Integration**: Asset delivery optimization
- **Load Balancing**: Multi-server architecture support

### 14.6 Integration Patterns

#### WordPress Plugin Integration
```php
// Hook-Based Integration
add_action('wp_loaded', 'experience_init');
add_filter('woocommerce_checkout_fields', 'experience_checkout_fields');
add_action('woocommerce_order_status_completed', 'experience_create_booking');

// Capability Integration
add_role('experience_organizer', 'Experience Organizer', [
    'read' => true,
    'manage_experiences' => true,
    'view_bookings' => true
]);
```

#### WooCommerce Integration Patterns
```php
// Product Type Extension
class WC_Product_Experience extends WC_Product {
    public function get_availability_calendar() { }
    public function check_capacity($date) { }
    public function calculate_dynamic_pricing($date, $quantity) { }
}

// Order Integration
add_action('woocommerce_checkout_create_order_line_item', 
    'experience_add_booking_meta');
add_action('woocommerce_order_status_processing', 
    'experience_confirm_booking');
```

#### Third-Party Service Integration
```php
// Payment Gateway Integration (via WooCommerce)
WC_Payment_Gateways::instance()->register('WC_Gateway_Experience_Stripe');

// SMS Integration (via WordPress plugins)
do_action('wp_sms_send', $phone, $message, 'experience_booking');

// Calendar Integration
add_filter('ics_export_events', 'experience_add_itinerary_events');
```

### 14.7 Performance Optimization Strategies

#### WordPress Performance
- **Object Caching**: WordPress transients and object cache
- **Database Optimization**: Custom table design and indexing
- **Query Optimization**: WP_Query optimization and caching
- **Asset Management**: WordPress enqueue system optimization

#### WooCommerce Performance
- **Product Catalog**: Optimized product queries and filtering
- **Cart Performance**: Session optimization and AJAX cart
- **Checkout Optimization**: Single-page checkout flow
- **Order Processing**: Background processing for complex workflows

#### Custom Optimizations
```php
// Availability Caching
wp_cache_set('availability_' . $product_id . '_' . $date, 
    $availability_data, 'experience', HOUR_IN_SECONDS);

// Database Query Optimization
$bookings = new WP_Query([
    'post_type' => 'booking_record',
    'meta_query' => [/* optimized meta queries */],
    'posts_per_page' => 50,
    'no_found_rows' => true, // Performance optimization
]);
```

### 14.8 Security Implementation Guidelines

#### WordPress Security Standards
- **Input Sanitization**: WordPress sanitization functions
- **Output Escaping**: WordPress escaping functions
- **SQL Injection Prevention**: wpdb prepared statements
- **Cross-Site Scripting (XSS) Prevention**: WordPress nonce system
- **Capability Checks**: WordPress user capability verification

#### WooCommerce Security Integration
- **Payment Security**: PCI compliance via WooCommerce gateways
- **Order Security**: WooCommerce order verification and validation
- **Customer Data**: WordPress privacy framework compliance

#### Plugin-Specific Security
```php
// Input Validation Example
function experience_validate_booking_data($data) {
    $sanitized = [
        'date' => sanitize_text_field($data['date']),
        'capacity' => absint($data['capacity']),
        'notes' => sanitize_textarea_field($data['notes'])
    ];
    
    // Additional business logic validation
    if (!experience_validate_date_format($sanitized['date'])) {
        return new WP_Error('invalid_date', 'Invalid date format');
    }
    
    return $sanitized;
}

// Capability Verification
function experience_user_can_manage_booking($booking_id) {
    if (!current_user_can('manage_experiences')) {
        return false;
    }
    
    // Additional ownership checks
    $booking = get_post($booking_id);
    return current_user_can('edit_post', $booking_id) || 
           experience_user_owns_booking($booking_id);
}
```

### 14.9 White-Label Architecture Implementation

#### Theme Integration Framework
```php
// Template Override System
function experience_locate_template($template_name) {
    // Check active theme first
    $theme_template = locate_template([
        'experience-templates/' . $template_name,
        $template_name
    ]);
    
    if ($theme_template) {
        return $theme_template;
    }
    
    // Fallback to plugin templates
    return EXPERIENCE_PLUGIN_PATH . 'templates/' . $template_name;
}
```

#### Configuration Management
```php
// Client-Specific Configuration
class Experience_Config_Manager {
    public function get_client_config($site_id = null) {
        $site_id = $site_id ?: get_current_blog_id();
        
        return get_site_option('experience_config_' . $site_id, [
            'branding' => $this->get_default_branding(),
            'features' => $this->get_default_features(),
            'workflows' => $this->get_default_workflows()
        ]);
    }
}
```

#### Multi-Site Management
```php
// Network-Wide Plugin Management
function experience_network_activation() {
    $sites = get_sites();
    foreach ($sites as $site) {
        switch_to_blog($site->blog_id);
        experience_create_tables();
        experience_setup_default_config();
        restore_current_blog();
    }
}
```

This technical architecture provides the foundation for a scalable, maintainable WordPress plugin suite that can serve multiple clients while maintaining code reusability and professional standards.

### 15.10 Uninstall & Data Erasure

* **UN‑1** `uninstall.php` **shall** implement opt‑in **full data removal** (custom tables, CPTs, options) when the admin checks "Remove all plugin data on uninstall." *(T)*
* **UN‑2** Data exporters/erasers **shall** integrate with WordPress privacy tools for **User**, **Booking**, **DeliveryOrder**. *(T)*

### 15.11 Accessibility Test Plan

* **A11Y‑TP‑1** All key screens tested against **WCAG 2.2 AA**, including new criteria (Focus Not Obscured, Focus Appearance, Target Size). Tools: axe‑core CI + manual SR (NVDA/JAWS/VO, TalkBack/VoiceOver). *(T)*

### 15.12 Security Disclosure

* **SEC‑DISC‑1** Publish a coordinated disclosure policy and security contact; respond within X business days; patch timelines by severity. *(I)*

---

* **Conventions:** FR‑, NFR‑, INT‑, DATA‑, UC‑, ST‑, BR‑, AC‑.
* **Traceability practice:**

  * Each **Jira epic/story** references at least one **FR/UC** id.
  * Each **test case** references the relevant **FR/NFR** and **UC step**.
  * The **prototype** uses the same labels/terms as DATA‑x for field names.
  * Maintain a living **Requirements Traceability Matrix (RTM)** linking FR/NFR/UC ↔ tests ↔ screens.

---

## 16. References (authoritative sources)

1. **ISO/IEC/IEEE 29148:2018** — Requirements engineering; SRS contents & information items. (Confirmed 2024.) ([ISO][1])
2. **UML 2.5.1** — Unified Modeling Language specification (use‑case semantics, state models). ([OMG][18])
3. **Use‑Case 2.0** — Ivar Jacobson International (practice & slicing). ([Ivar Jacobson International][19], [ACM Queue][20])
4. **WCAG 2.2** — W3C guidance; “How to refer to WCAG 2.2” and Understanding/Techniques. ([W3C][14])
5. **NIST SP 800‑63B‑4 (2025)** — Digital Identity Guidelines: Authentication & Authenticator Management. (Supersedes prior 800‑63B.) ([NIST Publications][8], [NIST Computer Security Resource Center][21])
6. **OAuth 2.0 (RFC 6749)** and **Bearer (RFC 6750)**; **OpenID Connect Core 1.0**. ([RFC Editor][3], [OpenID Foundation][2])
7. **PCI DSS v4.0.1** — PCI SSC Document Library; SAQ‑A hosted payment model. ([PCI Security Standards Council][6])
8. **EMV® 3‑D Secure 2.3.1** — EMVCo specifications & updates. ([EMVCo][9])
9. **GDPR** — Legal framework and official text (EU). ([European Commission][12], [EUR-Lex][22])
10. **CCPA/CPRA** — California DOJ and CPPA resources on consumer rights and regulations. ([California DOJ][13], [California Privacy Protection Agency][23])
11. **HIPAA Security Rule (HHS)** — Summary and guidance materials. ([HHS.gov][10])
12. **RFC 5545** — iCalendar format (and VTIMEZONE guidance). ([IETF Datatracker][4])
13. **BCP 47 / RFC 5646** — Language tag standard. ([IETF Datatracker][5])
14. **ITU‑T E.164** — International telephone numbering plan. ([ITU][7])
15. **OpenTravel Alliance** — Industry schemas/resources for travel integrations (optional when partners support them). ([Open Travel][11])
16. **WordPress Developer Handbook** — Plugin development standards and best practices. ([WordPress.org Developer Resources][WP1])
17. **WooCommerce Developer Documentation** — Extension development and integration guidelines. ([WooCommerce Developer Resources][WC1])
18. **WordPress Plugin Review Guidelines** — WordPress.org plugin directory standards. ([WordPress.org Plugin Review][WP2])
19. **WordPress Coding Standards** — PHP, JavaScript, CSS coding standards for WordPress development. ([WordPress Coding Standards][WP3])
20. **WordPress VIP Platform Standards** — Enterprise-level performance and security standards. ([WordPress VIP Documentation][WP4])

[WP1]: https://developer.wordpress.org/plugins/
[WC1]: https://woocommerce.com/document/create-a-plugin/
[WP2]: https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/
[WP3]: https://developer.wordpress.org/coding-standards/
[WP4]: https://docs.wpvip.com/

---

### Implementation notes for your internal workflow (non‑customer‑visible)

* Use the **IDs** above directly in your wireframes and Jira.
* Slice **UC‑03** (booking/checkout) and **UC‑02** (inventory) first for MVP; add **UC‑04** (provider) and **UC‑07** (alerts) next.
* Derive tests from **AC‑xx** and extend into a full RTM per sprint.

---

**End of SRS**

[1]: https://www.iso.org/standard/72089.html?utm_source=chatgpt.com "ISO/IEC/IEEE 29148:2018"
[2]: https://openid.net/specs/openid-connect-core-1_0.html?utm_source=chatgpt.com "OpenID Connect Core 1.0 incorporating errata set 2"
[3]: https://www.rfc-editor.org/rfc/rfc6749?utm_source=chatgpt.com "RFC 6749: The OAuth 2.0 Authorization Framework"
[4]: https://datatracker.ietf.org/doc/html/rfc5545?utm_source=chatgpt.com "RFC 5545 - Internet Calendaring and Scheduling Core Object ..."
[5]: https://datatracker.ietf.org/doc/html/rfc5646?utm_source=chatgpt.com "RFC 5646 - Tags for Identifying Languages - IETF Datatracker"
[6]: https://www.pcisecuritystandards.org/document_library/?utm_source=chatgpt.com "Document Library - PCI Security Standards Council"
[7]: https://www.itu.int/rec/T-REC-E.164/en?utm_source=chatgpt.com "E.164 : The international public telecommunication numbering plan - ITU"
[8]: https://nvlpubs.nist.gov/nistpubs/SpecialPublications/NIST.SP.800-63b-4.pdf?utm_source=chatgpt.com "Digital Identity Guidelines: Authentication and Authenticator Management"
[9]: https://www.emvco.com/dynamic/emv-3-d-secure-whitepaper-v2/3-d-secure-documentation/3-d-secure-specification-v2-3-1/?utm_source=chatgpt.com "3-D Secure Specification v2.3.1 | EMVCo"
[10]: https://www.hhs.gov/hipaa/for-professionals/security/laws-regulations/index.html?utm_source=chatgpt.com "Summary of the HIPAA Security Rule - HHS.gov"
[11]: https://opentravel.org/?utm_source=chatgpt.com "Open Travel"
[12]: https://commission.europa.eu/law/law-topic/data-protection/legal-framework-eu-data-protection_en?utm_source=chatgpt.com "Legal framework of EU data protection - European Commission"
[13]: https://www.oag.ca.gov/privacy/ccpa?utm_source=chatgpt.com "California Consumer Privacy Act (CCPA) - Department of Justice"
[14]: https://www.w3.org/WAI/WCAG22/Understanding/refer-to-wcag?utm_source=chatgpt.com "How to refer to WCAG 2.2 from other documents | WAI | W3C"
[15]: https://owasp.org/API-Security/editions/2023/en/0x11-t10/?utm_source=chatgpt.com "OWASP Top 10 API Security Risks – 2023"
[16]: https://owasp.org/www-project-application-security-verification-standard/?utm_source=chatgpt.com "OWASP Application Security Verification Standard (ASVS)"
[17]: https://www.w3.org/WAI/WCAG22/Techniques/?utm_source=chatgpt.com "All WCAG 2.2 Techniques | WAI | W3C"
[18]: https://www.omg.org/spec/UML/2.5.1/About-UML/?utm_source=chatgpt.com "About the Unified Modeling Language Specification Version 2.5.1"
[19]: https://www.ivarjacobson.com/publications/white-papers/use-case-20-e-book?utm_source=chatgpt.com "Use-Case 2.0 e-Book - Ivar Jacobson International"
[20]: https://queue.acm.org/detail.cfm?id=2912151&utm_source=chatgpt.com "Use-Case 2.0 - ACM Queue"
[21]: https://csrc.nist.gov/pubs/sp/800/63/b/4/final?utm_source=chatgpt.com "SP 800-63B-4, Digital Identity Guidelines: Authentication and ..."
[22]: https://eur-lex.europa.eu/eli/reg/2016/679/oj/eng?utm_source=chatgpt.com "Regulation - 2016/679 - EN - gdpr - EUR-Lex"
[23]: https://cppa.ca.gov/regulations/?utm_source=chatgpt.com "Law & Regulations - California Privacy Protection Agency (CPPA)"
