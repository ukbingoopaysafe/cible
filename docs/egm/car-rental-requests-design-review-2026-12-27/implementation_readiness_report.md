# Stage 9: Implementation Readiness Test

**Target:** `docs/designs/car-rental-requests.md`, DetailedRange from line 88 to end.

## Blocker

### Blocker — the existing implementation plan still requires combined requests

**Affected scope:** `docs/superpowers/plans/2026-12-23-car-rental-requests.md`, Goal, Architecture, Global Constraints, and Tasks 2–5; target design's file row for that plan at line 120.

The existing plan still requires `property_and_car`, adding car service to an existing property request, and combined closure. For example, it lists `property_and_car` as an enum case at line 78 and retains a test that changes a property request into a combined request at lines 109–111. An implementer following those tasks would restore behavior this design removes. Rewrite the plan's goals, constraints, interfaces, tasks, test names, UI/export assertions, and review focus to use one service per row before treating it as an execution plan.

## Major Findings

### Major — migration conversion requires decisions about state and history

**Affected scope:** `Detailed Implementation Plan`, migration preflight and conversion paragraphs.

The conversion instruction identifies a forward conversion but does not specify how it assigns shared owner, contact, status, follow-up, activities, reassignment/audit history, notifications, outcome, and close reason. It also omits car-specific field transfer and behavior for paused or closed combined rows whose car stage cannot supply an independent outcome. Current car-stage history is stored in `rental_request_stage_histories`; audit events are separate request-keyed records. Define the migration action and mapping rules, or require an environment-specific conversion design before converting rows with ambiguous shared history.

The rollout instructions also use two thresholds: “not been applied to a shared environment” and “never rewrite an applied migration.” State one rule for local, shared, and deployed databases. Cover applied migrations with no combined rows and existing car-only rows, not only `property_and_car` rows. Preserve the car-only `car_unavailable` close reason when removing combined-service behavior.

### Major — car validation and closure rules are not explicit enough to implement

**Affected scope:** Target file table, `app/Services/RequestService.php` row, and `Verification Plan`.

“Enforce service-specific required fields and final car-stage/outcome matching” does not name the rules. Specify that driver choice is required; dates, preferred type, and budget amounts are optional; a budget period is required if either amount is entered; return cannot precede pickup when both dates are present; and state the budget currency default. Specify the closure mapping (`car_rented` → successful; `car_unfulfilled` → unsuccessful), that `car_unavailable` applies only to car requests, and that unsuccessful closure still requires an active close classification.

### Major — migration default coverage may miss database behavior

**Affected scope:** `Target Files to Create or Modify`, `tests/Feature/CarRentalRequestPersistenceTest.php` row.

“Verify legacy rows default to property” can pass if `RequestService` supplies the value even when the database default is wrong. Require a persistence-level insert without `service_type`, bypassing `RequestService`, then assert the stored type is `property` and existing property ID/data remain intact.

### Major — sibling reminder isolation is not tested

**Affected scope:** `Verification Plan`, “Workflow checks”; relevant file rows for request workflow and notification behavior.

The design says requests own separate follow-up dates and reminders, but the listed checks do not prove both requests can have due reminders at once or that acting on one cannot create, suppress, or retire the sibling's reminder. Name the relevant notification/reminder service and test file if implementation changes are required, and add assertions for two same-customer request IDs.

## Nit Findings

- **Migration wording:** “Remove any support for a combined service from migration data or close-reason behavior” does not identify the data/branch to remove and could be read as removing the car-only close reason. Name the combined-service branch and retain `car_unavailable` for car requests.
- **Resale export target:** Name `app/Exports/ResaleRequestExporter.php` in the export-isolation verification.
- **Canonical design destination:** Replace “link to the canonical design document” with the explicit path `docs/designs/car-rental-requests.md`.
- **Claim provenance:** Replace “The owner reports no historical car requests” with a named source or clearer attribution. The environment preflight remains required.
- **Migration term:** Replace “candidate car rows” with the exact `service_type` values and car fields to inspect, plus the action for each result.
- **Guard wording:** In the last paragraph, replace “property-only behavior” with “property-specific operations.”
- **Alternative rejection wording:** Remove the repeated “Rejected by the author” prefix under the “Reason for Rejection” headings.
- **Alternative B trade-offs:** Name the specific cross-model costs or qualify coordination/duplication across the listed areas as risks rather than certainties.

## Reviewer Completion

- `egm-implementation-readiness`: completed on retry; read persona, standard, DetailedRange, and declared project context.
- `egm-codebase-details`: completed on retry; confirmed referenced paths and existing guards. Identified the stale implementation plan and checked current request-stage and audit history storage.
- `egm-style`: completed on retry; reviewed DetailedRange and declared project context.
