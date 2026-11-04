# Evidence Validation Checklist

## Purpose
This checklist ensures all collected evidence meets audit compliance standards before final submission.

## Pre-Submission Validation

### File Quality Standards
- [ ] **File Naming:** All files follow YYYY-MM-DD-[description].[ext] convention
- [ ] **File Integrity:** No corrupted files, all files open correctly
- [ ] **File Size:** Screenshots minimum 1920x1080, videos maximum 5 minutes
- [ ] **File Format:** PDFs are PDF/A, reports are machine-readable (JSON/CSV)

### Content Completeness

#### CHK-001: Change Control
- [ ] Workflow documentation present and current
- [ ] Impact analysis templates included
- [ ] Approval matrix with actual signatures
- [ ] Version control procedures documented

#### CHK-004: Consent Banner
- [ ] Screenshots of all banner states (accept/reject/customize)
- [ ] Consent logging mechanism evidence
- [ ] Cookie categorization documentation
- [ ] User withdrawal flow demonstration

#### CHK-006: Uninstall/Data Erasure
- [ ] uninstall.php code review documentation
- [ ] Test evidence of complete data removal
- [ ] WordPress privacy tools integration proof
- [ ] Cache purging schedule documentation

#### CHK-009: Backup/Restore & DR
- [ ] RPO/RTO mapping per system component
- [ ] Backup frequency and encryption documentation
- [ ] DR drill execution reports
- [ ] Recovery runbook validation

#### CHK-012: PCI SAQ-A
- [ ] Network traces proving hosted fields (HAR format)
- [ ] Screenshots showing PSP domain origins
- [ ] Log searches confirming no PAN storage
- [ ] Current PSP AOC document
- [ ] SAQ-A eligibility checklist completed

#### CHK-015: WCAG 2.2 AA
- [ ] axe-core automated test reports (JSON)
- [ ] Manual accessibility testing checklists
- [ ] Screen reader test videos/transcripts
- [ ] Focus management validation
- [ ] Target size compliance measurements

#### CHK-017: Security Disclosure
- [ ] Published security policy document
- [ ] Security contact verification
- [ ] Process documentation with SLA timelines
- [ ] Sample incident response evidence

#### CHK-019: Threat Model
- [ ] ASVS L2 control mapping
- [ ] OWASP API Top 10 assessment
- [ ] Attack surface analysis
- [ ] Abuse case documentation

#### CHK-021: SBOM
- [ ] Software Bill of Materials (SPDX format)
- [ ] Vulnerability scan reports
- [ ] Dependency update procedures
- [ ] Patch management policies

### Metadata Requirements
- [ ] **Collection Date:** Clearly documented for all evidence
- [ ] **Collector Information:** Name and role of evidence collector
- [ ] **Test Environment:** Specifications and versions documented
- [ ] **Methodology:** Collection procedures documented

### Access Control Verification
- [ ] **PII Redaction:** All personally identifiable information removed
- [ ] **Credential Protection:** No passwords or tokens visible
- [ ] **Third-Party Consent:** Permission obtained for external data

### Traceability Validation
- [ ] **Requirement Mapping:** Each evidence file maps to specific requirements
- [ ] **Cross-References:** Links between evidence and audit checkpoints verified
- [ ] **Version Control:** Evidence versioning documented

## Final Submission Checklist

### Organization
- [ ] All evidence in correct directories
- [ ] Directory structure matches documentation
- [ ] .gitkeep files preserve empty directories
- [ ] README files present and current

### Documentation
- [ ] Evidence collection methodology documented
- [ ] Quality standards compliance verified
- [ ] Validation results documented
- [ ] Approval signatures collected

### Audit Readiness
- [ ] Evidence package complete for all P0 checkpoints
- [ ] Supporting documentation available
- [ ] Contact information for evidence collectors available
- [ ] Evidence retention schedule documented

---

**Validation Completed By:** ___________________  
**Date:** ___________________  
**Next Review Due:** ___________________
