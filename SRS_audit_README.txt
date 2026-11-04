SRS Audit Pack — WordPress Experience & Itinerary Plugin
Generated: 2025-09-09

FILES
-----
1) srs_audit_checklist.csv
   - 220 checkpoints across 8 audit dimensions.
   - Columns: ID, Dimension, Subarea, Checkpoint, Priority, Status, Evidence to Collect, Owner, Due, SRS_Refs, Notes.
   - P0 items are pre-marked as 'Gap' (change control, uninstall/erasure, DR, CSP/SRI, disclosure policy, WCAG plan, consent UX, threat model, SBOM).

2) rtm_starter.csv
   - Starter traceability mapping for every FR-*, plus key NFR/INT/BR.
   - Fill Test_ID(s), Code_Area(s), and set Status to 'Mapped' as you implement.

3) acceptance_core.feature
   - Gherkin scenarios for PCI SAQ-A, 3DS, RFC 5545 .ics export, delivery slots, proof of delivery, accessibility, DSRs, uninstall erasure.
   - Import into your e2e framework and wire to step definitions.

4) SRS_audit_README.txt
   - This file.

RECOMMENDED NEXT STEPS
----------------------
- Assign owners/dates for all P0 in srs_audit_checklist.csv.
- Extend rtm_starter.csv until every FR/NFR/INT/BR has at least one test and code area.
- Commit acceptance_core.feature and make CI fail on @pci, @a11y, @delivery criticals.
- Store compliance evidence (network traces, screenshots, reports) in /evidence/ with dates.

GOOD LUCK! 🚀
