# Car Rental Requests Implementation Plan

> **For agentic workers:** Execute the tasks in order. Each task is test-first and ends with a focused verification command. The approved design is `docs/designs/car-rental-requests.md`; this plan implements D-095 and supersedes the combined-service steps that were previously recorded here.

**Goal:** Record property and car rental needs as separate `RentalRequest` rows. Reuse one rental customer profile when needed and keep each request lifecycle independent.

**Architecture:** Keep one table, model, request service, and Filament resource. `service_type` is only `property` or `car`. Service type cannot change after creation. The two requests may share `customer_id`; request-owned state and reminders remain separate.

**Tech Stack:** PHP 8.2+, Laravel 12, MySQL, Filament 5, Livewire, PHPUnit.

**Spec:** [`docs/superpowers/specs/2026-12-22-car-rental-requests.md`](../specs/2026-12-22-car-rental-requests.md)

**Decision:** [`docs/DECISIONS.md`](../../DECISIONS.md) (`D-095`, supersedes `D-094`)

## Global Constraints

- One `RentalRequest` row represents one service only: `property` or `car`.
- Two requests for the same person use one `RentalCustomer` and may share `customer_id`; never synchronize their owner, contact, status, stage, follow-up, activities, reminders, outcome, or closure.
- Never add a paired-request entity or one-action combined create flow.
- Preserve existing property request IDs, fields, behavior, and rental-department access.
- Require property area for property requests; allow car requests without a real-estate area.
- Require a driver choice for car requests. Desired dates, car type, and budgets are optional. If a budget amount is present, require its daily/monthly/total-period basis. Default car budget currency to EGP; accept EGP and USD. If both dates exist, return must be on or after pickup.
- Match `car_rented` to a successful outcome and `car_unfulfilled` to an unsuccessful outcome. Unsuccessful closure requires an active close classification. `car_unavailable` is car-only.
- Car-only requests cannot use property recommendations, inspections, viewings, deals, or real-estate aftercare.
- Reminder and closure views identify service and request. Request totals remain distinct from unique customer totals.
- Do not add fleet inventory, availability, reservations, contracts, payments, delivery, or return workflows.
- Do not rewrite a migration that ran in any persistent environment. If a combined row is found, stop before rollout until a row-specific conversion and history mapping is approved.

## Review Focus

1. Existing property rows keep their IDs and data and default to `service_type = property` at the database layer.
2. One customer can have distinct property and car request IDs with independent state and reminders.
3. Service type cannot change after creation; car validation, date ordering, budget basis/currency, and closure mappings match D-095.
4. Car-only requests cannot call property operations or create property aftercare; rental access remains unchanged.
5. Reminders, close views, audit, customer request modal, and exports identify the selected service request; resale exports contain no car fields.
6. If migration state contains combined rows, rollout remains blocked until fields, relationships, history, outcomes, and notifications have an explicit conversion mapping.

## Current Worktree

The current checkout contains candidate code, documentation, and test files for the superseded combined-service design. Inspect and revise those files in place. Do not create duplicate request infrastructure or assume that existing “car rental” tests prove the separate-request behavior.

## File Map

- `app/Enums/RentalRequestServiceType.php`: only `property` and `car`.
- `database/migrations/2026_12_22_000000_add_car_rental_service_to_rental_requests_table.php`, `app/Models/RentalRequest.php`: compatible storage, casts, and service helpers. Migration edits depend on the preflight below.
- `app/Services/RequestService.php`: creation, immutable service type, car validation/stages, and close rules.
- `app/Services/CustomerFollowUpService.php`, `app/Services/DealService.php`, `app/Services/RecommendationService.php`: retain property-specific guards; change only if boundary tests expose a failure.
- `app/Services/WorkflowNotificationService.php`: reminder identity remains request-specific; change only if the isolation test exposes a failure.
- `app/Filament/Support/RequestFormSchema.php`, `app/Filament/Support/SectionRequestResource.php`, `app/Filament/Support/AuditEventResource.php`, `app/Filament/Widgets/OperationalRequestsOverview.php`, `resources/views/filament/modals/customer-requests.blade.php`: service-specific form, list, audit, actions, separate request/customer totals, and linked request display.
- `app/Exports/RentalRequestExporter.php`: rental export with one row per request; no resale export changes.
- Tests: `tests/Unit/CarRentalMigrationLoadTest.php`; `tests/Feature/CarRentalRequestPersistenceTest.php`, `CarRentalRequestWorkflowTest.php`, `CarRentalServiceBoundaryTest.php`, `CarRentalRequestUiTest.php`, `CarRentalRequestExportTest.php`, and `WorkflowNotificationsTest.php`.
- Product docs: `docs/DECISIONS.md`, `docs/PRD.md`, `docs/DATA_MODEL.md`, `docs/WORKFLOWS.md`, `docs/ACCEPTANCE_TESTS.md`, and `GLOSSARY.md`.
- Design docs and task tracking: `docs/superpowers/specs/2026-12-22-car-rental-requests.md`, this plan, `docs/designs/car-rental-requests.md`, `docs/designs/README.md`, `tasks/plan.md`, and `tasks/todo.md`.

