# Goldfish Annotated Review Report

**Target:** `docs/designs/car-rental-requests.md` (full file)
**Status:** resolved (12 proposed edits applied to the target design; the separate implementation plan has also been synchronized).

## Resolution Record

- Accepted and applied: 1 Blocker-level target-document edit, 5 Major edits, and 6 Nit edits.
- Contested: 0. Escalated: 0. Declined: 0.
- The implementation-plan blocker was resolved by rewriting `docs/superpowers/plans/2026-12-23-car-rental-requests.md` to use one service per request row.

## Prioritized Findings & AI Suggestions

### Issue 1 [`egm-codebase-details`] — Severity: Blocker

* **Affected Scope:** `Detailed Implementation Plan`, file row for `docs/superpowers/plans/2026-12-23-car-rental-requests.md`.
* **Discrepancy Description:** The existing implementation plan still requires combined property-and-car requests. Its Goal, Architecture, and Global Constraints include `property_and_car`; Task 3 retains tests that add car service to an existing property request and test combined closure. Following it would restore the behavior this design removes.
* **Rationale:** The target design names that plan as a file to modify, but its current instructions conflict with the target's one-service-per-row contract. The plan must be rewritten before anyone uses it to implement this design.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** This is a direct contradiction between the accepted architecture and the implementation instructions. The target plan entry should make the rewrite a blocking prerequisite and name the affected sections and tasks.
* **Proposed Edit:**
  * **Location:** File row for `docs/superpowers/plans/2026-12-23-car-rental-requests.md`.
  * **Change:** Replace the proposed changes with: “Rewrite this plan before implementation and do not follow the current combined-service instructions. Replace its Goal, Architecture, Global Constraints, interfaces, and Tasks 1–6 with one service per `RentalRequest` row. Remove `property_and_car`, add-service/remove-service, and combined-closure requirements and tests. Add separate-request, immutable-service, independent-lifecycle, reminder-isolation, and service-specific closure tests. Align the file list and Review Focus with this design.”

### Issue 2 [`egm-zoom-out`, `egm-comprehension`, `egm-design_critic`, `egm-implementation-readiness`, `egm-codebase-details`, `egm-style`] — Severity: Major

* **Affected Scope:** `Detailed Implementation Plan`, migration preflight paragraphs; file row for `database/migrations/2026_12_22_000000_add_car_rental_service_to_rental_requests_table.php`.
* **Discrepancy Description:** The rollout criteria differ between “not been applied to a shared environment” and “never rewrite an applied migration.” The procedure omits an applied migration with no combined rows and existing car-only rows. If combined rows exist, it does not define the transfer of car fields or shared owner/contact, status, follow-up, activities, reassignment history, audit events, notifications, outcome, and close reason. It does not define paused or closed rows whose car stage cannot map to an independent outcome. The migration row also says to remove combined-service close-reason behavior without naming the branch, which could be read to remove `car_unavailable`.
* **Rationale:** A migration can be unsafe or require implementer decisions when its state and row cases are not mapped. The current migration stores `service_type` as a string and adds `car_unavailable`; it does not define a database enum conversion that would resolve these cases automatically.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** The owner confirmed no car service or car requests existed before this feature, but development or staging may contain records created during implementation. A fail-closed path avoids inventing how shared history belongs to two requests.
* **Proposed Edit:**
  * **Location:** Replace both migration preflight paragraphs and clarify the migration file row.
  * **Change:** State that a migration is pending only when it has not run in any persistent environment; revise it only then. If it ran anywhere, leave it unchanged and use a forward migration only for schema/data changes still required. Inspect migration history, every `service_type`, and car-specific columns in all environments. Keep existing property and car-only rows and their IDs/data. If no `property_and_car` rows exist, skip row splitting. If any exist, stop rollout; before conversion write and approve an environment-specific mapping that keeps the property ID and child links, creates a separate car row, transfers car fields and car-stage history, and assigns shared activity/audit/reminder/owner/contact/follow-up/outcome/close data without duplication or misattribution. Do not auto-convert paused or closed combined rows until their car outcome and close classification are explicitly decided. Verify row counts, links, and history after conversion. Remove only combined-service branches; retain `car_unavailable` for car-only requests.

