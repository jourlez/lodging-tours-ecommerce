# WCAG 2.2 AA Accessibility Testing Template

## Purpose
This template guides comprehensive accessibility testing for WCAG 2.2 AA compliance.

## Testing Framework

### 1. Automated Testing (axe-core)
**Tool Setup:**
- Install axe DevTools browser extension
- Configure axe-core CI integration
- Set WCAG 2.2 AA standard level

**Test Execution:**
```bash
# Run axe-core via CLI
npx @axe-core/cli http://localhost:3000 --save results.json
```

**Report Format:**
- JSON output for programmatic analysis
- HTML report for stakeholder review
- Naming: YYYY-MM-DD-axe-core-report.json

### 2. Manual Testing Checklist

#### Keyboard Navigation
- [ ] All interactive elements reachable via Tab
- [ ] Tab order is logical and consistent
- [ ] Focus indicators clearly visible
- [ ] No keyboard traps
- [ ] Skip links functional

#### Screen Reader Testing
**Tools:** NVDA (Windows), JAWS (Windows), VoiceOver (macOS)

- [ ] Page structure announced correctly
- [ ] Form labels associated properly
- [ ] Error messages announced
- [ ] Dynamic content changes announced
- [ ] Images have appropriate alt text

#### Focus Management
**WCAG 2.2 New Criteria:**
- [ ] Focus Not Obscured (Level AA) - focused element at least partially visible
- [ ] Focus Appearance (Level AAA) - focus indicator meets contrast requirements

#### Target Size (WCAG 2.2)
- [ ] All targets minimum 24x24 CSS pixels
- [ ] Exception: inline text links
- [ ] Spacing: at least 24 CSS pixels to next target

### 3. Mobile Accessibility Testing
**Tools:** TalkBack (Android), VoiceOver (iOS)

- [ ] Touch exploration functional
- [ ] Swipe navigation logical
- [ ] Voice commands responsive
- [ ] Zoom to 200% without horizontal scroll

## Test Scenarios

### Critical User Flows
1. **Account Registration/Login**
2. **Product Search and Selection**
3. **Shopping Cart Management**
4. **Checkout Process**
5. **Booking Confirmation**

### Testing Environment
- **Desktop:** Chrome, Firefox, Safari, Edge
- **Mobile:** iOS Safari, Android Chrome
- **Screen Readers:** Latest versions only
- **Zoom Levels:** 100%, 200%, 400%

## Evidence Collection

### Required Files per Test
- **Screenshots:** Focus states, error conditions
- **Videos:** Screen reader navigation (max 5 min)
- **Reports:** Tool outputs in JSON/HTML format
- **Checklists:** Completed manual test forms

### File Naming Convention
- **Automated:** YYYY-MM-DD-[tool]-[page]-report.[ext]
- **Manual:** YYYY-MM-DD-manual-[scenario]-results.csv
- **Video:** YYYY-MM-DD-screenreader-[flow].mp4
- **Screenshots:** YYYY-MM-DD-focus-[element].png

## Pass/Fail Criteria

### Level AA Requirements (Must Pass)
- **0 Critical Issues** from automated testing
- **All manual checklist items** completed successfully
- **Screen reader compatibility** for all major flows
- **Keyboard accessibility** for all functions

### Documentation Requirements
- Test environment specifications
- Tool versions and configurations
- Date/time of testing execution
- Tester name and qualifications
- Remediation recommendations for any issues found

## Retesting Protocol
- **After fixes:** Re-run failed test cases only
- **Before release:** Full regression testing
- **Documentation:** Update test results with fix verification
