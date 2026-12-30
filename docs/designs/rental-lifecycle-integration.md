# Rental Lifecycle Integration Design (`D-097`)

## 1. Context & Problem Statement
The owner reported 7 connected workflow, data-integrity, and UX problems in the Rental CRM lifecycle (some shared with Resale):

1. **Accidental modal dismissal during Deal creation:** Clicking outside the `createDeal` modal closes it prematurely without saving, losing entered data (and in some user reports feels like an unintended incomplete flow). Filament modals must disable click-away and Escape dismissal on destructive/multi-field workflow modals (`closeModalByClickingAway(false)` and `closeModalByEscaping(false)`).
2. **Closing a request as Successful vs. Creating a Deal are currently two disconnected steps:** Employees currently close the request as `ناجح`, then separately find and click `إنشاء صفقة`. When closing a property request as `Successful`, the Deal fields should appear directly inside the Close modal so closing + recording the deal happen **atomically in a single transaction** (keeping the separate `createDeal` action only as a fallback for legacy closed-successful requests without a deal).
3. **Request details page (`ViewSectionRequest`) does not display Deal data:** The request details infolist lacks a dedicated **بيانات الصفقة والتجديدات** section showing the deal date, total value, currency, unit info, rental term/count/payment schedule, commissions, notes, and renewal history.
4. **Disconnected stages / missing chosen unit link:** When closing a property request as Successful (or creating a deal), the system does not know which recommended unit (`recommendation_id`) the customer actually chose. Linking `recommendation_id` (optional for legacy/direct deals, pre-selected from any reserved/rented viewing recommendation) automatically populates `unit_code`, `unit_type`, `unit_area`, and `unit_location`, connecting Recommendations → Viewings → Deal → Renewals.
5. **Customer Follow-Up (`متابعة عملاء الإيجار`) bugs & missing automatic rental-period classification:**
   - **Bug found in `CustomerFollowUpService::startForDeal()` line 35:** It still returns `null` when `$deal->customer_id === null`, even though `createForClosedRequest()` already supports broker-only requests (`! $request->customer_id && ! $request->broker_id`).
   - **Missing active-rental-period classification:** Successful property rental requests with a deal should automatically appear under **عملاء في فترة الإيجار** (`in_rental_period`) while `today <= effective_end_date` (computed from the deal's `deal_date` + `rental_term` × `rental_term_count`, extended by any `rental_deal_renewals`), and automatically transition/classify as **عملاء مستأجرين** (`past_tenant` / `successful`) once the rental period has ended — with zero manual cron required if computed dynamically from deal + renewals dates (or a clean scope/accessor + filter tabs)!
6. **Broker-only request with optional client nationality:** When a broker opens a request without disclosing the end-client's name or phone (`customer_id === null`, `broker_id !== null`), employees sometimes only know the client's nationality. Add a nullable `client_nationality` column on `rental_requests` (and optionally `resale_requests`) visible when creating/editing a broker-only request (no dummy customer record created).
7. **Viewing & acting on the linked request from `متابعة عملاء الإيجار`:** Add direct actions in `CustomerFollowUpResource` table rows to open/view the linked request (`عرض الطلب`) and perform key request actions (`عرض الصفقة`, `تجديد الإيجار` for Rental property deals).

## 2. Goals
- Prevent accidental modal dismissal (`closeModalByClickingAway(false)`, `closeModalByEscaping(false)`) on `close`, `createDeal`, and `renewRentalDeal` modals.
- Unify `close(outcome=successful)` + `DealService::createFromRequest()` into a single atomic `DB::transaction` for property requests (both Rental and Resale).
- Add a complete **بيانات الصفقة والتجديدات** section to `ViewSectionRequest`.
- Add optional `recommendation_id` FK on `rental_deals` (and `resale_deals` if shared) to link the chosen unit from Recommendations/Viewings, auto-filling unit fields in the Close/Deal form.
- Fix `CustomerFollowUpService::startForDeal()` to support broker-only deals (`customer_id === null`, `broker_id !== null`).
- Compute rental period end date (`effective_end_date`) dynamically from `deal_date` + `rental_term`/`rental_term_count` plus any `rental_deal_renewals`, classifying closed successful property rental follow-ups into:
  - **عملاء في فترة الإيجار** (active tenant: `effective_end_date >= today`)
  - **عملاء مستأجرين** (completed tenant: `effective_end_date < today`)
  with automatic transitions when renewals extend the period or when time passes!
- Add nullable `client_nationality` (`string(80)`) on `rental_requests` for broker-only requests.
- Add `عرض الطلب`, `عرض الصفقة`, and `تجديد الإيجار` actions directly in `CustomerFollowUpResource`.

## 3. Non-Goals
- No automated SMS/WhatsApp reminders on rental end date in this phase.
- No payment/installment collection tracking or contract PDF generation.
- No deletion or rewriting of existing migrations; all schema changes are forward additive migrations.
- No dummy `RentalCustomer` records created for broker-only requests.

## 4. Architecture & Schema Changes

### Forward Migrations (Additive, Nullable)
1. `add_client_nationality_to_rental_requests_table`:
   - `rental_requests.client_nationality` (`string(80)`, nullable).
2. `add_recommendation_id_to_rental_deals_table`:
   - `rental_deals.recommendation_id` (nullable FK → `rental_recommendations.id`, `nullOnDelete()`).
   - (Optional matching column on `resale_deals` if desired; start with Rental to keep scope minimal.)

### Service Layer
- **`app/Services/CustomerFollowUpService.php`:**
  - Fix `startForDeal()` line 35: check `if (! $request || ($deal->customer_id === null && $deal->broker_id === null)) return null;` instead of rejecting `customer_id === null`.
- **`app/Services/DealService.php`:**
  - Accept optional `recommendation_id` in `createFromRequest()`. Validate it belongs to the same `request_id`. If provided and unit fields are empty, auto-fill `unit_code`, `unit_type`, `unit_area`, `unit_location` from the recommendation.
- **`app/Services/RequestService.php`:**
  - Add `closeWithOptionalDeal()` (or extend `close()` cleanly inside `DB::transaction`): when `outcome === Successful` on a property request and `$dealData` is provided, close the request and call `DealService::createFromRequest()` in the same transaction so neither succeeds without the other.
- **`app/Models/RentalDeal.php`:**
  - Add helper `effectiveEndDate(): ?Carbon` computing the end date from `deal_date` + term (`daily` = `addDays`, `monthly` = `addMonths`, `half_yearly` = `addMonths(6 * count)`, `yearly` = `addYears`), and extending forward from each chronological `RentalDealRenewal`.
  - Add helper `isCurrentlyInRentalPeriod(): bool` (`effectiveEndDate() !== null && effectiveEndDate()->greaterThanOrEqualTo(today())`).

### UI Layer
- **`app/Filament/Support/SectionRequestResource.php`:**
  - Add `->closeModalByClickingAway(false)->closeModalByEscaping(false)` to `closeAction()`, `createDealAction()`, and `renewRentalDealAction()`.
  - Embed the Deal fields (including `recommendation_id` selector pre-filling unit details) inside `closeAction()` when `outcome === Successful` and `requestHasPropertyService($record)`.
  - Keep standalone `createDealAction()` visible only for already-closed successful requests that lack a deal (legacy compatibility).
- **`ViewSectionRequest` / `RequestInfolist`:**
  - Add a **بيانات الصفقة والتجديدات** section displaying all deal fields, linked recommendation code, commissions, and chronological renewals.
- **`app/Filament/Support/CustomerFollowUpResource.php`:**
  - Add filter/tab options for Rental: **عملاء في فترة الإيجار** (active) and **عملاء مستأجرين** (completed), showing a status badge with `effective_end_date`.
  - Add row actions: `عرض الطلب` (opens `ViewSectionRequest` URL), `عرض الصفقة`, and `تجديد الإيجار` (for Rental property deals).
- **`RequestFormSchema`:**
  - Add optional `client_nationality` (`TextInput`, max 80) visible when `contact_party === 'broker'` and no customer is linked.

## 5. Verification Plan
- Feature tests covering:
  - Atomic `close(Successful) + createDeal` (rollback if deal validation fails).
  - `recommendation_id` linking & cross-request rejection.
  - `startForDeal()` creating/linking follow-up for broker-only deals (`customer_id === null`).
  - `effectiveEndDate()` and `isCurrentlyInRentalPeriod()` with daily/monthly/half_yearly/yearly deals and renewals extending an expired deal back into active rental period.
  - `client_nationality` saved on broker-only request without creating a customer.
  - `CustomerFollowUpResource` row actions visibility and scoping.
- Full `php artisan test`, `php -l` on changed files, `git diff --check`.