### Issue 3 [`egm-design_critic`, `egm-zoom-out`] — Severity: Major

* **Affected Scope:** `Technical Plan (Architecture)`, sentence “Update D-094”; `docs/DECISIONS.md` target-file row.
* **Discrepancy Description:** One instruction says to update D-094; another says to add a new decision superseding D-094. D-094 is an approved decision.
* **Rationale:** The project records changes to approved decisions as new decisions with rationale and impact, while preserving the old record as history. The document needs one authoritative instruction.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** A new decision record keeps the decision history reviewable and makes the replacement explicit.
* **Proposed Edit:**
  * **Location:** `Technical Plan (Architecture)` and `docs/DECISIONS.md` file row.
  * **Change:** Replace “Update D-094” with “Add a new decision that explicitly supersedes D-094. Record the one-service-per-row rationale, affected behavior, and linked-document impact; preserve D-094 as historical. Update the PRD, data model, workflows, acceptance tests, spec, and implementation plan to cite the new decision.”

### Issue 4 [`egm-comprehension`, `egm-zoom-out`, `egm-implementation-readiness`] — Severity: Major

* **Affected Scope:** Target file row for `app/Services/RequestService.php`; `Verification Plan`.
* **Discrepancy Description:** “Enforce service-specific required fields and final car-stage/outcome matching” omits the actual validation contract.
* **Rationale:** Implementers must not infer field requirements or closure mappings after the previous combined-service rules are removed.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** Current code and D-094/spec context make the intended rules checkable.
* **Proposed Edit:**
  * **Location:** `app/Services/RequestService.php` file row and workflow test row.
  * **Change:** Specify required driver choice; optional pickup and return dates, preferred type, and budget amounts; return date must be on or after pickup when both are set; budget basis is required if either car budget is entered; car budget currency defaults to EGP and accepts EGP/USD. Specify final mappings `car_rented` → `successful` and `car_unfulfilled` → `unsuccessful`. State `car_unavailable` is valid only for car requests and unsuccessful closure requires an active close classification. Add positive and negative tests for each rule.

### Issue 5 [`egm-implementation-readiness`] — Severity: Major

* **Affected Scope:** `tests/Feature/CarRentalRequestPersistenceTest.php` file row.
* **Discrepancy Description:** A test through `RequestService` could pass because the service supplies `property`, even if the database default is absent or wrong.
* **Rationale:** The default for legacy rows is a database compatibility requirement and needs a persistence-level assertion.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** Bypassing application defaulting directly verifies the migration/schema behavior while preserving existing property records.
* **Proposed Edit:**
  * **Location:** `tests/Feature/CarRentalRequestPersistenceTest.php` row.
  * **Change:** Require a row inserted directly through the persistence layer without `service_type`; assert the stored value is `property` and the row's existing ID and property fields are preserved.

### Issue 6 [`egm-design_critic`, `egm-structural`, `egm-zoom-out`, `egm-implementation-readiness`] — Severity: Major

* **Affected Scope:** `Technical Plan (Architecture)`, shared request/reminder paragraph; `Verification Plan`; workflow and notification test rows.
* **Discrepancy Description:** The target does not require reminder/closure views to identify the service-specific request, does not define request-count versus unique-customer reporting, and does not test two due reminders for two requests owned by one customer.
* **Rationale:** Two requests may share a customer while needing different follow-up and closure. Staff and reports need to identify the row being acted on.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** Existing reminder processing is request-keyed, so the design can state and test that boundary without introducing another subsystem.
* **Proposed Edit:**
  * **Location:** `Technical Plan (Architecture)`, paragraph beginning “The shared create form…”; add assertions to the existing `tests/Feature/WorkflowNotificationsTest.php` target row and `Verification Plan`.
  * **Change:** Require service and request identity in reminders and closure views. State that reporting distinguishes request totals from unique rental-customer totals. Test that two same-customer requests can each have a due reminder and that acting on one cannot create, suppress, or retire the other's reminder.

