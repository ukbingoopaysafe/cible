# Implementation plan: Separate property and car rental requests

## Authority

- Design: [`docs/designs/car-rental-requests.md`](../docs/designs/car-rental-requests.md)
- Decision: `D-095` in [`docs/DECISIONS.md`](../docs/DECISIONS.md), superseding historical `D-094`
- Detailed tasks: [`docs/superpowers/plans/2026-12-23-car-rental-requests.md`](../docs/superpowers/plans/2026-12-23-car-rental-requests.md)

## Required outcome

Each `RentalRequest` row represents one service (`property` or `car`). A customer may have one request of each type using the same customer profile. Service fields, owner, contact, stage, status, follow-up, activities, reminders, outcome, and closure stay independent per request.

## Execution order

1. Check migration state and row data in each environment. Do not rewrite an applied migration. Stop any combined-row conversion until a row-specific mapping for fields and history is approved.
2. Record D-095 and align the product spec, data model, workflows, acceptance criteria, glossary, and implementation plan.
3. Replace combined-service enum, validation, and lifecycle behavior with exclusive property/car request rows.
4. Preserve property-operation and aftercare boundaries; test independent request reminders.
5. Update the shared form, list, details, audit, customer request view, separate request/customer dashboard totals, and rental export.
6. Run focused tests, the full suite, PHP syntax checks, and `git diff --check`.

## Release gate

Do not release while any environment has an unresolved combined request or while the previous implementation plan still instructs combined-service behavior. Verify service-specific visibility, unique-customer versus request counts, rental authorization, and resale-export isolation.