## Tasks

### Task 1: Record the replacement decision and align product documents

**Files:** `docs/DECISIONS.md`, `docs/PRD.md`, `docs/DATA_MODEL.md`, `docs/WORKFLOWS.md`, `docs/ACCEPTANCE_TESTS.md`, `GLOSSARY.md`, `docs/superpowers/specs/2026-12-22-car-rental-requests.md`, `docs/superpowers/plans/2026-12-23-car-rental-requests.md`, `docs/designs/README.md`, `tasks/plan.md`, `tasks/todo.md`.

- [x] Add D-095 as the decision superseding D-094; keep D-094 unchanged as historical.
- [x] Replace PRD-048 combined behavior and the latest data-model/workflow summaries with one service per request row.
- [x] Replace the four combined-service acceptance cases with separate IDs, independent lifecycles, exact validation/closure rules, and reminder isolation. Mark unverified cases Planned.
- [x] Rewrite the spec alternatives, risks, boundaries, and success criteria to match D-095.
- [x] Replace all combined-service tasks, test names, and interfaces in this plan. Update task tracking without marking unfinished work complete.
- [x] Run `rtk rg -n "property_and_car|combined request|الطلب المركب|طلب مركب" docs/superpowers/specs/2026-12-22-car-rental-requests.md docs/superpowers/plans/2026-12-23-car-rental-requests.md docs/PRD.md docs/DATA_MODEL.md docs/WORKFLOWS.md docs/ACCEPTANCE_TESTS.md GLOSSARY.md tasks`; expected: no active behavior requirement for a combined request. Historical D-094 text and EGM evidence artifacts may retain it.

### Task 2: Preflight migration state and enforce exclusive persisted services

**Files:** `app/Enums/RentalRequestServiceType.php`, `app/Models/RentalRequest.php`, migration file named above, `tests/Unit/CarRentalMigrationLoadTest.php`, `tests/Feature/CarRentalRequestPersistenceTest.php`.

- [x] Inspect `php artisan migrate:status` and read-only counts of all `service_type` values and car-specific fields in the local database. Record the same preflight requirement for staging/production; do not infer their state from local data.
- [x] If the candidate migration has not run in any persistent environment, keep it additive, preserve `property` as the default and nullable car-only area, and remove only combined-service branches. Retain `car_unavailable`.
- [x] If it has run anywhere, do not rewrite it. Add a forward migration only if a schema/data change is required. Existing car-only rows remain car rows. If a combined row exists, stop implementation of its conversion and obtain an explicit row-specific mapping before rollout.
- [x] Restrict `RentalRequestServiceType` to `Property` and `Car`. Keep existing model/table/customer relation and make service helpers reflect exactly one service.
- [x] Add a persistence test that inserts a legacy row without `service_type` below `RequestService`; assert the database default is `property` and existing property ID/data remain intact.
- [x] Add/retain persistence coverage for two request IDs sharing a customer, and a car row with no area retaining its car fields.
- [x] Run `php artisan test --filter=CarRentalMigrationLoadTest` and `php artisan test --filter=CarRentalRequestPersistenceTest`; expected: migration loads without warning and each persistence assertion passes.

### Task 3: Implement independent request creation, validation, stage, and closure

**Files:** `app/Services/RequestService.php`, `tests/Feature/CarRentalRequestWorkflowTest.php`.

