# Task list: Separate property and car rental requests

- [x] Inspect local migration history and request data; apply the additive car-rental migration while preserving existing property rows.
- [x] Add D-095 superseding D-094 and align product documents.
- [x] Replace combined-service plan/spec/acceptance language.
- [x] Restrict service type to property or car; prove database property default directly.
- [x] Implement independent creation, validation, stage, and closure rules.
- [x] Verify property-operation and aftercare boundaries.
- [x] Prove same-customer reminders remain independent.
- [x] Update request UI, audit, linked-customer view, and rental export.
- [x] Verify resale export remains isolated.
- [x] Run focused tests, full suite, PHP syntax checks, and `git diff --check`.
- [x] Confirm no unresolved local migration conversion and no active combined-service behavior remain.
- [ ] Before deployment, inspect migration history and service rows in staging and production; stop if any combined or unknown service type needs mapping.
