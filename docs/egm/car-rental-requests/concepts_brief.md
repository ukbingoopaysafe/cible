# Separate Property and Car Rental Requests

* **Author:** ukbingoopaysafe
* **Date:** 2026-12-24
* **Mode:** BRAINSTORM

## Overview

The current concept is to record property rental and car rental as separate request records. A customer who needs both services may have one property request and one car request, each linked to the same existing rental customer profile. There is no combined property-and-car request. Each request has its own service details, stage, status, owner, next follow-up, activities, outcome, and close reason.

The user accepted the extra request record for a customer who wants both services. Car tracking remains registration and follow-up only: driver choice, optional desired pickup and return dates, preferred car type, customer and market budgets with a daily, monthly, or total basis. Fleet inventory, reservations, contracts, payments, and availability calendars remain out of scope.

This brief records the latest concept. The current D-094 decision, feature spec, plan, and code still describe one `RentalRequest` that can include both services. This artifact does not update those files.

## Analysis

### What the split fixes

The one-record design saves entry work, but it gives property and car work one shared request status, owner, next follow-up, activity stream, outcome, and close reason. Car work has a separate `car_stage`, yet changing the car stage still requires the whole request to be active. Closing a combined request still closes both services. These rules appear in D-094 (`docs/DECISIONS.md`, D-094 at line 117), the spec (`docs/superpowers/specs/2026-12-22-car-rental-requests.md`, **Behavior** and **Proposed Architecture**), and the implementation (`app/Models/RentalRequest.php`, casts and request relations; `app/Services/RequestService.php`, `changeCarStage()` and `close()`). The workflow keeps the follow-up shared even though the stages differ (`docs/WORKFLOWS.md`, **تأجير السيارة ضمن طلب الإيجار (D-094)**, lines 158–167).

Separate records remove that coupling: the property request can remain active while the car request is closed, or vice versa. Each closure has one service result. This directly addresses the reported conflict between stages and closure reasons. It does not require two database tables.

### Shared customer profile, independent request work

When staff knows the same customer for both services, both requests should point to that one `RentalCustomer` through the existing `customer_id` relationship. The name and phone numbers stay on that profile (`docs/DATA_MODEL.md`, **4.1 RentalCustomer and ResaleCustomer**, lines 147–157; `app/Models/RentalRequest.php`, `customer()`). Do not create a second customer profile just because another service request is needed.

Keep the following fields and history on each request: service type, contact party and broker, assigned employee, status, next follow-up date, activities, stage, preferences and budgets, outcome, close reason, and reassignment history. A shared customer profile does not mean a shared owner, follow-up schedule, contact choice, timeline, or closure. Each request should continue to pass through the existing rental-department access checks (`app/Filament/Support/SectionRequestResource.php`, `getEloquentQuery()`, lines 85–100).

### Staff workflow and visibility

Creating a second record adds work when one customer wants both services. The user accepts that cost because the two service outcomes must be independent. To keep entry clear, reviewers recommend letting staff start a second request from the customer profile or first request with the customer preselected. A single “create requests for both” intake could capture the customer once and save two request rows in one transaction; this is a convenience recommendation, not an accepted requirement. Do not synchronize the two records after creation.

Show the service on every request list row, detail view, follow-up action, and close form. Make it clear that changing or closing the selected request does not change the other request. The existing form and resource already condition fields and show service, stage, and service filters (`app/Filament/Support/RequestFormSchema.php`, service selection and car fields at lines 90–112 and 319–357; `app/Filament/Support/SectionRequestResource.php`, columns and filters at lines 361–490). Those can stay in the shared resource while each row has only one service.

Follow-up reminders should remain request-specific. A customer with two active requests may therefore have two reminders. Keep the service and request identity visible so staff can tell which work is due. Any reporting should distinguish request counts from unique customer counts and allow filtering by service. Audit entries should remain tied to request IDs; closure context should make the service and close reason clear. The current audit event for a status change records the new status and outcome (`app/Services/RequestService.php`, `recordStatusChange()` around lines 1155–1158), while car stage changes have their own history event.

Car closure must never start real-estate aftercare. The current guard in `app/Services/CustomerFollowUpService.php`, `createForClosedRequest()` lines 52–62, already excludes a request without property service. Preserve that rule for the new car-only records. Property requests retain existing aftercare behavior (`docs/WORKFLOWS.md`, opening D-090–D-094 rules and rental workflow).

