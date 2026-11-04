# Network Trace Collection Template

## Purpose
This template guides the collection of network traffic evidence for PCI DSS SAQ-A compliance.

## Required Evidence
- HAR files showing hosted payment field origins
- Network captures proving no PAN data traversal
- SSL/TLS certificate validation logs

## Collection Process

### 1. Browser Setup
- Open Chrome/Firefox Developer Tools
- Navigate to Network tab
- Clear existing requests
- Enable "Preserve log"

### 2. Transaction Flow
- Start recording network activity
- Navigate to checkout page
- Enter test payment data (use test cards only)
- Complete payment process
- Stop recording

### 3. Export HAR File
- Right-click in Network tab
- Select "Save all as HAR with content"
- Save as: YYYY-MM-DD-checkout-network-trace.har

## Validation Checklist
- [ ] Payment fields load from PSP domain (not platform domain)
- [ ] No PAN data in request/response bodies
- [ ] SSL/TLS encryption verified
- [ ] All payment-related requests captured
- [ ] File naming convention followed

## Test Card Numbers (Use Only These)
- Visa: 4242424242424242
- Mastercard: 5555555555554444
- American Express: 378282246310005

**NEVER use real payment data in testing**
