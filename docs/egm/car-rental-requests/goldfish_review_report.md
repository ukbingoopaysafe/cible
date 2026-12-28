# Goldfish Annotated Review Report

**Status:** resolved

**Target:** `docs/superpowers/specs/2026-12-22-car-rental-requests.md` (lines 1–52)

## Prioritized Findings & AI Suggestions

### Issue 1 [`design_critic`] — Severity: Blocker

* **Affected Scope:** Whole file; missing `Alternatives Considered` section.
* **Discrepancy Description:** The feature spec presents one design without evaluating viable alternatives and their concrete trade-offs.
* **Rationale:** The feature-spec standard requires an explicit alternatives evaluation.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** Staff need to understand why car service shares the request record, especially because the user chose one request to reduce repeated registration.
* **Proposed Edit:** Add an `Alternatives Considered` section. Compare the selected shared request with (1) a separate car-request record, which repeats customer entry and splits tracking, and (2) keeping car details in notes, which leaves the service unstructured and difficult to filter and report. State why the shared request best meets the one-request goal.

### Issue 2 [`structural`] — Severity: Major

* **Affected Scope:** Whole file; missing `Alternatives Considered` section.
* **Discrepancy Description:** The spec does not document viable alternatives or why the proposed approach was selected.
* **Rationale:** This is the same section gap reported by `design_critic-1-1`.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** The same alternatives section proposed for Issue 1 resolves this duplicate finding.
* **Proposed Edit:** Apply the alternatives section described in Issue 1; do not add a second copy.

### Issue 3 [`design_critic`] — Severity: Major

* **Affected Scope:** Behavior; Commands and project structure; Code style.
* **Discrepancy Description:** The document does not describe the architecture or data flow connecting service selection, shared request data, car details, validation, display, and export.
* **Rationale:** File paths alone do not explain how the feature fits into the existing request system or preserves existing records.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** An engineer needs a high-level model before implementation choices can be evaluated.
* **Proposed Edit:** Add a `Proposed Architecture` section stating that the existing rental request remains the single record; shared customer/contact/responsible-employee data remain on that request; car-only fields and `car_stage` are present only when the car service is selected; the shared form and `RequestService` enforce the same service rules; and details, lists, and exports expose the car fields without changing property-only behavior or records.

### Issue 4 [`structural`] — Severity: Major

* **Affected Scope:** Whole file; `Commands and project structure`.
* **Discrepancy Description:** The document lists application paths without explaining components or data flow.
* **Rationale:** This duplicates `design_critic-1-2`.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** The architecture section proposed for Issue 3 covers this gap.
* **Proposed Edit:** Apply the `Proposed Architecture` section described in Issue 3; do not add a second copy.

### Issue 5 [`design_critic`] — Severity: Major

* **Affected Scope:** Behavior; Boundaries; missing `Risks & Mitigations` section.
* **Discrepancy Description:** Combined-request closure, existing-record compatibility, aftercare, and department access have no explicit failure modes or mitigations.
* **Rationale:** The spec needs to show that shared status and service-specific results cannot diverge silently and that property behavior and access controls remain intact.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** These are core risks of adding car service to a shared request and are relevant to an implementer and reviewer.
* **Proposed Edit:** Add a `Risks & Mitigations` section covering: (1) mismatched property and car outcomes, mitigated by explicit separate service result rules and validation; (2) regressions to stored property requests, mitigated by additive changes and compatibility checks; (3) unauthorized access, mitigated by retaining existing department authorization in every entry point; and (4) accidental creation of property aftercare for car-only requests, mitigated by conditional aftercare rules.

### Issue 6 [`structural`] — Severity: Major

* **Affected Scope:** Whole file; missing `Risks & Mitigations` section.
* **Discrepancy Description:** There is no explicit account of failure modes, access implications, or mitigations.
* **Rationale:** This duplicates `design_critic-1-3`.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** The risks section proposed for Issue 5 covers this gap.
* **Proposed Edit:** Apply the `Risks & Mitigations` section described in Issue 5; do not add a second copy.

### Issue 7 [`style`] — Severity: Major

* **Affected Scope:** Objective (line 5); Behavior (lines 18–20).
* **Discrepancy Description:** “Follow-up data” sounds shared while car service has its own `car_stage`; the spec does not define “owner.”
* **Rationale:** Readers cannot tell whether the request owner and follow-up stage are shared fields or service-specific tracking.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** The existing application calls this the responsible employee, and the spec should distinguish shared assignment from service follow-up state.
* **Proposed Edit:** In the objective, replace “owner, and follow-up data” with “responsible employee.” Add that property follow-up keeps its existing behavior while car follow-up uses the separate `car_stage`. Define “responsible employee” as the employee assigned to the request.

### Issue 8 [`style`] — Severity: Major

* **Affected Scope:** Behavior, car details (line 18).
* **Discrepancy Description:** It is unclear whether the two car budget amounts use one currency or separate currencies.
* **Rationale:** Staff need to know how to enter and interpret the customer and market values.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** A single selected currency is the most direct reading of the singular “currency” field and avoids comparing amounts in different currencies without conversion rules.
* **Proposed Edit:** Replace the budget phrase with: “a customer-stated budget and a market budget, both recorded in the selected currency.”

### Issue 9 [`style`] — Severity: Nit

* **Affected Scope:** Tech stack (line 11).
* **Discrepancy Description:** “Arabic-first” does not specify the locale behavior.
* **Rationale:** The term is not checkable as written.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** Naming the default locale makes the requirement testable.
* **Proposed Edit:** Replace “Arabic-first RTL admin panel” with “Arabic (`ar`) as the default locale with an RTL admin layout.”

### Issue 10 [`style`] — Severity: Nit

* **Affected Scope:** Behavior (line 19); Success criteria (line 50).
* **Discrepancy Description:** “Short” and “simple” are subjective even though the stage values are listed.
* **Rationale:** The adjectives do not add a checkable requirement.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** Removing them keeps the wording precise without changing the four-stage workflow.
* **Proposed Edit:** Replace “short car-specific stage” and “simple car stage” with “car-specific stage” and “car stage,” respectively.

### Issue 11 [`style`] — Severity: Nit

* **Affected Scope:** Behavior (line 26).
* **Discrepancy Description:** The date caveat says dates are not bookings but leaves the staff action implicit.
* **Rationale:** A request could be mistaken for confirmed availability.
* **AI Suggestion:** PROPOSE FIX
* **Justification:** Staff need an explicit boundary on when a date is confirmed.
* **Proposed Edit:** Replace the sentence with: “Desired pickup and return dates are preferences only; staff must confirm availability separately, and saving the request does not reserve a car.”

## Resolution

The user chose to apply all proposed fixes. All 11 findings were accepted and addressed; duplicate architecture, alternatives, and risk findings were handled by one section per topic. No findings were contested, escalated, declined, or left unaddressed.
