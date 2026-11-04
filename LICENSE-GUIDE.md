# WordPress Experience Plugin - Licensing Guide

## Licensing Decision Tree

This guide helps determine the appropriate licensing model for different WordPress Experience Plugin deployment scenarios.

### Quick Decision Flowchart

```
┌─ WordPress Experience Plugin Deployment ─┐
│                                          │
├─ Using core WordPress.org plugin only? ──┼─ YES ── GPL v2+ License
│                                          │        • Free to use, modify, redistribute
│                                          │        • Community support via WordPress.org
│                                          │        • Full GPL copyleft terms apply
│                                          │
├─ Need premium features/white-label? ─────┼─ YES ── Commercial License Required
│                                          │        │
│                                          │        ├─ Single Site ── Standard Commercial
│                                          │        ├─ Multi-Site ── Enterprise License  
│                                          │        ├─ White-Label ── Premium License
│                                          │        └─ Reseller ── Partner License
│                                          │
└─ Modifying/distributing to clients? ─────┼─ YES ── Review Distribution Rights
                                           │        • GPL: Full redistribution rights
                                           │        • Commercial: License-dependent
```

## Deployment Scenarios

### Scenario 1: Standard WordPress.org Plugin Use
**Use Case**: Single business using core plugin functionality
- **License**: GPL v2 or later (Free)
- **Rights**: Use, modify, redistribute under GPL terms
- **Support**: Community forums, documentation
- **Restrictions**: Must maintain GPL licensing for any modifications
- **Cost**: Free

### Scenario 2: White-Label Client Deployment
**Use Case**: Agency deploying customized plugin for clients
- **License**: Commercial Premium License required
- **Rights**: White-label branding, client deployment, custom theming
- **Support**: Priority email support, customization guidance
- **Restrictions**: Cannot redistribute commercial extensions
- **Cost**: Per-deployment commercial licensing fee

### Scenario 3: Enterprise Multi-Site Deployment
**Use Case**: Large organization with multiple WordPress sites
- **License**: Enterprise Volume License
- **Rights**: Unlimited internal deployment, bulk management
- **Support**: Dedicated account management, SLA commitments
- **Restrictions**: Internal use only, no external redistribution
- **Cost**: Tiered pricing based on site count

### Scenario 4: Agency Reseller Program
**Use Case**: Digital agency reselling plugin to multiple clients
- **License**: Authorized Partner License
- **Rights**: Reseller rights, co-branding, lead sharing
- **Support**: Partner portal, technical training, sales support
- **Restrictions**: Must comply with partner agreement terms
- **Cost**: Revenue sharing or volume licensing model

### Scenario 5: Plugin Developer Integration
**Use Case**: Third-party plugin extending or integrating with core plugin
- **License**: Depends on distribution method
- **GPL Integration**: If distributed via WordPress.org, must be GPL compatible
- **Commercial Integration**: Commercial add-ons may use proprietary licensing
- **Support**: Developer documentation, API guidelines
- **Cost**: Free for GPL, commercial terms for proprietary

## Legal Compliance Requirements

### WordPress.org Directory Compliance
✅ **Core Plugin Requirements:**
- 100% GPL v2+ licensing for all core functionality
- No artificial limitations or "freemium" restrictions
- Community support infrastructure
- Open source development process
- Compliance with WordPress coding standards

### Commercial License Compliance
✅ **Premium Extension Requirements:**
- Clear separation from GPL core plugin
- Genuine additional functionality (not artificial limitations)
- Proper commercial licensing terms
- Customer support infrastructure
- Intellectual property protection

### Distribution Rights Matrix

| License Type | Modify | Use | Redistribute | White-Label | Commercial Use |
|-------------|--------|-----|-------------|-------------|----------------|
| GPL Core | ✅ Yes | ✅ Yes | ✅ Yes (GPL) | ❌ No | ✅ Yes |
| Standard Commercial | ✅ Limited | ✅ Yes | ❌ No | ❌ No | ✅ Yes |
| Premium License | ✅ Yes | ✅ Yes | ✅ Licensed | ✅ Yes | ✅ Yes |
| Enterprise License | ✅ Yes | ✅ Yes | ❌ Internal Only | ✅ Yes | ✅ Yes |
| Partner License | ✅ Yes | ✅ Yes | ✅ Yes | ✅ Yes | ✅ Yes |

## Support Model Boundaries

### Community Support (GPL)
**Included:**
- WordPress.org forum support
- Documentation and knowledge base
- Bug reporting and issue tracking
- Community-driven improvements

**Not Included:**
- Custom development
- Priority response times
- Phone or video support
- Site-specific troubleshooting

### Commercial Support Tiers

#### Standard Support
- Email support with 48-hour response
- Plugin updates and maintenance
- Basic customization guidance
- WordPress.org forum priority

#### Premium Support  
- 24-hour email response commitment
- Phone support during business hours
- Advanced customization assistance
- Direct developer communication

#### Enterprise Support
- Dedicated account management
- SLA-backed response times (4-hour critical)
- Custom development consultation
- Priority feature request handling

## Pricing Guidelines

### GPL Core Plugin
- **Cost**: Free (WordPress.org)
- **Revenue Model**: Community adoption, market presence

### Commercial Licenses
- **Standard License**: $X/year per site
- **Premium License**: $X/year + setup fee
- **Enterprise License**: Custom pricing based on requirements
- **Partner License**: Revenue sharing or volume discounts

*Note: Contact sales team for current pricing information*

## License Violation Prevention

### Common Compliance Issues
❌ **GPL Violations to Avoid:**
- Restricting core GPL functionality in free version
- Requiring premium license for GPL features
- Mixing GPL and non-GPL code inappropriately
- Failing to provide GPL source code

❌ **Commercial Violations to Avoid:**
- Redistributing commercial extensions without authorization
- Using white-label features without premium license
- Exceeding site limits in standard licenses
- Providing commercial support for GPL-only deployments

### Best Practices
✅ **Compliance Recommendations:**
- Clearly separate GPL core from commercial extensions
- Document licensing requirements for each component
- Provide appropriate license headers in all code files
- Maintain clear support channel boundaries
- Regular compliance audits and legal review

## Getting Started

### 1. Determine Your Use Case
Review the scenarios above to identify your specific deployment needs.

### 2. Choose Appropriate License
Select the license type that matches your requirements and budget.

### 3. Review Legal Terms
Carefully read the full license agreement before deployment.

### 4. Plan Support Strategy
Understand support boundaries and select appropriate support tier.

### 5. Implementation
Deploy plugin according to licensing terms and compliance requirements.

## Contact Information

**Sales & Licensing Questions:**
- Email: sales@your-company.com
- Phone: +1 (555) 123-4567

**Legal & Compliance:**
- Email: legal@your-company.com
- Documentation: [License FAQ](https://your-company.com/licensing/)

**Technical Support:**
- Community: [WordPress.org Forums](https://wordpress.org/support/plugin/experience-plugin/)
- Commercial: support@your-company.com

---

**Document Version**: 1.0  
**Last Updated**: September 12, 2025  
**Review Cycle**: Quarterly  
**Legal Review**: Required for any changes
