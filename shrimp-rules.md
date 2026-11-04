# WordPress Experience & Itinerary Management Plugin Suite - Development Standards

## Project Overview

**Technology Stack:** WordPress 6.4+, WooCommerce 8.0+, PHP 8.1+, MySQL 8.0+
**Current Phase:** SRS Audit Compliance & Requirements Specification
**Primary Objective:** Achieve A-grade SRS audit compliance (9/10+ in all 8 dimensions)
**Delivery Target:** Contract-binding, execution-ready WordPress plugin specification

## Critical File Coordination Rules

### Multi-File Update Requirements

**MANDATORY:** When updating any file, check and update all dependent files:

- **README.md (SRS) changes** → MUST update:
  - `srs_audit_checklist.csv` (Status column for related checkpoints)
  - `rtm_starter.csv` (SRS_Refs column for affected requirements)
  - `acceptance_core.feature` (add/modify Gherkin scenarios if needed)

- **srs_audit_checklist.csv changes** → MUST update:
  - `rtm_starter.csv` (Status column to match audit progress)
  - Evidence files in `/evidence/` directory

- **rtm_starter.csv changes** → MUST update:
  - `srs_audit_checklist.csv` (corresponding checkpoint status)
  - Code area references must be valid paths

- **acceptance_core.feature changes** → MUST update:
  - `rtm_starter.csv` (Test_ID column with scenario references)
  - Evidence collection requirements

## Audit Compliance Workflow

### Status Progression Rules

**STRICT ORDER:** Gap → TBD → Mapped → Complete

- **Gap to TBD:** Owner and Due date assigned
- **TBD to Mapped:** Requirement text added to SRS, AC defined, test identified
- **Mapped to Complete:** Evidence collected, test passed, stakeholder approved

### P0 Priority Enforcement

**BLOCKING RULE:** NO P1 work until ALL P0 items are Complete
**BLOCKING RULE:** NO P2 work until ALL P1 items are Complete

**P0 Critical Items (MUST complete first):**
- CHK-001: Change control workflow
- CHK-004: Consent banner implementation
- CHK-006: uninstall.php data removal
- CHK-012: PCI SAQ-A hosted fields
- CHK-015: WCAG 2.2 AA test plan
- CHK-017: Security disclosure policy
- CHK-019: Threat model documentation
- CHK-021: SBOM generation policy

### Owner Assignment Protocol

**REQUIRED FORMAT:** `[Name] - [Role]` (e.g., "John Smith - Tech Lead")
**DUE DATE FORMAT:** YYYY-MM-DD
**EVIDENCE FOLDER:** `/evidence/CHK-XXX/` for each checkpoint

## WordPress Plugin Standards

### Required Files for Implementation Phase

**MUST CREATE when moving to implementation:**

- `uninstall.php` - Data removal when admin opts-in
- `readme.txt` - WordPress.org compliance format
- `.phpcs.xml.dist` - WordPress Coding Standards
- `/includes/privacy/` - WP privacy exporter/eraser integration
- `/evidence/` - Compliance proof storage

### Plugin Architecture Rules

- **Custom Post Types:** Use prefix `experience_`
- **Database Tables:** Use prefix `wp_experience_`
- **Options:** Use prefix `experience_`
- **Text Domain:** `experience-plugin`
- **Minimum PHP:** 8.1
- **Minimum WordPress:** 6.4

## Evidence Management

### Directory Structure

```
/evidence/
├── CHK-001-change-control/
├── CHK-004-consent-banner/
├── CHK-012-pci-saq-a/
│   ├── network-traces/
│   ├── psp-aoc.pdf
│   └── screenshots/
├── CHK-015-wcag-tests/
│   ├── axe-core-reports/
│   ├── manual-testing/
│   └── assistive-tech/
└── README.md
```

### File Naming Conventions

- **Screenshots:** `YYYY-MM-DD-[description].png`
- **Reports:** `YYYY-MM-DD-[tool-name]-report.[ext]`
- **Traces:** `YYYY-MM-DD-network-trace.har`
- **Test Results:** `YYYY-MM-DD-[test-type]-results.[ext]`

### Evidence Requirements by Checkpoint