### Issue 7 [`egm-comprehension`] — Severity: Nit

* **Affected Scope:** `Verification Plan`, “resale export isolation”.
* **Discrepancy Description:** The plan does not identify which resale export must remain free of car fields.
* **Rationale:** A named target makes the check actionable.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** The existing resale exporter has a stable file path.
* **Proposed Edit:**
  * **Location:** `tests/Feature/CarRentalRequestExportTest.php` row and `Verification Plan`.
  * **Change:** Name `app/Exports/ResaleRequestExporter.php` as the export whose output must not contain car-request fields.

### Issue 8 [`egm-comprehension`] — Severity: Nit

* **Affected Scope:** File row for `docs/designs/car-rental-requests.md`.
* **Discrepancy Description:** The row says to mark the RFC as superseded and link to a canonical design document, but this file is now the canonical design.
* **Rationale:** Marking this same file superseded and linking to itself would misstate the document's role.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** The implementation file list should match the current design index and document path.
* **Proposed Edit:**
  * **Location:** `docs/designs/car-rental-requests.md` row.
  * **Change:** Replace the scope with “Keep this file as the canonical design. Do not mark it superseded or add a self-link; update the design index status when the owner approves the design.”

### Issue 9 [`egm-comprehension`, `egm-zoom-out`] — Severity: Nit

* **Affected Scope:** Migration conversion paragraph, sentence “The owner reports no historical car requests…”
* **Discrepancy Description:** “Owner” could mean a request owner, and the provenance of the no-history claim is not identified.
* **Rationale:** The claim informs migration expectations and should name its source; it does not replace environment checks.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** The concepts brief records the user's confirmation and distinguishes pre-feature history from candidate development/staging data.
* **Proposed Edit:**
  * **Location:** Migration preflight paragraph.
  * **Change:** Replace the sentence with: “The user confirmed in `docs/egm/car-rental-requests/concepts_brief.md` that car rental was not offered before this feature, so no pre-feature car request records are expected. This does not replace checking for candidate rows created during development or staging.”

### Issue 10 [`egm-style`] — Severity: Nit

* **Affected Scope:** `Alternatives Considered`, Alternatives A–D, each “Reason for Rejection”.
* **Discrepancy Description:** “Rejected by the author” repeats the heading's meaning in each alternative.
* **Rationale:** Removing the repeated prefix shortens the section without changing the rationale.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** The heading already attributes the text as the rejection rationale.
* **Proposed Edit:**
  * **Location:** The four “Reason for Rejection” bullets.
  * **Change:** Remove the “Rejected by the author:” prefix and retain each technical reason.

### Issue 11 [`egm-style`] — Severity: Nit

* **Affected Scope:** Alternative B, “The application would need to coordinate or duplicate…”
* **Discrepancy Description:** The sentence presents coordination or duplication across every listed subsystem as inevitable without support.
* **Rationale:** The alternative's trade-off should distinguish likely shared concerns from proven duplication.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** A calibrated statement preserves the reason for rejecting a separate model without overstating implementation costs.
* **Proposed Edit:**
  * **Location:** Alternative B, Cons bullet.
  * **Change:** Replace with: “A separate model would require explicit coordination for shared rental authorization, customer linking, history, reminders, list views, and exports. It may also duplicate some validation and reporting behavior.”

### Issue 12 [`egm-style`] — Severity: Nit

* **Affected Scope:** Final paragraph before `Verification Plan`, “property-only behavior”.
* **Discrepancy Description:** “Property-only behavior” is imprecise because current combined requests also permit property operations.
* **Rationale:** “Property-specific operations” describes the guarded operations without implying they are limited to property-only request rows in the legacy design.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** This is a local wording correction with no behavior change.
* **Proposed Edit:**
  * **Location:** Final paragraph before `Verification Plan`.
  * **Change:** Replace “property-only behavior” with “property-specific operations.”
