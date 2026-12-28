# Consolidated EGM Review Report

**Target:** `docs/designs/car-rental-requests.md`  
**Pipeline:** Consolidated full review, Stages 5–9  
**Review date:** 2026-12-27

## Result

All five review stages completed. The design's one-service-per-request architecture addresses the stated lifecycle conflict and reuses the current rental request infrastructure. The review found one blocker and six major action groups. The implementation-readiness stage also found a current plan that still describes the superseded combined-service behavior. No production code was changed during this review.

## Prioritized Actions

### 🔴 Blocker — rewrite the existing implementation plan before implementation

**Evidence:** `docs/superpowers/plans/2026-12-23-car-rental-requests.md` still specifies combined requests in its Goal, Architecture, and Global Constraints. Its enum contract includes `property_and_car` at line 78, and Task 3 retains tests that add car service to a property request at lines 109–111. The target's `Detailed Implementation Plan`, file row for this plan, says to replace those tasks, but the checked-in plan still instructs the opposite behavior.

**Action:** Rewrite the plan's goal, architecture, global constraints, interfaces, task steps, test names, UI/export assertions, and review focus for one service per row. Remove add/remove-service and combined-closure requirements. Reconcile the spec and other linked docs in the same implementation sequence before using the plan to guide code changes.

### 🟡 Major M1 — define a complete migration and conversion decision tree

**Evidence:** Target `Detailed Implementation Plan`, paragraph beginning “Before changing the candidate migration…” and the next paragraph. The text distinguishes “not been applied to a shared environment” from “never rewrite an applied migration,” and only describes combined rows. It omits applied-with-no-combined-rows and car-only cases. The conditional conversion says to preserve car-stage history but does not map other state.

**Action:** State one rule for revising a pending migration versus adding a forward migration across local, shared, and deployed environments. Preflight exact service types and car fields. Define paths for zero candidate rows, car-only rows, and combined rows. For combined rows, state how to retain the property ID and links, create the car row, transfer car fields and stage history, and preserve or resolve owner/contact, status, follow-up, activities, reassignment history, audit events, notifications, outcome, and close reason. Define paused/closed-row behavior where car stage and outcome do not match. Do not convert ambiguous history without an explicit data-specific mapping. Keep the car-only `car_unavailable` close reason.

### 🟡 Major M2 — make D-094 supersession unambiguous

**Evidence:** Target `Technical Plan (Architecture)` says “Update D-094,” while the `docs/DECISIONS.md` file row says to “Add a new decision that supersedes D-094.” The project decision rules require an approved decision to be replaced by a new record with rationale and impact.

**Action:** Use one instruction: add a new decision that explicitly supersedes D-094, record the rationale and affected behavior, and preserve D-094 as historical. Ensure the PRD, data model, workflow, acceptance tests, spec, and plan all point to the replacement decision.

### 🟡 Major M3 — specify car request validation and closure rules

**Evidence:** Target file row for `app/Services/RequestService.php` says “Enforce service-specific required fields and final car-stage/outcome matching” without listing the validation contract.

**Action:** State the required driver choice; optional pickup/return dates, preferred type, and budgets; period requirement when either budget is present; date ordering; and currency default. State `car_rented` → successful, `car_unfulfilled` → unsuccessful, `car_unavailable` as car-only, and the close-classification requirement for unsuccessful closure. Add tests for each rule and invalid combination.

### 🟡 Major M4 — verify database defaults and independent reminders

**Evidence:** Target rows for `CarRentalRequestPersistenceTest.php` and the `Verification Plan`. The current default test could pass through application-level defaulting, and workflow checks do not prove two reminders for same-customer requests remain independent.

**Action:** Insert a legacy row without `service_type` below the service layer and assert the database stores `property` while preserving row ID and property data. Add same-customer reminder tests proving both requests can be due and an action on one cannot create, suppress, or retire the other's reminder. Name/update the reminder service and test file if needed.

### 🟡 Major M5 — require operational service identity and count semantics

**Evidence:** Target `Technical Plan (Architecture)`, paragraph beginning “The shared create form…” and `Verification Plan`. The design labels and filters list rows by service but does not require reminder and closure views to identify each request or define request-versus-customer reporting.

