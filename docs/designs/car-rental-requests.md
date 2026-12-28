# Separate Property and Car Rental Requests

* **Author:** ukbingoopaysafe
* **Status:** Implemented locally; deployment preflight required
* **Date:** 2026-12-27

## Overview

Rental staff need structured requests for property rental and car rental. Each request will cover one service only. A customer who needs both services may have two separate requests linked to the same rental customer profile. The requests will have independent owners, follow-up dates, activities, stages, statuses, outcomes, and close reasons.

Car requests will capture and track the customer's need. They will not manage a vehicle fleet or reserve a car.

## The Problem

The previous design allowed one rental request to contain property rental, car rental, or both. When one customer needed both services, a single request tied their work to one status, owner, follow-up date, activity history, and closure, even though property and car work can reach different results. For example, a car can be rented while the property search continues. A shared closure can then record a reason that does not match the car result.

Rental staff also need dedicated fields and stages for car requests instead of recording car rental in free-form notes. The new design must let staff track each service independently while reusing the same customer profile when both services are requested.

## Goals

* Give each request exactly one service: property rental or car rental. Do not allow a combined property-and-car request.
* Let separate service requests reference the same existing rental customer profile without creating a duplicate customer.
* Keep each request's owner, contact choice, next follow-up, activities, status, stage, outcome, and close reason independent.
* Let rental staff record a required driver choice, optional desired pickup and return dates, a preferred car type, and separate customer and market budgets for car requests.
* Require the car budget period to be identified as daily, monthly, or total rental period whenever either car budget is entered.
* Preserve existing property request records and property workflow behavior.
* Keep rental department authorization in effect for both request types.
* Prevent closing a car request from creating real-estate customer aftercare.

## Non-Goals

* A request that combines property rental and car rental.
* A second customer profile for the same person when they request another rental service.
* Fleet inventory, vehicle availability calendars, reservations, contracts, payments, delivery, or return workflows.
* Automatic synchronization or shared lifecycle state between separate requests for the same customer.
* A paired-request or group record unless a later workflow requires cross-request operations.

## Technical Plan (Architecture)

Use the existing `rental_requests` table, `RentalRequest` model, and Filament request resource. Each row represents exactly one rental service. Keep `service_type` with only `property` and `car` values, and reject attempts to change the service after a request is created. A customer who needs both services gets two rows with the same `customer_id`; the rows are not synchronized after creation.

```text
RentalCustomer #42
    |-- RentalRequest #101 (service_type: property)
    `-- RentalRequest #102 (service_type: car)

Employee -> SectionRequestResource -> RequestService -> rental_requests
                                      |                  |-- request history and audit
                                      |                  |-- request-specific reminders
                                      |                  `-- rental export
                                      `-- service-specific validation and closure
