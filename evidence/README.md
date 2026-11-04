# Evidence Collection Directory

**Project:** WordPress Experience & Itinerary Management Plugin Suite  
**Purpose:** Compliance evidence collection for A-grade SRS audit  
**Created:** 2025-09-09  
**Compliance Standards:** PCI DSS v4.0.1, WCAG 2.2 AA, ISO/IEC/IEEE 29148:2018

## Directory Structure

```
/evidence/
├── CHK-001-change-control/        # Governance & Change Control evidence
├── CHK-004-consent-banner/        # Cookie/Consent Policy evidence  
├── CHK-012-pci-saq-a/            # PCI DSS SAQ-A compliance evidence
│   ├── network-traces/            # HAR files and network captures
│   ├── screenshots/               # Payment flow screenshots
│   └── psp-aoc.pdf               # Payment Service Provider AOC
├── CHK-015-wcag-tests/           # WCAG 2.2 AA accessibility evidence
│   ├── axe-core-reports/         # Automated accessibility testing
│   ├── manual-testing/           # Manual test checklists and results
│   └── assistive-tech/           # Screen reader and AT testing
├── CHK-017-security-disclosure/   # Security disclosure policy evidence
├── CHK-019-threat-model/         # Threat modeling documentation
├── CHK-021-sbom/                 # Software Bill of Materials evidence
└── README.md                     # This documentation file
```

## File Naming Conventions

### Standard Format
All evidence files must follow this pattern:
```
YYYY-MM-DD-[description].[ext]
```

### Examples by Type
- **Screenshots:** `2025-09-09-hosted-payment-fields.png`
- **Reports:** `2025-09-09-axe-core-report.json`
- **Network Traces:** `2025-09-09-checkout-network-trace.har`
- **Test Results:** `2025-09-09-screen-reader-results.csv`
- **Documentation:** `2025-09-09-threat-model-v1.pdf`

### Special Cases
- **PSP Documents:** `psp-aoc-[provider]-YYYY-MM-DD.pdf`
- **Compliance Reports:** `[standard]-compliance-YYYY-MM-DD.[ext]`
- **Video Evidence:** `YYYY-MM-DD-[test-scenario].mp4`

## Evidence Requirements by Checkpoint

### CHK-001: Change Control Evidence
**Required Files:**
- Change request workflow documentation
- Impact analysis templates and examples
- Approval matrix and sign-off evidence
- Version control and release procedures

**File Types:** PDF, DOCX, PNG (workflow diagrams)

### CHK-004: Consent Banner Evidence  
**Required Files:**
- Consent banner screenshots (all states)
- Consent logging mechanism proof
- Cookie categorization documentation
- User consent withdrawal flow evidence

**File Types:** PNG, JSON (consent logs), PDF (documentation)

### CHK-012: PCI SAQ-A Evidence
**Required Files:**
- Network traces proving hosted fields (HAR format)
- Screenshots of PSP-hosted payment pages
- Log searches proving no PAN data storage
- PSP AOC (Attestation of Compliance) document
- SAQ-A eligibility checklist

**Critical Requirements:**
- Network traces must show payment field origin ≠ platform origin
- Screenshots must clearly show PSP branding/domain
- Log searches must cover all application layers

### CHK-015: WCAG 2.2 AA Evidence
**Required Files:**
- axe-core automated test reports (JSON format)
- Manual accessibility test checklists
- Screen reader testing videos/transcripts
- Keyboard navigation test results
- Focus management validation
- Target size compliance measurements

**Testing Tools Required:**
- axe-core (automated)
- NVDA, JAWS, VoiceOver (screen readers)
- TalkBack, VoiceOver mobile (mobile AT)

### CHK-017: Security Disclosure Evidence
**Required Files:**
- Published security policy document
- Security contact information verification
- Coordinated disclosure process documentation
- Response time SLA evidence
- Sample security report handling

### CHK-019: Threat Model Evidence
**Required Files:**
- ASVS L2 control mapping
- API security assessment (OWASP API Top 10)
- Attack surface analysis
- Abuse case documentation
- Risk assessment matrices

### CHK-021: SBOM Evidence
**Required Files:**
- Software Bill of Materials (SPDX format)
- Vulnerability scanning reports
- Dependency update policies
- Patch management procedures

## Evidence Collection Workflow

### 1. Evidence Planning
- [ ] Identify required evidence per checkpoint
- [ ] Assign collection responsibility
- [ ] Set collection deadlines
- [ ] Prepare testing environments

### 2. Collection Process
- [ ] Follow naming conventions strictly
- [ ] Include metadata and context
- [ ] Verify file integrity and completeness
- [ ] Document collection methodology

### 3. Validation and Review
- [ ] Technical review of evidence quality
- [ ] Compliance verification against standards
- [ ] Stakeholder sign-off collection
- [ ] Final audit preparation

## Quality Standards

### Evidence Completeness
- **Screenshots:** Must include full browser window with URL visible
- **Network Traces:** Must capture complete transaction flow
- **Test Reports:** Must include test environment details
- **Documentation:** Must include version control and approval dates

### File Quality Requirements
- **Images:** Minimum 1920x1080 resolution, PNG format preferred
- **Videos:** 1080p minimum, MP4 format, maximum 5 minutes
- **Reports:** Machine-readable formats preferred (JSON, CSV, XML)
- **Documents:** PDF/A format for long-term preservation

## Compliance Mapping

| Checkpoint | Standard | Evidence Type | Retention Period |
|------------|----------|---------------|------------------|
| CHK-001 | ISO 29148 | Documentation | 7 years |
| CHK-004 | GDPR Art. 7 | Technical Proof | 6 years |
| CHK-012 | PCI DSS v4.0.1 | Technical + Legal | 3 years |
| CHK-015 | WCAG 2.2 AA | Technical Proof | 5 years |
| CHK-017 | Security Best Practice | Documentation | 5 years |
| CHK-019 | OWASP ASVS | Technical Assessment | 3 years |
| CHK-021 | NIST SSDF | Technical + Legal | 7 years |

## Access Control

### Directory Permissions
- **Read Access:** Project team, auditors, compliance officers
- **Write Access:** Designated evidence collectors only
- **Admin Access:** Project lead, compliance lead

### Sensitive Information Handling
- **PII Redaction:** Required for all screenshots containing user data
- **Credential Protection:** No credentials or tokens in evidence files
- **Third-Party Data:** Obtain explicit permission before including

## Audit Trail

All evidence collection activities must be logged with:
- **Collector:** Name and role of person collecting evidence
- **Timestamp:** UTC timestamp of collection
- **Method:** Tools and procedures used
- **Validation:** Review and approval information

## Maintenance

### Regular Reviews
- **Monthly:** Evidence completeness check
- **Quarterly:** File integrity verification
- **Annually:** Retention policy compliance review

### Updates and Versioning
- **File Updates:** Create new version with updated timestamp
- **Directory Changes:** Update this README with change log
- **Standard Changes:** Review evidence requirements against new standards

---

**Document Control:**
- Version: 1.0
- Last Updated: 2025-09-09
- Next Review: 2025-12-09
- Owner: Compliance Team
