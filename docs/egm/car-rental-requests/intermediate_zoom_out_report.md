# Stage 8: Intermediate Zoom-Out Review

**Target:** `docs/superpowers/specs/2026-12-22-car-rental-requests.md` (full file, lines 1–72)

**Review status:** concluded at the user's request. Both Major findings below were resolved during implementation planning Task 1; the details are retained here as the review record.

## Reviewer completion

`egm-zoom-out` completed in a fresh context. It read the target, zoom-out persona and standard, prior EGM reports, and the project context files. It reviewed the updated specification and searched the existing request model, service, form schema, list resource, and exporter for reuse.

## New finding

### Major — Car budgets omit their rental-period basis

**Affected scope:** Behavior, car details (line 18).

The spec says car budgets are recorded in the selected currency, but does not say whether either amount is daily, monthly, or for the total rental period. Approved decision `D-094` requires the employee to select one of these bases when a car budget is entered. The existing application already has `car_budget_basis`; the form requires it when either car budget is present, and `RequestService` validates it. Without the basis, staff cannot interpret or compare the amounts reliably.

**Suggested clarification:** Add a required budget basis of daily, monthly, or total rental period whenever either car budget is entered.

## Carried-forward comprehension finding

### Major — Existing lifecycle and compatibility rules remain undefined

**Affected scope:** Behavior; Boundaries; Success criteria.

The Stage 6 comprehension report found that the specification does not explain the existing request lifecycle, outcomes, department access rules, or real-estate aftercare behavior. The Stage 7 additions describe the intended car-specific rules but do not define the existing behavior that must be preserved or link to the relevant sections of the project documents. This finding remains open.

## Review dimensions with no new finding

- The single-request design addresses the stated problem of recording car-rental requests and reduces duplicate registration for combined services.
- The scope excludes speculative fleet inventory, availability, and booking workflows.
- The added architecture and risk sections did not introduce a separate request system or a reinvention concern.
- Code search found reuse of `RentalRequest`, `RequestService`, `RequestFormSchema`, `SectionRequestResource`, and `RentalRequestExporter` for the proposed shared request flow.
- No premature optimization or broader architectural dead-end was identified.

## Resolution record

- The spec now states the daily, monthly, or total-period basis required whenever either car budget amount is entered, matching `D-094`.
- The spec now states the shared request status, distinguishes stage/status/outcome, requires a next follow-up for active requests, and links to the existing lifecycle, rental fields, car decision, and aftercare workflow.