### Recommended code and data shape

**Recommendation:** Keep the existing `rental_requests` table, `RentalRequest` model, and shared Filament resource. Store one service per row, with `service_type` limited to `property` or `car`. Reuse `customer_id` to link both rows to the same customer profile. Make service type fixed after creation; a second service means a second row. Keep the current car fields and `car_stage` for car rows and show the property stage only on property rows. This avoids adding a separate `CarRentalRequest` table/model/resource or a paired-request group without a current workflow that needs one.

Reviewers disagreed about whether a dedicated car model/table would create a stronger maintenance boundary. That would separate code paths, but it would also duplicate or coordinate forms, access policies, services, history, exports, and reports. Since both request types share the same rental department, customer relation, and basic request lifecycle, exclusive service types in the existing resource are the smaller safe change. Enforce service-specific fields and transitions in the existing request service, and remove the combined-service add/remove and combined-close rules. Revisit a separate model only if the service workflows diverge enough to justify duplicated infrastructure.

Keep the service label in audit and notification context. Make notifications and reminder retirement keys specific to the request ID so action on one request cannot suppress its sibling request. Distributed tracing or new infrastructure is not justified for this ordinary Laravel request flow.

### Migration and backward compatibility

The current migration adds a `property` default, car fields, and nullable `area_id` (`database/migrations/2026_12_22_000000_add_car_rental_service_to_rental_requests_table.php`, `up()` lines 12–24). The data model says these current feature migrations have not been applied to production; tests use SQLite in memory (`docs/DATA_MODEL.md`, status at lines 1–6). The owner confirms that no car-rental service or car request records existed before this feature, so no historical combined requests are expected. Before release, still confirm the migration state and whether any candidate car data was created in development or staging.

* Existing property rows should keep their IDs, property data, and behavior.
* Existing car-only rows should keep their IDs and car details. Their active status, owner, and next follow-up should continue to describe the car request.
* No historical `property_and_car` rows are expected because the car service was not previously available. If candidate car or combined rows were created in a development or staging environment during this implementation, do not remove the combined enum value before converting or explicitly retaining those rows as read-only history. Retain the old ID for the property request and create a car request with the same customer link; move car fields and car-stage history to the new record. Decide explicitly how to handle shared owner, contact, follow-up, activities, reassignment history, notifications, and close reason; do not silently duplicate or misattribute them. Verify counts and relationships before switching reads and writes.
* If no combined rows exist in any deployed environment, revise the pending feature migration and tests before release instead of adding machinery for hypothetical production data. Do not use the existing migration's `down()` as a rollback plan: it refuses rollback while car data or car close reasons are in use.

The current workflow test explicitly expects an active property request to become `property_and_car` while keeping the same ID (`tests/Feature/CarRentalRequestWorkflowTest.php`, `test_active_property_request_can_add_car_without_creating_another_request()`, lines 91–117). Replace that expectation with tests for two IDs linked to one customer and independent status, stage, follow-up, and closure. Also cover car-only closure without property aftercare and service-level access. The implementation plan's combined-row and add-service steps must be revisited (`docs/superpowers/plans/2026-12-23-car-rental-requests.md`, **Review Focus** and **Task 3**).

### Reviewer completion and severity summary

| Reviewer lens | Status |
| --- | --- |
| Design critic | Completed |
| Codebase details | Completed |
| Comprehension | Completed |
| Implementation readiness | Completed |
| Zoom-out | Completed |
| Structural | Completed |
| Inventive catalyst | Completed |

They submitted 1 conditional Blocker, 17 Major, and 4 Nit observations before deduplication. The owner's confirmation that no car requests existed before this feature resolves the historical-data blocker for the pre-feature dataset. A rollout check remains for migration state and candidate data in development or staging. The consolidated themes are six major themes and two nits; the migration condition is retained as a rollout check:

1. **Resolved condition / rollout check — persisted candidate rows and mixed-version writes:** no historical car or combined requests existed before this feature, according to the owner. Confirm migration state and ensure no candidate rows or older-code writes need reconciliation in development or staging before release.
2. **Major — lifecycle separation:** separate IDs are necessary for independent stage, status, outcome, and closure.
3. **Major — second-request intake and discovery:** keep the same customer profile selected and make both service requests easy to find.
4. **Major — aftercare and access boundaries:** car closure must not create property aftercare; both request types remain within rental-department permissions.
5. **Major — migration history and links:** protect child records, stage history, activity and audit meaning, reminders, and existing request URLs when converting combined rows.
6. **Major — audit and operational clarity:** distinguish service-specific request counts, reminders, and close events.
7. **Major — implementation and documentation alignment:** D-094, the spec, plan, workflow/data model, and tests still encode the one-row design and must be reconciled before implementation.
8. **Nit — storage cost:** adding one row for dual-service customers is linear growth in existing tables; reviewers found no need for new infrastructure.
9. **Nit — budget basis label:** state clearly that the selected daily/monthly/total basis applies to both car budget amounts.

## Goals vs. Non-Goals

* **In-Scope Goals:** Separate property and car rental requests; reuse one rental customer profile when the same customer wants both; give each request independent service fields, stage, status, owner, follow-up, activity, outcome, and closure; preserve existing rental access rules; keep car tracking limited to registration and follow-up.
* **Out-of-Scope Non-Goals:** A combined service request; duplicate customer profiles for the two services; a fleet, availability calendar, reservation, contract, payment, delivery, or return workflow; a new customer entity; a paired-request group unless a concrete cross-request workflow later requires it.

## Alternatives Weighed

* **One `RentalRequest` row for property, car, or both — superseded by the user's latest input.** It reduces duplicate entry, but its shared owner, status, follow-up, activities, and outcome create the lifecycle conflict this concept addresses. The current spec selected this option and called separate rows an entry cost (`docs/superpowers/specs/2026-12-22-car-rental-requests.md`, **Alternatives Considered**); this brief records the newer direction.
* **Separate property and car database tables/models/resources — not recommended for the first implementation.** A reviewer favored this boundary, but the existing request infrastructure and access scope are shared. Two tables would require parallel validation, access policies, histories, UI, and exports without a demonstrated need.
* **One parent or group record with two child service requests — not recommended now.** Both requests can be found through their shared customer profile. A new group would add another relationship and lifecycle without an accepted cross-service operation.
* **Keep car needs in notes — rejected.** Notes do not provide a defined car stage, service filtering, or independent closure.

## Key Decisions & Staging for Next Steps

### Accepted user input

* Property and car each get a separate request record; there is no combined request.
* Both requests may reference the same existing rental customer profile.
* Staff accepts two request records when a customer asks for both services.
* Each service's request data, stage, and closure operate independently.
* Car work remains registration and follow-up only, with the listed preferences and budget fields and no fleet or transaction workflow.
* The owner confirms the car service did not previously exist in the system and no historical car request records need conversion.

### Reviewer recommendations

* Use one existing `RentalRequest` row per service, with mutually exclusive `property` or `car` type values. Keep the current model/table/resource and customer relation.
* Keep customer identity and phone details shared on `RentalCustomer`; keep operational ownership and lifecycle data on each request.
* Offer a clear way to start the second request from the customer profile. If a one-intake “create both” action is added, save both rows atomically and keep their subsequent updates independent.
* Check all deployed database states before deciding whether to revise a pending migration or split existing combined rows. Preserve the old property request ID and child links when splitting, and document how ambiguous shared history is treated.
* Align the decision, spec, plan, workflow, data model, implementation, exports, audit labels, and tests only after the concept is accepted for the next phase.

### Open assumptions for the next design phase

* Whether staff needs a one-screen “create both” action or two sequential forms opened from the same customer profile.
* Whether any staging, development, or production database already contains property-and-car records, and which shared historical activities should remain with the property record.
* Whether initial owner, contact party, and follow-up values should be copied into both records when a combined legacy row is split. They must not remain synchronized afterward.
* Whether service-specific stage storage should keep the existing `stage` and `car_stage` fields, with only one used per row, or be simplified after reviewing all stage consumers.

### Suggested staging

1. Confirm the row type and lifetime boundaries, aftercare behavior, and customer-profile entry point.
2. Inspect applied migrations and count stored property, car-only, and combined rows in each environment; choose the no-data or conversion path.
3. Update the accepted decision and product documents, then implement exclusive service types and separate request creation in the existing resource.
4. Verify independent lifecycles, shared-customer linking, car closure, aftercare, authorization, audit/notifications, exports, and migration behavior before rollout.