- [x] Create separate property and car rows through the public request service. Allow the same customer ID on both.
- [x] Reject service-type changes on update. Remove add/remove-service and combined-close transitions.
- [x] Require `car_driver_option` for car requests. Keep pickup/return dates, type preference, and both budget amounts optional. Require budget basis when either amount is present, default currency to EGP, allow EGP/USD, and reject a return date earlier than pickup when both are present.
- [x] Initialize a new car row at `car_intake`; permit only the defined car stages and record car-stage audit/history without presenting the property stage for a car-only request.
- [x] Require `car_rented` for successful car closure and `car_unfulfilled` for unsuccessful car closure. Require an active close classification for unsuccessful closure and allow `car_unavailable` only for car requests.
- [x] Keep property stage, validation, and closure behavior unchanged for property rows. Closing a car request must not close another request for the customer or create property aftercare.
- [x] Add one test at a time for separate IDs, immutable service type, optional/required fields, budget basis/currency, date order, stage history, exact closure mapping, and invalid close reason/outcome combinations. Watch each new test fail before its implementation.
- [x] Run `php artisan test --filter=CarRentalRequestWorkflowTest`; expected: all focused workflow rules pass.

### Task 4: Preserve service boundaries and independent reminders

**Files:** `app/Services/CustomerFollowUpService.php`, `app/Services/DealService.php`, `app/Services/RecommendationService.php`, `app/Services/WorkflowNotificationService.php` only if needed, `tests/Feature/CarRentalServiceBoundaryTest.php`, `tests/Feature/WorkflowNotificationsTest.php`.

- [x] Verify direct service calls reject recommendations, inspections, viewings, and deals for a car request while preserving property behavior for a property request.
- [x] Verify closing a car request creates no real-estate customer aftercare and leaves its property sibling active.
- [x] Verify two requests for one customer can each have due reminders. Processing, changing, closing, or retiring the first request's reminder must not create, suppress, retire, or alter the second request's reminder.
- [x] Keep notification event keys and retirement operations scoped to request ID. Modify `WorkflowNotificationService` only if the tests show that scope is not already enforced.
- [x] Run `php artisan test --filter=CarRentalServiceBoundaryTest` and `php artisan test --filter=WorkflowNotificationsTest`; expected: all service boundary and sibling-reminder assertions pass.

### Task 5: Present, audit, and export each request as its own service

**Files:** `app/Filament/Support/RequestFormSchema.php`, `app/Filament/Support/SectionRequestResource.php`, `app/Filament/Support/AuditEventResource.php`, `app/Filament/Widgets/OperationalRequestsOverview.php`, `resources/views/filament/modals/customer-requests.blade.php`, `app/Exports/RentalRequestExporter.php`, `tests/Feature/CarRentalRequestUiTest.php`, `tests/Feature/CarRentalRequestExportTest.php`.

- [x] Offer only property or car on creation; show only applicable fields and stage; keep the service type read-only on edit.
- [x] Label/filter each row by service and apply actions to the selected request only. Show two linked requests as distinct records in customer context.
- [x] Show service and request identity in reminder and closure views. Preserve rental-department access in forms, actions, audit, and export.
- [x] Report total rental request rows separately from distinct customers linked to rental requests.
- [x] Keep one rental export with one row per request and car columns blank for property rows. Do not modify `app/Exports/ResaleRequestExporter.php`; assert it contains no car fields.
- [x] Run `php artisan test --filter=CarRentalRequestUiTest`, `php artisan test --filter=CarRentalRequestExportTest`, and existing `php artisan test --filter=FilamentUiAccessTest`; expected: service-specific UI/export is correct and resale access/data stay isolated.

### Task 6: Align final documentation and run regression verification

**Files:** Product/design docs listed in Task 1, `tasks/plan.md`, `tasks/todo.md`, all changed PHP/test files.

- [x] Ensure D-095 is the active decision everywhere and D-094 remains historical only.
- [x] Verify every planned file is listed with an action and rationale; include the notification test and exact resale exporter boundary.
- [x] Run focused suites from Tasks 2–5, then `php artisan test`, PHP syntax checks for changed PHP files, and `git diff --check`; expected: all tests pass and no whitespace errors.
- [x] Review changed files for remaining active combined-service behavior. Only D-094 history and EGM review evidence may describe the old behavior.
- [x] Mark acceptance tests implemented only after the tests covering each criterion pass.

## Handoff

The feature is complete only when the property and car request records are independent, the migration preflight has no unresolved conversion case, reminders are request-scoped, and all focused and full-suite checks pass.