**CHK-012 (PCI SAQ-A):**
- Network capture showing hosted payment origin
- Screenshots of PSP-hosted fields
- Log search proving no PAN anywhere
- Copy of PSP AOC document

**CHK-015 (WCAG 2.2):**
- axe-core CI report
- Manual screen reader checklist
- Focus management test results
- Target size validation

**CHK-017 (Security Disclosure):**
- Published disclosure policy
- Security contact verification
- Response timeline documentation

## SRS Management Rules

### Version Control Requirements

- **Version format:** X.Y (major.minor)
- **Change tracking:** All modifications in revision history table
- **Approval matrix:** Must have client signature before implementation
- **Baseline control:** No changes without formal CR process

### Section Update Protocols

**When adding new requirements:**
1. Assign unique FR-X.Y or NFR-XXX-Y identifier
2. Add to rtm_starter.csv with status "Unmapped"
3. Update audit checklist if compliance-related
4. Add acceptance criteria with AC-X.Y identifier

**When modifying existing requirements:**
1. Update revision history in README.md
2. Mark affected RTM entries for review
3. Update related audit checkpoint status
4. Document impact in change request

## Traceability Matrix Rules

### RTM Maintenance Protocols

**Column Requirements:**
- **Req_ID:** Must match SRS identifiers exactly
- **Use_Cases:** Reference UC-XX format from SRS
- **Test_ID(s):** Link to acceptance_core.feature scenarios
- **Code_Area(s):** Valid file paths (future implementation)
- **Status:** One of [Unmapped, Mapped, Implemented, Tested, Complete]

**Update Triggers:**
- New requirement added → Add RTM row with "Unmapped" status
- Requirement modified → Review and update RTM row
- Test created → Update Test_ID column
- Code implemented → Update Code_Area and Status

## AI Agent Decision Trees

### When to Update Audit Status

```
IF requirement text is testable AND unambiguous
  AND owner assigned AND due date set
  THEN status = "TBD"

IF requirement mapped to test AND code area identified
  THEN status = "Mapped"

IF evidence collected AND test passed AND approved
  THEN status = "Complete"
```

### Priority Resolution

```
IF multiple P0 items exist
  THEN process in CHK-ID numerical order

IF P0 blocked by external dependency
  THEN document blocker in Notes column
  AND escalate to project manager

IF evidence missing for "Complete" status
  THEN revert to "Mapped" status
  AND specify missing evidence in Notes
```

## Prohibited Actions

### NEVER DO:

- **Change audit priorities** (P0/P1/P2 are fixed)
- **Skip P0 items** to work on lower priority
- **Update SRS without updating RTM** and audit checklist
- **Mark status "Complete" without evidence** in /evidence/ folder
- **Modify requirement IDs** once assigned in RTM
- **Delete audit checkpoints** (mark as "Not Applicable" if needed)
- **Implement code before SRS approval** and P0 completion
- **Update single file** without checking coordination requirements

### ALWAYS VERIFY:

- **File dependencies** before making changes
- **P0 completion** before P1 work
- **Evidence collection** before status progression
- **RTM synchronization** with SRS and audit checklist
- **Owner assignment** for all TBD items
- **Due date realism** based on dependencies

## Compliance Gates

### Phase Transition Requirements

**SRS to Implementation Transition:**
- ALL P0 audit items = "Complete"
- RTM coverage ≥ 95% of requirements
- Client approval signatures obtained
- Evidence archive complete and verified

**Implementation to Testing Transition:**
- ALL P1 audit items = "Complete"
- Code coverage ≥ 80%
- Security testing completed
- Accessibility validation passed

**Testing to Release Transition:**
- ALL P2 audit items addressed
- UAT sign-off obtained
- Compliance evidence archived
- Release notes and migration guide completed

## Emergency Protocols

### P0 Blocker Resolution

1. **Document blocker** in audit checklist Notes
2. **Escalate immediately** to project stakeholders
3. **Identify alternative approach** if possible
4. **Update timeline** for dependent items
5. **Communicate impact** to all affected parties

### Audit Failure Recovery

1. **Identify root cause** of compliance gap
2. **Create remediation plan** with timeline
3. **Update affected documentation**
4. **Re-collect evidence** if necessary
5. **Schedule re-audit** with stakeholders
