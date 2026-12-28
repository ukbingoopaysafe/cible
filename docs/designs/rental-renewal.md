# Rental Deal Renewal Design (`تجديد الإيجار`)

## 1. Context & Problem
Employees in the Rental department frequently handle customers who want to extend an existing rental (e.g., rented a unit for 1 month and renews for 1 more month, or rented for 4 days and renews for 2 or 4 more days). Previously, the only way to record this was creating a duplicate `RentalRequest` from scratch, cluttering requests, customer histories, and reporting.

In addition, decision `D-036` enforces a `UNIQUE` constraint on `rental_deals.request_id` (at most one deal per request). Overwriting the original deal would destroy historical pricing, term length, and deal dates.

## 2. Goals
- Allow authorized rental staff and company managers to record **one or more renewals** linked directly to an existing property `RentalDeal` without creating a duplicate `RentalRequest`.
- Preserve the original deal and every renewal in chronological order with exact date, term, count, payment schedule, agreed value, currency, optional notes, and creator.
- Automatically pre-fill defaults in the UI from the existing deal (or latest renewal) so employees only adjust what changed (e.g. renewal date, count, value).
- Enforce the existing `payment_schedule` rule (`daily` when `rental_term === 'daily'`, else `monthly`).
- Record an immutable `AuditEvent` (`deal.renewed`) for every renewal.
- Display the full renewal history inside the existing **عرض الصفقة (View Deal)** modal on closed successful property rental requests.

## 3. Non-Goals
- No renewals for `resale_deals` (resale is a one-time sale).
- No renewals for car-only rental requests (`D-095` keeps car rental separate from property rental deals).
- No automatic contract generation, payment/installment tracking, invoicing, or automated renewal reminders in this phase.
- No modification to the `UNIQUE(request_id)` constraint on `rental_deals` (`D-036`).
- No automatic reopening of the closed `RentalRequest`.
- Renewals are **append-only (immutable)** in this phase; no edit or delete UI is included.
- Renewals do **not** create or modify `RentalCustomerFollowUp` records (`D-090`).
- Renewal commissions (`RentalDealCommission`) and `RentalRequestExporter` / table columns (`deal.agreed_total_value`) remain unchanged in this phase.

## 4. Architecture & Data Model

### New table: `rental_deal_renewals`
Forward migration: `database/migrations/2026_12_29_000000_create_rental_deal_renewals_table.php`
Columns:
- `id` (PK)
- `deal_id` (FK → `rental_deals.id`, cascadeOnDelete)
- `renewal_date` (`date`, required)
- `rental_term` (`string(20)`, required: `daily`, `monthly`, `half_yearly`, `yearly`)
- `rental_term_count` (`unsignedSmallInteger`, required: 1–120)
- `payment_schedule` (`string(20)`, required: `daily`, `monthly`)
- `agreed_total_value` (`decimal(15,2)`, required, > 0)
- `currency` (`string(3)`, required: `EGP` or `USD`)
- `notes` (`text`, nullable)
- `created_by` (FK → `users.id`, restrictOnDelete)
- `timestamps`
Index: `(deal_id, renewal_date, id)` for chronological listing.

### Models
- `app/Models/RentalDealRenewal.php`:
  - `$guarded = ['id']`
  - Casts: `renewal_date` (`date`), `agreed_total_value` (`decimal:2`), `rental_term_count` (`integer`)
  - Relations: `deal()` (`belongsTo` `RentalDeal`), `creator()` (`belongsTo` `User`, `created_by`).
- `app/Models/RentalDeal.php`:
  - Add `renewals(): HasMany` ordered by `renewal_date` asc, `id` asc.

