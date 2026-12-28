# Stage 7: Critic Review

**Target:** `docs/designs/car-rental-requests.md`, FeatureRange lines 1–87.

## Reviewer Completion

| Reviewer | Status | Standard |
| --- | --- | --- |
| `design_critic` | completed | `feature-spec-standard.md` |
| `structural` | completed | `feature-spec-standard.md` |
| `style` | completed | none |

## Major Findings

### Major — the new decision must explicitly supersede D-094

**Affected scope:** `Technical Plan (Architecture)`, “Update D-094.”

D-094 is an approved project decision, and project decision rules call for a new recorded decision when an approved decision changes. State that the new decision supersedes D-094, include the rationale and impact, and align linked product documents so staff and implementers can identify which rule is authoritative.

### Major — migration preflight paths and history handling are incomplete

**Affected scope:** `Technical Plan (Architecture)`, migration preflight; `Detailed Implementation Plan`, conditional conversion paragraph.

The document describes revising an unapplied migration and converting combined rows when they exist, but does not define the path for an already-applied migration with no combined rows. If rows are found, it also does not map all service-specific and shared data: car fields, owner/contact, status, follow-up, activities, outcome, close reason, reassignment history, and notifications. Specify a no-row path and require a data-specific conversion plan before moving rows with ambiguous shared history.

### Major — risks and mitigations are not stated explicitly

**Affected scope:** FeatureRange, after `Alternatives Considered`.

The feature-spec standard requires constraints, failure modes, and mitigations. The design should state how reminders and closure views identify the individual service request, and how reporting distinguishes request counts from unique customers who may have two requests.

## Nit Findings

### Nit — “candidate car rows” does not define the preflight query

**Affected scope:** `Technical Plan (Architecture)`, sentence beginning “Check development and staging databases…”

Name the service values or car-specific data to check and the decision required when matching rows exist.

### Nit — rejection attribution is repeated

**Affected scope:** `Alternatives Considered`, Alternatives A–D.

The “Reason for Rejection” heading already establishes rejection. Remove the repeated “Rejected by the author” prefix from each rationale.

### Nit — Alternative B overstates coordination costs

**Affected scope:** Alternative B, sentence beginning “The application would need to coordinate…”

The sentence makes coordination or duplication across every listed area sound inevitable without showing that each area requires it. Name the specific cross-model costs or qualify the list as risks.

## Structural Result

No heading hierarchy or Markdown syntax issue was found in FeatureRange. The alternatives are present and correctly nested.
