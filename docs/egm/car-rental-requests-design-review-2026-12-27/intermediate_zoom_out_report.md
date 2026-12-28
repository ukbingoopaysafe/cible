# Stage 8: Intermediate Zoom-Out Review

**Target:** `docs/designs/car-rental-requests.md` (full file).

**No new high-level issue found.** Separate request rows address the lifecycle conflict and reuse the rental customer profile, shared request infrastructure, and existing customer-context request path. Fleet and paired-request infrastructure remain out of scope.

## Findings That Remain Open

### Major — migration rollout and conversion rules remain incomplete

**Affected scope:** `Detailed Implementation Plan`, migration preflight and conditional conversion paragraphs.

The document lacks a path for an applied migration with no combined rows. If combined rows exist, it does not define the transfer of car fields or shared owner, contact, status, follow-up, activities, outcome, close reason, reassignment history, and notifications. State the no-combined-row path and require a data-specific conversion plan before splitting records with ambiguous shared history.

### Major — decision replacement language is inconsistent

**Affected scope:** `Technical Plan (Architecture)`, “Update D-094”; `docs/DECISIONS.md` target-file row.

The prose says “Update D-094,” while the file row says to add a new decision superseding D-094. Project decision rules call for a new recorded decision with its rationale and impact. Use one instruction: add a new decision that supersedes D-094 and preserve D-094 as historical.

### Major — final car-stage and outcome mapping is unspecified

**Affected scope:** `Target Files to Create or Modify`, `app/Services/RequestService.php` row.

The plan requires final car-stage/outcome matching but does not name valid pairs. The earlier implementation plan names `car_rented` as successful and `car_unfulfilled` as unsuccessful. State the pairs in the replacement design so the rule remains implementable after D-094 is superseded.

### Major — operational visibility and counts need explicit requirements

**Affected scope:** `Technical Plan (Architecture)`, shared create form paragraph; `Verification Plan`.

The design does not require reminders and closure views to identify the specific service request, or define how reporting distinguishes request totals from unique customers. Add both requirements and cover them in verification.

## Nit Findings

- **Preflight criteria:** “candidate car rows” does not name the service values or car fields to inspect, or the action for car-only rows.
- **Resale export target:** Name `app/Exports/ResaleRequestExporter.php` in the workflow check.
- **Canonical design link:** Specify `docs/designs/car-rental-requests.md` as the destination when linking the finalized design.
- **Claim provenance:** Replace ambiguous “The owner reports…” with a named source or an implementation-neutral statement; the environment preflight remains required.
- **Alternative rejection wording:** Remove the repeated “Rejected by the author” prefix under each “Reason for Rejection” heading.
- **Alternative B trade-offs:** The list of coordination or duplication costs is stated as inevitable. Name specific costs or qualify them as risks.

## Prior Finding Resolved

The design says staff can open another request from customer context with the customer preselected. Code search confirmed `CustomerResource` and `CreateSectionRequest` already support this path; no new helper or resource is needed.

## Reviewer Completion

`egm-zoom-out` read the persona, standard, full target, prior stage reports, and supplied project context; reviewed the customer-context request path and relevant service, notification, export, UI, and test code.