### Service Layer
- `app/Services/DealService.php` → `renewRentalDeal(User $actor, int $dealId, array $data): RentalDealRenewal`
  - Authorization: `$actor->canWorkInDepartment(Department::Rental)` else `AuthorizationException`.
  - Validation: `renewal_date` (`required|date`, must be `>= $deal->deal_date`), `rental_term` (`Rule::in(['daily', 'monthly', 'half_yearly', 'yearly'])`), `rental_term_count` (`integer|min:1|max:120`), `payment_schedule` matching term (`daily` iff `rental_term === 'daily'`, else `monthly`), `agreed_total_value` (`required|numeric|gt:0|max:9999999999999.99`), `currency` (`EGP`/`USD`), `notes` (`nullable|string|max:10000`).
  - Deals with archived customers (`D-067`) or broker-only requests (`customer_id === null`) remain renewable as long as the parent request is a closed successful property rental request.
  - Transaction with `RentalDeal::query()->with('request')->lockForUpdate()->findOrFail($dealId)`:
    - Reject if parent request is missing, not `includesPropertyRental()`, or not closed/successful.
    - Reject if `renewal_date < $deal->deal_date`.
    - Create `RentalDealRenewal` with `created_by => $actor->id`.
    - Create `AuditEvent`: `event_key => 'deal.renewed'`, `department => 'rental'`, `subject_type => RentalDealRenewal::class`, `subject_id => $renewal->id`, `after_values => [deal_id, request_id, renewal_date, rental_term, rental_term_count, payment_schedule, agreed_total_value, currency]` (excluding free-form `notes` per `D-061`).

### UI (`app/Filament/Support/SectionRequestResource.php`)
- New action `renewRentalDeal` («تجديد الإيجار») visible only when:
  - Department is `Rental`
  - Record `includesPropertyRental()`
  - Record `status === Closed` and `outcome === Successful`
  - Record has an existing `deal`
  - User `canWorkInDepartment(Department::Rental)`
- Form pre-fills `renewal_date` (`today`), `rental_term`, `rental_term_count`, `payment_schedule`, `currency`, and `agreed_total_value` (with `minValue(0.01)` and `maxValue(9999999999999.99)`) from the latest renewal if any, otherwise from the original deal.
- Changing `rental_term` automatically updates `payment_schedule` (`daily` vs `monthly`).
- Existing `viewDeal` modal calls `$deal->loadMissing('renewals.creator')` and includes a **سجل التجديدات** section displaying all renewals chronologically (date, term + count, payment schedule, value + currency, notes, creator).

### Audit UI (`app/Filament/Support/AuditEventResource.php`)
- Add event label `'deal.renewed' => 'تجديد صفقة إيجار'`.
- In `subjectLabel()`, place `str_contains($record->subject_type, 'RentalDealRenewal') => 'تجديد إيجار'` **before** the `'Deal'` branch.
- Keep existing `'deal_id' => 'معرّف الصفقة'` in `FIELD_LABELS`; add `'renewal_date' => 'تاريخ التجديد'`.
- Add `'renewal_date'` to date-formatting in `formatValue()` and translate `rental_term` and `payment_schedule` values to Arabic.

## 5. Risks & Mitigations
- **Breaking `D-036`:** Avoided by keeping `rental_deals` untouched and storing renewals in a child table.
- **Wrong `payment_schedule`:** Enforced in both Filament live form state and server-side `DealService::renewRentalDeal()`.
- **Department isolation:** Enforced in `DealService::renewRentalDeal()` and action visibility; resale never sees the action.
- **Car-only rental requests:** Guarded by `includesPropertyRental()` in both service and UI.

## 6. Alternatives Considered
1. **Creating a new `RentalRequest` linked via `parent_request_id`:** Rejected because the user explicitly noted creating a new request clutters the pipeline when all unit specs already exist on the previous request.
2. **Updating `rental_deals` in place:** Rejected because it overwrites the original deal terms/price and breaks audit history.

## 7. File Plan
- `docs/designs/rental-renewal.md`
- `docs/DECISIONS.md` (`D-096`)
- `tasks/plan.md`, `tasks/todo.md`
- `database/migrations/2026_12_29_000000_create_rental_deal_renewals_table.php`
- `app/Models/RentalDealRenewal.php`
- `app/Models/RentalDeal.php`
- `app/Services/DealService.php`
- `app/Filament/Support/SectionRequestResource.php`
- `app/Filament/Support/AuditEventResource.php`
- `tests/Feature/RentalRenewalTest.php`
- `docs/PRD.md`, `docs/DATA_MODEL.md`, `docs/WORKFLOWS.md`, `docs/ACCEPTANCE_TESTS.md`, `GLOSSARY.md`

## 8. Verification Plan
- `php artisan migrate`
- `php artisan test --filter=RentalRenewalTest`
- `php artisan test`
- `php -l` on every created/edited PHP file
- `git diff --check`
