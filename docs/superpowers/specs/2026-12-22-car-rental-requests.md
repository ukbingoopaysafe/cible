# Spec: Separate property and car rental requests

## Objective

Let rental staff record and follow property-rental and car-rental needs as separate requests. Each `RentalRequest` row represents one service. A customer who needs both services has two rows linked to the same `RentalCustomer`; each request has an independent lifecycle. This replaces the combined-request behavior recorded in D-094. The user approved this design under D-095.

## Tech stack

- PHP 8.2+
- Laravel 12, MySQL, Filament 5
- Arabic (`ar`) as the default locale with an RTL admin layout

## Behavior

- Existing property requests remain property requests with their IDs and property data intact.
- New requests use exactly one service type: `property` or `car`. Do not allow changing service type after creation or adding the second service to the same row.
- Separate requests may share one `customer_id`. Owner, contact party, next follow-up, activities, status, stage, outcome, and close reason belong to one request row and do not synchronize with another row.
- Property requests retain their current area and property fields. Car requests may omit a real-estate area.
- A car request requires a driver choice (`with_driver` or `without_driver`). Desired pickup and return dates, preferred car type, and the customer and market budget amounts are optional. If both dates are present, return date must not precede pickup date. Dates are preferences only; staff must confirm availability separately, and saving does not reserve a car.
- When either car budget amount is entered, staff must select its basis: daily, monthly, or total rental period. Car budget currency defaults to EGP and accepts EGP or USD. Car budgets remain separate from property budgets.
- Car follow-up uses `car_stage`: `car_intake`, `car_follow_up`, `car_rented`, or `car_unfulfilled`. The request's existing active/paused/closed status applies independently to each row.
- `car_rented` closes with a successful outcome. `car_unfulfilled` closes with an unsuccessful outcome and requires an active close classification. `car_unavailable` is available only for car requests.
- A car-only request cannot use property recommendations, inspections, viewings, deals, or real-estate aftercare. Closing it does not close another request for the customer.
- Staff can start the second request from the customer context with the customer preselected. There is no combined create transaction or paired-request record.
- Reminders and closure views identify the service and request. Acting on one request does not create, suppress, retire, or change reminders for another request. Reports distinguish request totals from unique customer totals.
- Rental department authorization remains in force for both service types.
- No fleet inventory, availability calendar, reservation, contract, payment, delivery, or return workflow.

## Proposed Architecture

- Keep the existing `rental_requests` table, `RentalRequest` model, request service, and shared Filament resource.
- Restrict `RentalRequest.service_type` to `property` and `car`; keep `property` as the database default for existing rows. Reuse `customer_id` for two requests belonging to the same customer.
- Keep property fields and property `stage` on property rows. Keep car fields and `car_stage` on car rows, and display only the applicable stage.
- Keep status changes, owner, contact, follow-up, activities, outcomes, closure, and reminder keys scoped to the selected request ID.
- Reuse the existing customer-context action to open a second request with `customer_id` prefilled.
- Reuse the shared request exporter and include the service type and car columns. Keep car fields out of resale exports.
- Keep existing property-service guards in `CustomerFollowUpService`, `DealService`, and `RecommendationService`; add tests for the car-only boundary.

## Alternatives Considered

- **One request row for property, car, or both:** Rejected because the shared status, owner, follow-up, activities, outcome, and closure couple work that must finish independently.
- **A separate car table, model, and resource:** Rejected for this implementation because it would add a parallel request surface for the same department, customer relationship, lifecycle, history, reminders, and exports.
- **A parent or paired-request record:** Rejected because both requests can be found through the shared customer profile and no cross-request operation currently needs a group lifecycle.
- **Car details in notes:** Rejected because notes do not support structured service filtering, car stages, or independent closure.

## Risks & Mitigations

- **Candidate combined rows may exist in a persistent environment.** Check migration history, all `service_type` values, and car fields in every environment. Do not deploy a split until any combined row has an approved, row-specific mapping for car fields and shared history. Keep property IDs and child links.
- **Two requests can create two due reminders for one customer.** Show service and request identity, key reminder changes to the request, and test that acting on one does not change its sibling.
- **Request counts can be mistaken for customer counts.** Label and report both measures separately.
- **Car actions could reach property workflows.** Preserve backend and UI service guards and test rental authorization.
- **A requested date could be mistaken for a reservation.** Display dates as preferences; do not check fleet availability or reserve a car.

## Success criteria

- Staff can create a property request and a car request for the same customer as separate IDs.
- Property and car requests have independent owner, contact, status, stage, follow-up, activity, outcome, and closure.
- Car fields validate as specified and final car stages map to the correct close outcomes.
- Reminder and closure views identify the selected service request, and sibling reminders remain independent.
- Car-only requests cannot invoke property operations or aftercare.
- Existing property records and rental department access remain intact; car fields do not appear in resale exports.