**Action:** Require service and request identity in reminder/closure contexts. Define reports to distinguish the number of service requests from the number of unique rental customers. Add checks for two requests on one customer and verify filters/counts and closure views keep them distinct.

### 🟡 Major M6 — clarify applied-migration editing and close-reason wording

**Evidence:** Target migration file row says “Modify, if pending” and “never rewrite an applied migration,” while the paragraph above permits in-place revision when not applied “to a shared environment.” The same row says “Remove any support for a combined service from migration data or close-reason behavior.”

**Action:** Use a single definition of “pending” based on migration history for every persistent environment, and direct all already-applied cases to a forward migration. Name the combined-service close-reason branch to remove; explicitly keep `car_unavailable` for car-only requests.

## Nit Actions

- Name `app/Exports/ResaleRequestExporter.php` in the resale-export isolation check.
- State `docs/designs/car-rental-requests.md` as the canonical design destination.
- Replace “The owner reports…” with clear source attribution; keep the database preflight regardless.
- Replace “candidate car rows” with exact service-type/field criteria and actions.
- Use “property-specific operations” instead of “property-only behavior.”
- Remove repeated “Rejected by the author” wording under each “Reason for Rejection” heading.
- In Alternative B, identify specific cross-model coordination costs or qualify them as possible risks.

## Traceability Matrix

| Raw finding | Consolidated action |
| --- | --- |
| Stage 5 zoom-out: conversion leaves owner/contact/follow-up/activity/reassignment/notification/close context unmapped | M1 |
| Stage 5 inventive review: no false compromise detected | No action |
| Stage 6 comprehension: applied migration with no combined rows is unspecified | M1, M6 |
| Stage 6 comprehension: final car-stage/outcome pairs missing | M3 |
| Stage 6 comprehension: combined-row split does not map car fields and shared state | M1 |
| Stage 6 comprehension: resale export target unnamed | Nit 1 |
| Stage 6 comprehension: canonical design path unnamed | Nit 2 |
| Stage 6 comprehension: “owner” source is ambiguous | Nit 3 |
| Stage 7 design critic: D-094 replacement is unclear | M2 |
| Stage 7 design critic and structural review: risks/mitigations and operational count/identity requirements missing | M5 |
| Stage 7 style: preflight term vague | Nit 4; also M1 if migration branching remains unclear |
| Stage 7 style: repeated rejection attribution | Nit 6 |
| Stage 7 style: Alternative B overstates coordination as inevitable | Nit 7 |
| Stage 8 zoom-out: migration, D-094, mapping, and operational visibility findings remain | M1, M2, M3, M5, M6 |
| Stage 8 zoom-out: customer-context prefill already exists | Resolved; retain current customer-context path |
| Stage 9 implementation readiness: stale implementation plan requires combined requests | Blocker |
| Stage 9 implementation readiness and codebase review: migration state/history and paused/closed row conversion undefined | M1 |
| Stage 9 implementation readiness: service field and closure contract incomplete | M3 |
| Stage 9 implementation readiness: persistence test may not prove DB default | M4 |
| Stage 9 implementation readiness: sibling reminder behavior lacks tests | M4 |
| Stage 9 style: local/shared applied-migration threshold unclear | M1, M6 |
| Stage 9 style: close-reason removal could include car-only reason | M1, M6 |
| Stage 9 style: “property-only behavior” imprecise | Nit 5 |

## Stage Reports

- [Stage 5: Initial Zoom-Out Review](./zoom_out_report.md)
- [Stage 6: Comprehension Test](./comprehension_report.md)
- [Stage 7: Critic Review](./critic_report.md)
- [Stage 8: Intermediate Zoom-Out Review](./intermediate_zoom_out_report.md)
- [Stage 9: Implementation Readiness Test](./implementation_readiness_report.md)
- [Execution Record](./review_execution_record.md)

## Review Completion

The fresh-context isolation probe passed. All Stage 5–9 reviewers completed the required reads and returned results. Three Stage 9 reviewers initially hit a usage limit; each was retried once and completed. Host instruction-file exclusion from child context was not independently verified.