```

Keep customer identity and phone details on `RentalCustomer`. Keep contact party, broker, owner, follow-up date, activities, status, outcome, and close reason on each request row. The property request uses the existing property fields and stage. The car request uses the existing car fields and `car_stage`; display only the stage that applies to that row, and omit a property-stage value from car-only audit events. Keep the shared request status and closure behavior scoped to one row, so closing the car request does not close the property request or create real-estate aftercare.

The shared create form will require one service type and show only the fields for that service. The resource will label and filter each request by service, and actions will operate on the selected row. Staff can open another request from the customer context with the customer preselected. Reminders and closure views will identify both the request and its service. Reporting will distinguish service-request totals from unique rental-customer totals. The design does not add a paired-request record or a single transaction that creates both requests.

`RequestService` will validate service-specific fields and lifecycle rules. Its create and update paths will accept only `property` or `car`; update will not turn one service into the other. Car-stage changes and car closure will require a car request. Property recommendations, viewings, inspections, deals, and real-estate aftercare will remain unavailable for car requests. Both request types continue to use rental-department authorization.

The `RentalRequestServiceType` enum, `RentalRequest` model, `RequestService`, `RequestFormSchema`, and `SectionRequestResource` will be updated. `RentalRequestExporter` will keep one rental export and include the service type; car columns will be blank for property requests. The existing feature migration and its tests will be revised before release to remove combined-service handling and keep existing property and car-only rows intact. Add a new project decision that explicitly supersedes D-094, preserve D-094 as historical, and align the data model, workflow, PRD, acceptance tests, specification, and implementation plan with the replacement decision.

## Risks & Limits

* **Migration history:** A persistent environment may contain rows created during development that need conversion. Inspect migration state, every service type, and car-specific fields first. Do not deploy a conversion until any combined rows have an approved, row-specific mapping for car fields and shared history.
* **Operational clarity:** A customer may have two active requests and two due reminders. Show the service and request identity in reminder and closure views. Report request totals separately from unique customer totals.
* **Access boundaries:** Both request types remain under rental-department authorization. Test that the service split does not broaden access to either type.
* **Scope limit:** This design records car needs and staff follow-up. It does not confirm vehicle availability or reserve a car.

## Alternatives Considered

### Alternative A: Keep one request row for both services

* **Pros**: A customer who wants property and car services would have one request ID, one initial registration, and one shared customer link.
* **Cons**: Both services would still share an owner, status, follow-up, activity history, outcome, and close reason. One service could finish while the other remains active.
* **Reason for Rejection**: One row cannot represent independent service lifecycles and closure results without adding service-specific state around the shared request.

### Alternative B: Add a separate car request table, model, and resource

* **Pros**: Car fields and lifecycle rules would be isolated from property fields and rules.
* **Cons**: A separate model would require explicit coordination for shared rental authorization, customer linking, history, reminders, list views, and exports. It could also duplicate some validation and reporting behavior.
* **Reason for Rejection**: One `RentalRequest` table and model can provide independent lifecycles through one service per row without duplicating request infrastructure.

### Alternative C: Add a parent or paired-request record

* **Pros**: A parent could group the property and car requests and support a combined customer intake.
* **Cons**: It introduces another relationship and lifecycle, and requires decisions about which state and history belong to the parent versus each child request.
* **Reason for Rejection**: The requests can already be found through their shared customer profile, and no cross-request operation requires a group record.

### Alternative D: Keep car requests in free-form notes

* **Pros**: It would avoid adding structured request fields.
* **Cons**: Staff could not reliably filter car requests or follow a defined car stage and closure result.
* **Reason for Rejection**: Car rental needs structured fields and independent follow-up.

## Detailed Implementation Plan

Implement one service per `RentalRequest` row. Keep `property` as the default for legacy rows and `car` for car rows. Both types continue to link to `RentalCustomer`; each row owns its own contact choice, owner, follow-up, activities, stage, status, and closure. The current car fields remain in the shared table, but are used only by car rows. Do not add a `CarRentalRequest` model, table, resource, or paired-request entity.

Treat a migration as pending only when it has not run in any persistent environment. Revise it in place only while pending. If it has run anywhere, do not rewrite it; add a forward migration only for schema or data changes still required by the new design. Before rollout, inspect migration history and query `service_type` values (`property`, `car`, `property_and_car`, null, and any unknown values) together with the car-specific columns in every development, staging, and production database. Keep existing property and car-only rows, IDs, and service data. If there are no `property_and_car` rows, do not split request data. If any exist, stop rollout. Before writing a conversion, create and approve an environment-specific mapping that keeps the old request ID and child links on the property row, creates a new car row for the same customer, transfers car fields and car-stage history, and assigns shared owner, contact, status, follow-up, activities, reassignment history, audit events, notifications, outcome, and close reason without duplication or misattribution. Do not automatically split paused or closed combined rows until their independent car outcome and close classification are decided. Verify counts, links, fields, and history after conversion. The user confirmed in `docs/egm/car-rental-requests/concepts_brief.md` that car rental was not offered before this feature, so no pre-feature car request records are expected; this does not replace checking for candidate rows created during development or staging.

### Target Files to Create or Modify

| File | Action and scope | Proposed changes and rationale |
| --- | --- | --- |
| `database/migrations/2026_12_22_000000_add_car_rental_service_to_rental_requests_table.php` | Modify only if pending everywhere | Keep the additive car columns and nullable area needed by car requests. Preserve the `property` default. Remove only combined-service migration branches; retain the `car_unavailable` reason for car-only requests. If this migration has run in any persistent environment, leave it unchanged and use a forward migration only when a schema or data change is required. Follow the migration preflight above. |
| `app/Enums/RentalRequestServiceType.php` | Modify | Keep only `Property` and `Car`. Remove `PropertyAndCar` and its Arabic label so application validation cannot create combined rows. |
| `app/Models/RentalRequest.php` | Modify | Retain one model and its customer relation. Keep service helpers for property eligibility and car eligibility. Treat one service as active per row; preserve property stage on property rows and `car_stage` on car rows. |
| `app/Services/RequestService.php` | Modify | Create one property or car request per call. Permit two rows with the same customer ID. Reject service-type changes after creation. Remove add/remove-service transitions and combined-close rules. For car requests require a driver choice; keep pickup/return dates, preferred type, and budget amounts optional; require a daily, monthly, or total-period basis when either budget amount is entered; require return date to be on or after pickup when both are set; default car budget currency to EGP and accept EGP or USD. Match final stage `car_rented` to successful outcome and `car_unfulfilled` to unsuccessful outcome. Permit `car_unavailable` only for car requests, and require an active close classification for unsuccessful closure. Keep car closure out of real-estate aftercare. |
| `app/Filament/Support/RequestFormSchema.php` | Modify | Offer only property and car on creation. Show property or car fields for the selected service, and make service type read-only on edit. Display only the stage that belongs to the row. |
| `app/Filament/Support/SectionRequestResource.php` | Modify | Keep one request resource. Label and filter rows by service, show car-stage actions only for car rows, and keep recommendations, inspections, viewings, deals, and property-stage actions limited to property rows. Remove any combined-service filter or branch. |
| `app/Filament/Widgets/OperationalRequestsOverview.php` | Modify | Show rental request-row total and distinct rental customers as separate dashboard metrics so the same customer requesting both services is counted once as a customer and twice as requests. |
| `app/Filament/Support/AuditEventResource.php` | Modify | Keep service labels for property and car. Remove the combined label and avoid showing a property stage for car rows. Preserve the car-stage audit event label. |
| `resources/views/filament/modals/customer-requests.blade.php` | Modify | Show each linked request as its own service-specific record, including the right stage and status, so requests for the same customer are not presented as one combined workflow. |
| `app/Exports/RentalRequestExporter.php` | Modify | Keep one rental export with one row per request. Include service type and car columns; car values are empty for property rows. Preserve department scoping. |
| `tests/Unit/CarRentalMigrationLoadTest.php` | Modify | Keep migration-loading coverage and verify the revised pending migration loads without PHP warnings. |
| `tests/Feature/CarRentalRequestPersistenceTest.php` | Modify | Insert a legacy request directly through the persistence layer without `service_type`; assert the database stores `property` and the existing property ID/data remain intact. Verify one customer can have separate property and car request IDs and car-only rows can omit a real-estate area. |
| `tests/Feature/CarRentalRequestWorkflowTest.php` | Modify | Replace combined-request and add-service cases with independent request creation, immutable service type, independent stage/status/follow-up/closure, exact final car-stage/outcome mappings, date ordering, budget-basis requirements, currency default, car-only `car_unavailable`, and unsuccessful-close classification. |
| `tests/Feature/WorkflowNotificationsTest.php` | Modify | Verify two requests for the same customer can each have a due reminder and processing, changing, or closing one request does not create, suppress, or retire the sibling request's reminder. |
| `tests/Feature/CarRentalServiceBoundaryTest.php` | Modify | Verify property operations remain available on the property request and are rejected on the car request. Verify closing the car request does not create property aftercare or close its sibling request. |
| `tests/Feature/CarRentalRequestUiTest.php` | Modify | Verify only property and car are offered, service-specific fields and actions render on the correct request, and the two requests can share one customer without sharing state. |
| `tests/Feature/CarRentalRequestExportTest.php` | Modify | Verify the rental export contains service-specific values for each row and `app/Exports/ResaleRequestExporter.php` never includes car fields. |
| `docs/DECISIONS.md` | Modify | Add a new decision that explicitly supersedes D-094, records the one-service-per-row rationale and affected behavior, and preserves D-094 as historical. |
| `docs/PRD.md` | Modify | Replace the combined-service requirement with separate property and car requests, same-customer reuse, and independent lifecycle and closure requirements. Link the replacement decision. |
| `docs/DATA_MODEL.md` | Modify | Define the allowed service types as `property` and `car`, keep `property` as the legacy default, and describe service-specific fields and stage semantics on separate rows. Remove combined-row behavior. |
| `docs/WORKFLOWS.md` | Modify | Replace the combined-request workflow with separate request creation, independent follow-up and closure, car-only aftercare exclusion, and service-specific property-action boundaries. |
| `docs/ACCEPTANCE_TESTS.md` | Modify | Replace combined-request scenarios with two request IDs linked to one customer, independent state transitions, and service-specific closure and access checks. |
| `GLOSSARY.md` | Modify | Define rental service type as property or car for one request row; remove wording that implies a combined request. |
| `docs/superpowers/specs/2026-12-22-car-rental-requests.md` | Modify | Align behavior, architecture, alternatives, and success criteria with one service per row and the selected shared-table design. |
| `docs/superpowers/plans/2026-12-23-car-rental-requests.md` | Modify before implementation | Rewrite Goal, Architecture, Global Constraints, interfaces, Tasks 1–6, test names, UI/export assertions, Review Focus, and file lists for one service per row. Remove `property_and_car`, add/remove-service, and combined-closure requirements. Add separate-request, immutable-service, independent-lifecycle, reminder-isolation, and exact service-specific closure tests. Do not follow the current combined-service instructions. |
| `tasks/plan.md` | Modify | Replace the shared-lifecycle implementation plan with the selected exclusive-service row design and its rollout preflight. |
| `tasks/todo.md` | Modify | Replace completed combined-service tasks with the remaining separate-request implementation and verification tasks; do not mark them complete before execution. |
| `docs/designs/car-rental-requests.md` | Retain as canonical | Keep this file as the canonical design. Do not mark it superseded or add a self-link; update its status only when the owner approves the design. |
| `docs/designs/README.md` | Modify | Keep the index entry pointed at `./car-rental-requests.md` and update its status when the owner approves the design. |

No new runtime model, table, or Filament resource is required for this option. `CustomerFollowUpService`, `DealService`, and `RecommendationService` already guard property-specific operations through the request service helpers; keep those guards and cover them in the boundary tests rather than duplicating service logic.

### Verification Plan

* **Migration preflight**: Check migration history and `service_type`/car-field values in each persistent environment. Confirm the applicable zero-row or data-specific conversion path before rollout. Stop if combined rows exist without an approved mapping. Preserve the car-only `car_unavailable` reason.
* **Focused tests**: Run the migration, persistence, workflow, service-boundary, UI, and export feature tests listed above.
* **Full suite**: Run `php artisan test` after the implementation pass.
* **Static checks**: Run `git diff --check` and PHP syntax checks for changed PHP files.
* **Workflow checks**: Verify one customer can have two distinct request IDs; both can have due reminders; changing, pausing, closing, or following up one does not create, suppress, retire, or change the other's reminder or lifecycle; reminder and closure views identify service and request; reports distinguish request totals from unique customers; car-only requests never invoke property-specific operations or aftercare; rental authorization and `app/Exports/ResaleRequestExporter.php` isolation remain intact.
