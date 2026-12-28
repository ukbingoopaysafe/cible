# Stage 6: Comprehension Test

## What this proposes

The document adds car rentals as a service on the existing rental request, so one request can cover a property, a car, or both. Car requests gain driver, date, type, budget, and follow-up-stage fields; property requests retain their current fields. Requests continue to use the shared lifecycle, while car-only and combined requests have separate rules for recording the car result. The feature excludes fleet management and booking workflows.

## How the existing system works, per this document

The document says existing requests are property requests with area and property fields, shared customer, contact, owner, and follow-up data, and an active, paused, or closed lifecycle with an outcome. Property requests also have recommendation, inspection, viewing, deal, and aftercare behavior. Department access rules are meant to remain in place. The document does not describe the current lifecycle, outcomes, access rules, or aftercare process in enough detail to explain how they work.

## Findings

### Major — Existing lifecycle and compatibility rules need definitions

**Affected scope:** Behavior; Boundaries; Success criteria

The spec relies on existing lifecycle, outcome, department access, and real-estate aftercare behavior, but does not explain their rules or how they apply to the new service combinations. It names `docs/WORKFLOWS.md`, `docs/DATA_MODEL.md`, and `docs/DECISIONS.md` without linking to relevant sections. A new reader can understand the compatibility goal but cannot tell what existing behavior must be preserved or how to verify that the new closure rules fit it.

### Major — “Owner” is not defined

**Affected scope:** Objective; Behavior — shared request data

“Owner” is listed as data shared by property and car requests, but the document does not explain who the owner is or how the concept applies to a car-only request. That leaves the meaning and use of this shared field unclear.

### Nit — Car budget fields need a short definition

**Affected scope:** Behavior — car details

The “customer/market budget pair and currency” is not defined: the spec does not explain what each budget represents or whether the currency is shared by both values. The boundary clarifies that these budgets are separate from property budgets, but not what staff should enter in each car field.
